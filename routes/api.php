<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/auth/register-options', [AuthController::class, 'registerOptions']);
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/attendance/config', [AttendanceController::class, 'config']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/attendance/today', [AttendanceController::class, 'today']);
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->middleware('throttle:20,1');
        Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->middleware('throttle:20,1');
        Route::get('/attendance/history', [AttendanceController::class, 'history']);
        Route::get('/attendance/leaves', [AttendanceController::class, 'leaves']);
        Route::post('/attendance/leave', [AttendanceController::class, 'leave']);
        Route::post('/attendance/leave/{attendance}', [AttendanceController::class, 'updateLeave']);
        Route::delete('/attendance/leave/{attendance}', [AttendanceController::class, 'destroyLeave']);

        Route::get('/student/journals', [StudentApiController::class, 'journals']);
        Route::post('/student/journals', [StudentApiController::class, 'storeJournal']);
        Route::post('/student/journals/{journal}', [StudentApiController::class, 'updateJournal']);
        Route::delete('/student/journals/{journal}', [StudentApiController::class, 'destroyJournal']);
        Route::get('/student/payments', [StudentApiController::class, 'payments']);
        Route::get('/student/projects', [StudentApiController::class, 'projects']);
        Route::post('/student/projects', [StudentApiController::class, 'storeProject']);
        Route::post('/student/projects/{project}', [StudentApiController::class, 'updateProject']);
        Route::delete('/student/projects/{project}', [StudentApiController::class, 'destroyProject']);
        Route::post('/student/payments/pay-all', [StudentApiController::class, 'payAllPayments']);
        Route::post('/student/payments/{payment}/proof', [StudentApiController::class, 'uploadPaymentProof']);
        Route::get('/student/testimonials', [StudentApiController::class, 'testimonials']);
        Route::post('/student/testimonials', [StudentApiController::class, 'storeTestimonial']);
        Route::post('/student/testimonials/{testimonial}', [StudentApiController::class, 'updateTestimonial']);
        Route::get('/student/notifications', [StudentApiController::class, 'notifications']);
        Route::post('/student/notifications/read-all', [StudentApiController::class, 'markNotificationsRead']);
        Route::post('/student/avatar', [StudentApiController::class, 'updateAvatar']);
    });
});
