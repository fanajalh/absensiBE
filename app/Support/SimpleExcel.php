<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

/**
 * Zero-dependency native .xlsx exporter and .xlsx/.csv importer.
 */
class SimpleExcel
{
    public static function download(string $filename, array $headers, array $rows): StreamedResponse
    {
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '-', $filename);
        if (! str_ends_with(strtolower($filename), '.xlsx')) {
            $filename .= '.xlsx';
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'gs_xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file Excel sementara.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml($headers, $rows));
        $zip->close();

        return response()->streamDownload(function () use ($tmpFile) {
            readfile($tmpFile);
            @unlink($tmpFile);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Reads data rows (skipping the first header row) from an uploaded .xlsx or .csv file.
     *
     * @return array<int, array<int, string>>
     */
    public static function readRows(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getPathname();

        if ($ext === 'xlsx') {
            return self::readXlsx($path);
        }

        return self::readCsv($path);
    }

    /**
     * @return array<int, array<int, string>>
     */
    private static function readXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \InvalidArgumentException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx !== false) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) ($run->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \InvalidArgumentException('Sheet pertama tidak ditemukan di dalam file Excel.');
        }

        $sx = @simplexml_load_string($sheetXml);
        if ($sx === false || ! isset($sx->sheetData)) {
            throw new \InvalidArgumentException('Isi file Excel tidak dapat dibaca.');
        }

        $rows = [];
        $rowIdx = 0;
        foreach ($sx->sheetData->row as $row) {
            $parsed = [];
            foreach ($row->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colIdx = self::colRefToIndex($ref, count($parsed));
                $type = (string) ($cell['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $sIdx = (int) ($cell->v ?? -1);
                    $val = $sharedStrings[$sIdx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                $parsed[$colIdx] = trim($val);
            }
            if (! empty($parsed)) {
                ksort($parsed);
                $maxCol = max(array_keys($parsed));
                $normalized = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $normalized[] = $parsed[$c] ?? '';
                }
                // Skip header row (index 0) and completely empty rows.
                if ($rowIdx > 0 && count(array_filter($normalized, fn ($v) => $v !== '')) > 0) {
                    $rows[] = $normalized;
                }
            }
            $rowIdx++;
        }

        return $rows;
    }

    /**
     * @return array<int, array<int, string>>
     */
    private static function readCsv(string $path): array
    {
        $content = @file_get_contents($path);
        if ($content === false) {
            throw new \InvalidArgumentException('File CSV tidak dapat dibaca.');
        }

        // Strip UTF-8 BOM.
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        $lineNum = 0;
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $trimmed = array_map(fn ($v) => trim((string) $v), $data);
            if ($lineNum > 0 && count(array_filter($trimmed, fn ($v) => $v !== '')) > 0) {
                $rows[] = $trimmed;
            }
            $lineNum++;
        }
        fclose($handle);

        return $rows;
    }

    private static function colRefToIndex(string $ref, int $fallback): int
    {
        if (! preg_match('/^([A-Z]+)/i', $ref, $m)) {
            return $fallback;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }

    private static function colIndexToLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letter = chr(65 + $mod).$letter;
            $num = intdiv($num - 1, 26);
        }

        return $letter;
    }

    private static function xmlEsc(string $val): string
    {
        // Guard Excel formula injection on string cells.
        if ($val !== '' && in_array($val[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            $val = "'".$val;
        }

        return htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function sheetXml(array $headers, array $rows): string
    {
        $widths = array_map(fn ($h) => max(14, min(42, mb_strlen((string) $h) + 6)), $headers);
        foreach ($rows as $row) {
            foreach ($row as $i => $cell) {
                $len = mb_strlen((string) $cell) + 4;
                if (isset($widths[$i]) && $len > $widths[$i]) {
                    $widths[$i] = min(48, $len);
                }
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<cols>';
        foreach ($widths as $i => $w) {
            $colNum = $i + 1;
            $xml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$w.'" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';

        // Header row (style index 1 = bold white on blue).
        $xml .= '<row r="1" ht="24" customHeight="1">';
        foreach ($headers as $cIdx => $h) {
            $ref = self::colIndexToLetter($cIdx).'1';
            $xml .= '<c r="'.$ref.'" t="inlineStr" s="1"><is><t>'.self::xmlEsc((string) $h).'</t></is></c>';
        }
        $xml .= '</row>';

        foreach (array_values($rows) as $rIdx => $row) {
            $rowNum = $rIdx + 2;
            $xml .= '<row r="'.$rowNum.'">';
            foreach (array_values($row) as $cIdx => $cell) {
                $ref = self::colIndexToLetter($cIdx).$rowNum;
                $xml .= '<c r="'.$ref.'" t="inlineStr" s="0"><is><t>'.self::xmlEsc((string) $cell).'</t></is></c>';
            }
            $xml .= '</row>';
        }

        $xml .= '</sheetData></worksheet>';

        return $xml;
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Data" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF0A74FF"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'</cellXfs>'
            .'</styleSheet>';
    }
}
