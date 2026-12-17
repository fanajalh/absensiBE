<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::patch('/students/{student}/mentor', [StudentController::class, 'updateMentor'])->name('students.mentor');
    Route::patch('/students/{student}/status', [StudentController::class, 'updateStatus'])->name('students.status');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    Route::get('/students-recap', [StudentController::class, 'recap'])->name('students.recap');
    Route::get('/students-recap/export', [StudentController::class, 'exportRecap'])->name('students.recap.export');

    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/export', [AttendanceController::class, 'export'])->name('attendances.export');

    Route::get('/mentors', [MasterController::class, 'mentors'])->name('mentors.index');
    Route::post('/mentors', [MasterController::class, 'storeMentor'])->name('mentors.store');
    Route::delete('/mentors/{mentor}', [MasterController::class, 'destroyMentor'])->name('mentors.destroy');

    Route::get('/schools', [MasterController::class, 'schools'])->name('schools.index');
    Route::post('/schools', [MasterController::class, 'storeSchool'])->name('schools.store');
    Route::delete('/schools/{school}', [MasterController::class, 'destroySchool'])->name('schools.destroy');

    Route::get('/majors', [MasterController::class, 'majors'])->name('majors.index');
    Route::post('/majors', [MasterController::class, 'storeMajor'])->name('majors.store');
    Route::delete('/majors/{major}', [MasterController::class, 'destroyMajor'])->name('majors.destroy');

    Route::get('/work-schedules', [MasterController::class, 'workSchedule'])->name('work-schedules.index');
    Route::put('/work-schedules', [MasterController::class, 'updateWorkSchedule'])->name('work-schedules.update');

    Route::get('/users', [MasterController::class, 'users'])->name('users.index');
    Route::post('/users', [MasterController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [MasterController::class, 'destroyUser'])->name('users.destroy');

    // CMS Modules
    Route::get('/articles', [CmsController::class, 'articles'])->name('articles.index');
    Route::post('/articles', [CmsController::class, 'storeArticle'])->name('articles.store');
    Route::delete('/articles/{article}', [CmsController::class, 'destroyArticle'])->name('articles.destroy');

    Route::get('/products', [CmsController::class, 'products'])->name('products.index');
    Route::post('/products', [CmsController::class, 'storeProduct'])->name('products.store');
    Route::delete('/products/{product}', [CmsController::class, 'destroyProduct'])->name('products.destroy');

    Route::get('/messages', [CmsController::class, 'messages'])->name('messages.index');
    Route::patch('/messages/{message}/read', [CmsController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [CmsController::class, 'destroyMessage'])->name('messages.destroy');

    Route::get('/galleries', [CmsController::class, 'galleries'])->name('galleries.index');
    Route::post('/galleries', [CmsController::class, 'storeGallery'])->name('galleries.store');
    Route::delete('/galleries/{gallery}', [CmsController::class, 'destroyGallery'])->name('galleries.destroy');

    Route::get('/testimonials', [CmsController::class, 'testimonials'])->name('testimonials.index');
    Route::post('/testimonials', [CmsController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::delete('/testimonials/{testimonial}', [CmsController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    // Operations & Finance Modules
    Route::get('/projects', [OperationsController::class, 'projects'])->name('projects.index');
    Route::post('/projects', [OperationsController::class, 'storeProject'])->name('projects.store');
    Route::patch('/projects/{project}/status', [OperationsController::class, 'updateProjectStatus'])->name('projects.status');
    Route::delete('/projects/{project}', [OperationsController::class, 'destroyProject'])->name('projects.destroy');

    Route::get('/payments', [OperationsController::class, 'payments'])->name('payments.index');
    Route::post('/payments', [OperationsController::class, 'storePayment'])->name('payments.store');
    Route::patch('/payments/{payment}/paid', [OperationsController::class, 'markPaymentPaid'])->name('payments.paid');
    Route::delete('/payments/{payment}', [OperationsController::class, 'destroyPayment'])->name('payments.destroy');

    Route::get('/cashbooks', [OperationsController::class, 'cashbooks'])->name('cashbooks.index');
    Route::post('/cashbooks', [OperationsController::class, 'storeCashbook'])->name('cashbooks.store');
    Route::delete('/cashbooks/{cashbook}', [OperationsController::class, 'destroyCashbook'])->name('cashbooks.destroy');

    Route::get('/alumni', [OperationsController::class, 'alumni'])->name('alumni.index');
    Route::post('/alumni/graduate', [OperationsController::class, 'graduateStudent'])->name('alumni.graduate');
});
