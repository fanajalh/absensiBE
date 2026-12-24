<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Mentor\MentorPortalController;
use App\Http\Controllers\Student\StudentPortalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/download/apk', [LandingController::class, 'downloadApk'])->name('apk.download');
Route::get('/download/apk/version.json', [LandingController::class, 'apkVersion'])->name('apk.version');
Route::get('/produk', [LandingController::class, 'products'])->name('products.public.index');
Route::get('/produk/{product}', [LandingController::class, 'showProduct'])->name('products.public.show');
Route::get('/berita', [LandingController::class, 'articles'])->name('articles.public.index');
Route::get('/berita/{slug}', [LandingController::class, 'showArticle'])->name('articles.public.show');
Route::post('/contact', [LandingController::class, 'storeContact'])->middleware('throttle:10,1')->name('landing.contact');
Route::get('/receipts/payments/{payment}', [OperationsController::class, 'paymentReceipt'])
    ->middleware('signed')
    ->name('payments.receipt.signed');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth-login')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth-register')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/private-files/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with($path, '/'), 404);
    abort_unless(Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path, null, [
        'Cache-Control' => 'private, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
        'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
    ]);
})->where('path', '.*')->middleware('signed')->name('private-files.show');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/global-search', [GlobalSearchController::class, 'admin'])->name('global-search');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::patch('/students/{student}/mentor', [StudentController::class, 'updateMentor'])->name('students.mentor');
    Route::patch('/students/{student}/boarding', [StudentController::class, 'updateBoarding'])->name('students.boarding');
    Route::patch('/students/{student}/status', [StudentController::class, 'updateStatus'])->name('students.status');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    Route::get('/students-recap', [StudentController::class, 'recap'])->name('students.recap');
    Route::get('/students-recap/export', [StudentController::class, 'exportRecap'])->name('students.recap.export');

    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/export', [AttendanceController::class, 'export'])->name('attendances.export');
    Route::get('/attendances/student/{student}', [AttendanceController::class, 'studentMonthly'])->name('attendances.student');
    Route::get('/leaves', [AttendanceController::class, 'leaves'])->name('leaves.index');
    Route::delete('/leaves/{attendance}', [AttendanceController::class, 'destroyLeave'])->name('leaves.destroy');
    Route::get('/journals', [AttendanceController::class, 'journals'])->name('journals.index');
    Route::patch('/journals/{journal}/review', [AttendanceController::class, 'reviewJournal'])->name('journals.review');

    Route::get('/mentors', [MasterController::class, 'mentors'])->name('mentors.index');
    Route::get('/mentors/export', [MasterController::class, 'exportMentors'])->name('mentors.export');
    Route::post('/mentors/import', [MasterController::class, 'importMentors'])->name('mentors.import');
    Route::get('/mentors/create', [MasterController::class, 'createMentor'])->name('mentors.create');
    Route::post('/mentors', [MasterController::class, 'storeMentor'])->name('mentors.store');
    Route::get('/mentors/{mentor}/edit', [MasterController::class, 'editMentor'])->name('mentors.edit');
    Route::put('/mentors/{mentor}', [MasterController::class, 'updateMentor'])->name('mentors.update');
    Route::delete('/mentors/{mentor}', [MasterController::class, 'destroyMentor'])->name('mentors.destroy');

    Route::get('/schools', [MasterController::class, 'schools'])->name('schools.index');
    Route::get('/schools/export', [MasterController::class, 'exportSchools'])->name('schools.export');
    Route::post('/schools/import', [MasterController::class, 'importSchools'])->name('schools.import');
    Route::get('/schools/create', [MasterController::class, 'createSchool'])->name('schools.create');
    Route::post('/schools', [MasterController::class, 'storeSchool'])->name('schools.store');
    Route::get('/schools/{school}/edit', [MasterController::class, 'editSchool'])->name('schools.edit');
    Route::put('/schools/{school}', [MasterController::class, 'updateSchool'])->name('schools.update');
    Route::delete('/schools/{school}', [MasterController::class, 'destroySchool'])->name('schools.destroy');

    Route::get('/majors', [MasterController::class, 'majors'])->name('majors.index');
    Route::get('/majors/export', [MasterController::class, 'exportMajors'])->name('majors.export');
    Route::post('/majors/import', [MasterController::class, 'importMajors'])->name('majors.import');
    Route::get('/majors/create', [MasterController::class, 'createMajor'])->name('majors.create');
    Route::post('/majors', [MasterController::class, 'storeMajor'])->name('majors.store');
    Route::get('/majors/{major}/edit', [MasterController::class, 'editMajor'])->name('majors.edit');
    Route::put('/majors/{major}', [MasterController::class, 'updateMajor'])->name('majors.update');
    Route::delete('/majors/{major}', [MasterController::class, 'destroyMajor'])->name('majors.destroy');

    Route::get('/work-schedules', [MasterController::class, 'workSchedule'])->name('work-schedules.index');
    Route::put('/work-schedules', [MasterController::class, 'updateWorkSchedule'])->name('work-schedules.update');

    Route::get('/users', [MasterController::class, 'users'])->name('users.index');
    Route::get('/users/create', [MasterController::class, 'createUser'])->name('users.create');
    Route::post('/users', [MasterController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [MasterController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [MasterController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [MasterController::class, 'destroyUser'])->name('users.destroy');

    // CMS Modules
    Route::get('/apk', [CmsController::class, 'apk'])->name('apk.index');
    Route::post('/apk', [CmsController::class, 'updateApk'])->middleware('throttle:5,1')->name('apk.update');
    Route::put('/apk/{apkRelease}', [CmsController::class, 'updateApkMeta'])->name('apk.meta-update');
    Route::delete('/apk/{apkRelease}', [CmsController::class, 'destroyApk'])->name('apk.destroy');
    Route::get('/apk/{apkRelease}/download', [CmsController::class, 'downloadApkRelease'])->name('apk.download-release');
    Route::post('/apk/chunk', [CmsController::class, 'uploadApkChunk'])->name('apk.chunk');
    Route::get('/apk/upload-status/{uploadId}', [CmsController::class, 'apkUploadStatus'])->name('apk.status');
    Route::post('/apk/upload-complete', [CmsController::class, 'completeApkUpload'])->name('apk.complete');
    Route::delete('/apk/upload-cancel/{uploadId}', [CmsController::class, 'cancelApkUpload'])->name('apk.cancel');
    Route::get('/articles', [CmsController::class, 'articles'])->name('articles.index');
    Route::get('/articles/create', [CmsController::class, 'createArticle'])->name('articles.create');
    Route::post('/articles', [CmsController::class, 'storeArticle'])->name('articles.store');
    Route::get('/articles/{article}/edit', [CmsController::class, 'editArticle'])->name('articles.edit');
    Route::put('/articles/{article}', [CmsController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{article}', [CmsController::class, 'destroyArticle'])->name('articles.destroy');

    Route::get('/products', [CmsController::class, 'products'])->name('products.index');
    Route::get('/products/create', [CmsController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [CmsController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [CmsController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [CmsController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [CmsController::class, 'destroyProduct'])->name('products.destroy');

    Route::get('/messages', [CmsController::class, 'messages'])->name('messages.index');
    Route::patch('/messages/{message}/read', [CmsController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [CmsController::class, 'destroyMessage'])->name('messages.destroy');

    Route::get('/galleries', [CmsController::class, 'galleries'])->name('galleries.index');
    Route::get('/galleries/create', [CmsController::class, 'createGallery'])->name('galleries.create');
    Route::post('/galleries', [CmsController::class, 'storeGallery'])->name('galleries.store');
    Route::get('/galleries/{gallery}/edit', [CmsController::class, 'editGallery'])->name('galleries.edit');
    Route::put('/galleries/{gallery}', [CmsController::class, 'updateGallery'])->name('galleries.update');
    Route::delete('/galleries/{gallery}', [CmsController::class, 'destroyGallery'])->name('galleries.destroy');

    Route::get('/testimonials', [CmsController::class, 'testimonials'])->name('testimonials.index');
    Route::get('/testimonials/create', [CmsController::class, 'createTestimonial'])->name('testimonials.create');
    Route::post('/testimonials', [CmsController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [CmsController::class, 'editTestimonial'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [CmsController::class, 'updateTestimonial'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [CmsController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    // Operations & Finance Modules
    Route::get('/projects', [OperationsController::class, 'projects'])->name('projects.index');
    Route::post('/projects', [OperationsController::class, 'storeProject'])->name('projects.store');
    Route::patch('/projects/{project}/status', [OperationsController::class, 'updateProjectStatus'])->name('projects.status');
    Route::delete('/projects/{project}', [OperationsController::class, 'destroyProject'])->name('projects.destroy');
    Route::get('/payments', [OperationsController::class, 'payments'])->name('payments.index');
    Route::post('/payments/generate', [OperationsController::class, 'generateMonthlyPayments'])->name('payments.generate');
    Route::get('/payments/create', [OperationsController::class, 'createPayment'])->name('payments.create');
    Route::post('/payments', [OperationsController::class, 'storePayment'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [OperationsController::class, 'editPayment'])->name('payments.edit');
    Route::put('/payments/{payment}', [OperationsController::class, 'updatePayment'])->name('payments.update');
    Route::patch('/payments/{payment}/mode', [OperationsController::class, 'togglePaymentMode'])->name('payments.toggle-mode');
    Route::patch('/payments/{payment}/paid', [OperationsController::class, 'markPaymentPaid'])->name('payments.paid');
    Route::get('/payments/{payment}/receipt', [OperationsController::class, 'paymentReceipt'])->name('payments.receipt');
    Route::delete('/payments/{payment}', [OperationsController::class, 'destroyPayment'])->name('payments.destroy');

    Route::get('/cashbooks', [OperationsController::class, 'cashbooks'])->name('cashbooks.index');
    Route::get('/cashbooks/create', [OperationsController::class, 'createCashbook'])->name('cashbooks.create');
    Route::post('/cashbooks', [OperationsController::class, 'storeCashbook'])->name('cashbooks.store');
    Route::get('/cashbooks/{cashbook}/edit', [OperationsController::class, 'editCashbook'])->name('cashbooks.edit');
    Route::put('/cashbooks/{cashbook}', [OperationsController::class, 'updateCashbook'])->name('cashbooks.update');
    Route::delete('/cashbooks/{cashbook}', [OperationsController::class, 'destroyCashbook'])->name('cashbooks.destroy');

    Route::get('/alumni', [OperationsController::class, 'alumni'])->name('alumni.index');
    Route::get('/alumni/export', [OperationsController::class, 'exportAlumni'])->name('alumni.export');
    Route::post('/alumni/graduate', [OperationsController::class, 'graduateStudent'])->name('alumni.graduate');
    Route::patch('/alumni/{student}/activate', [OperationsController::class, 'activateStudent'])->name('alumni.activate');
});

Route::prefix('mentor')->name('mentor.')->middleware(['auth', 'mentor'])->group(function () {
    Route::get('/dashboard', [MentorPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/global-search', [GlobalSearchController::class, 'mentor'])->name('global-search');
    Route::get('/students', [MentorPortalController::class, 'students'])->name('students.index');
    Route::get('/attendances', [MentorPortalController::class, 'attendances'])->name('attendances.index');
    Route::get('/leaves', [MentorPortalController::class, 'leaves'])->name('leaves.index');
    Route::get('/journals', [MentorPortalController::class, 'journals'])->name('journals.index');
    Route::patch('/journals/{journal}/review', [MentorPortalController::class, 'reviewJournal'])->name('journals.review');
});

Route::prefix('student')->name('student.')->middleware(['auth', 'student'])->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/camera', [StudentPortalController::class, 'camera'])->name('camera');
    Route::post('/check-in', [StudentPortalController::class, 'checkIn'])->name('check-in');
    Route::post('/check-out', [StudentPortalController::class, 'checkOut'])->name('check-out');
    Route::get('/leave', [StudentPortalController::class, 'leaveIndex'])->name('leave.index');
    Route::post('/leave', [StudentPortalController::class, 'leave'])->name('leave');
    Route::put('/leave/{attendance}', [StudentPortalController::class, 'updateLeave'])->name('leave.update');
    Route::delete('/leave/{attendance}', [StudentPortalController::class, 'destroyLeave'])->name('leave.destroy');
    Route::get('/attendances', [StudentPortalController::class, 'attendances'])->name('attendances');
    Route::get('/journals', [StudentPortalController::class, 'journals'])->name('journals');
    Route::get('/projects', [StudentPortalController::class, 'projects'])->name('projects');
    Route::post('/projects', [StudentPortalController::class, 'storeProject'])->name('projects.store');
    Route::post('/journals', [StudentPortalController::class, 'storeJournal'])->name('journals.store');
    Route::put('/journals/{journal}', [StudentPortalController::class, 'updateJournal'])->name('journals.update');
    Route::delete('/journals/{journal}', [StudentPortalController::class, 'destroyJournal'])->name('journals.destroy');
    Route::get('/payments', [StudentPortalController::class, 'payments'])->name('payments');
    Route::post('/payments/{payment}/proof', [StudentPortalController::class, 'uploadPaymentProof'])->name('payments.proof');
    Route::get('/payments/{payment}/receipt', [StudentPortalController::class, 'paymentReceipt'])->name('payments.receipt');
    Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
    Route::get('/biodata', [StudentPortalController::class, 'biodata'])->name('biodata');
    Route::post('/avatar', [StudentPortalController::class, 'updateAvatar'])->name('avatar.update');
    Route::get('/guide', [StudentPortalController::class, 'guide'])->name('guide');
    Route::get('/testimonials', [StudentPortalController::class, 'testimonials'])->name('testimonials');
    Route::post('/testimonials', [StudentPortalController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::put('/testimonials/{testimonial}', [StudentPortalController::class, 'updateTestimonial'])->name('testimonials.update');
});
