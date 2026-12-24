<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'mentor' => \App\Http\Middleware\EnsureMentor::class,
            'student' => \App\Http\Middleware\EnsureStudent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (UniqueConstraintViolationException|QueryException $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            $raw = strtolower($e->getMessage());
            if ($e instanceof UniqueConstraintViolationException || str_contains($raw, 'unique constraint') || str_contains($raw, 'duplicate entry')) {
                if (str_contains($raw, 'attendances')) {
                    return response()->json([
                        'message' => 'Data presensi atau izin untuk tanggal tersebut sudah tercatat. Gunakan tombol Edit untuk mengubah.',
                    ], 422);
                }
                if (str_contains($raw, 'build_number') || str_contains($raw, 'apk_releases')) {
                    return response()->json([
                        'message' => 'Nomor build APK tersebut sudah digunakan oleh rilis lain.',
                    ], 422);
                }
                if (str_contains($raw, 'email')) {
                    return response()->json([
                        'message' => 'Email tersebut sudah terdaftar.',
                    ], 422);
                }

                return response()->json([
                    'message' => 'Data yang dikirim sudah ada di sistem. Tidak perlu mengirim ulang.',
                ], 422);
            }

            return response()->json([
                'message' => 'Terjadi kendala saat memproses data di server. Silakan coba lagi sebentar.',
            ], 500);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            $prev = $e->getPrevious();
            $path = strtolower($request->path());
            $label = 'Data';
            if ($prev instanceof ModelNotFoundException) {
                $model = class_basename($prev->getModel());
                $label = match ($model) {
                    'Journal' => 'Jurnal PKL',
                    'Attendance' => 'Data presensi/izin',
                    'StudentPayment' => 'Tagihan pembayaran',
                    'Project' => 'Proyek PKL',
                    'Testimonial' => 'Testimoni',
                    'ApkRelease' => 'Rilis APK',
                    'Student' => 'Data siswa',
                    default => 'Data',
                };
            } elseif (str_contains($path, 'journal')) {
                $label = 'Jurnal PKL';
            } elseif (str_contains($path, 'leave')) {
                $label = 'Pengajuan izin/sakit';
            } elseif (str_contains($path, 'apk')) {
                $label = 'Rilis APK';
            } elseif (str_contains($path, 'payment')) {
                $label = 'Tagihan pembayaran';
            } elseif (str_contains($path, 'project')) {
                $label = 'Proyek PKL';
            }

            return response()->json([
                'message' => "{$label} tidak ditemukan atau sudah dihapus.",
            ], 404);
        });
    })->create();
