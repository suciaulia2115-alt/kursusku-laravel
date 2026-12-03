<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VisitorRegistrationController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| PENDAFTARAN VISITOR TANPA LOGIN - UAS
|--------------------------------------------------------------------------
*/

Route::get('/daftar-visitor', [VisitorRegistrationController::class, 'create'])
    ->name('visitor.register');

Route::post('/daftar-visitor', [VisitorRegistrationController::class, 'store'])
    ->name('visitor.register.store');

/*
|--------------------------------------------------------------------------
| LOGIN DAN AUTENTIKASI
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/change-password', [AuthController::class, 'showLocalPasswordForm'])
    ->name('password.local.form');

Route::post('/change-password', [AuthController::class, 'updateLocalPassword'])
    ->name('password.local.update');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| HALAMAN YANG MEMERLUKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

/*
|--------------------------------------------------------------------------
| DATA PESERTA - ADMIN DAN OPERATOR
|--------------------------------------------------------------------------
*/

// Admin dan Operator boleh melihat, menambah, dan mengedit peserta.
Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::resource('participants', ParticipantController::class)
        ->except(['destroy']);

});

/*
|--------------------------------------------------------------------------
| HAPUS PESERTA - KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');

});

/*
|--------------------------------------------------------------------------
| ENROLLMENT DAN PENDAFTARAN KURSUS - ADMIN DAN OPERATOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);

    Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran/preview', [EnrollmentController::class, 'store'])
        ->name('pendaftaran.preview');

});

/*
|--------------------------------------------------------------------------
| KETERSEDIAAN KURSI KURSUS
|--------------------------------------------------------------------------
*/

Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => [
            'course' => 'Web Dasar',
            'remaining' => 12,
        ],

        2 => [
            'course' => 'PHP Dasar',
            'remaining' => 8,
        ],

        3 => [
            'course' => 'Laravel Dasar',
            'remaining' => 4,
        ],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->name('courses.availability');

/*
|--------------------------------------------------------------------------
| CRUD KURSUS - ADMIN DAN OPERATOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::resource('courses', CourseController::class);

});

/*
|--------------------------------------------------------------------------
| HALAMAN ERD
|--------------------------------------------------------------------------
*/

Route::view('/erd', 'erd')
    ->name('erd');
