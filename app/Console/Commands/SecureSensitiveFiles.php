<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SecureSensitiveFiles extends Command
{
    protected $signature = 'files:secure-sensitive {--apply : Copy referenced sensitive files to private storage and remove public copies}';

    protected $description = 'Move existing attendance, leave, journal and payment files out of public storage';

    private const FILE_COLUMNS = [
        'attendances' => ['check_in_photo', 'check_out_photo', 'attachment'],
        'journals' => ['photo'],
        'student_payments' => ['proof_photo'],
        'projects' => ['file_path'],
    ];

    private const PUBLIC_FOLDERS = ['attendances', 'leaves', 'journals', 'payments', 'projects'];

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $files = [];
        $updates = [];

        foreach (self::FILE_COLUMNS as $table => $columns) {
            foreach (DB::table($table)->select(array_merge(['id'], $columns))->orderBy('id')->cursor() as $row) {
                foreach ($columns as $column) {
                    $path = $row->{$column};
                    if (! $path || str_starts_with($path, 'private/')) {
                        continue;
                    }
                    if (str_contains($path, '..') || str_starts_with($path, '/') || str_contains($path, '\\')) {
                        $this->error("Unsafe path in {$table}.{$column} row {$row->id}.");

                        return self::FAILURE;
                    }
                    if (! $public->exists($path) && ! $private->exists($path)) {
                        $this->error("Missing file referenced by {$table}.{$column} row {$row->id}: {$path}");

                        return self::FAILURE;
                    }
                    $files[$path] = true;
                    $updates[] = [$table, $row->id, $column, $path];
                }
            }
        }
        foreach (self::PUBLIC_FOLDERS as $folder) {
            foreach ($public->allFiles($folder) as $path) {
                $files[$path] = true;
            }
        }

        $this->info(count($files).' unique files and '.count($updates).' database references checked.');
        if (! $this->option('apply')) {
            $this->line('Simulation only. Run with --apply on a verified backup to move the files.');

            return self::SUCCESS;
        }

        foreach (array_keys($files) as $path) {
            if ($private->exists($path)) {
                continue;
            }
            $stream = $public->readStream($path);
            if ($stream === false) {
                $this->error("Could not read public file: {$path}");

                return self::FAILURE;
            }
            try {
                if (! $private->writeStream($path, $stream)) {
                    throw new RuntimeException("Could not write private file: {$path}");
                }
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
            if (! $private->exists($path) || $private->size($path) !== $public->size($path)) {
                $this->error("Private copy verification failed: {$path}");

                return self::FAILURE;
            }
        }

        DB::transaction(function () use ($updates): void {
            foreach ($updates as [$table, $id, $column, $path]) {
                DB::table($table)->where('id', $id)->where($column, $path)->update([$column => 'private/'.$path]);
            }
        });

        foreach (array_keys($files) as $path) {
            if (! $public->delete($path)) {
                $this->error("Private copy is active, but public copy could not be removed: {$path}");

                return self::FAILURE;
            }
        }

        $this->info('Sensitive files now resolve through expiring signed URLs in private storage.');

        return self::SUCCESS;
    }
}
