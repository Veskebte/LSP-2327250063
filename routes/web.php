<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/scholarships', [ScholarshipController::class, 'index'])
    ->name('scholarships.index');

Route::get('/scholarships/{id}', [ScholarshipController::class, 'show'])
    ->name('scholarships.show');

Route::get('/announcements', [AnnouncementController::class, 'index'])
    ->name('announcements.index');

Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [ScholarshipController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Pengajuan Beasiswa
    |--------------------------------------------------------------------------
    */

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('application.index');

    Route::get('/applications/{id}', [ApplicationController::class, 'show'])
        ->name('application.show');

    Route::get('/scholarships/{id}/apply', [ApplicationController::class, 'create'])
        ->name('application.create');

    Route::post('/scholarships/{id}/apply', [ApplicationController::class, 'store'])
        ->name('application.store');

    /*
    |--------------------------------------------------------------------------
    | Pembayaran
    |--------------------------------------------------------------------------
    */

    Route::get('/payments/{application}', [PaymentController::class, 'create'])
        ->name('payment.create');

    Route::post('/payments/{application}', [PaymentController::class, 'store'])
        ->name('payment.store');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Verifikasi Pengguna
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::put('/users/{id}/status', [UserController::class, 'updateStatus'])
            ->name('users.status');

        /*
        |--------------------------------------------------------------------------
        | Kelola Beasiswa
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'scholarships',
            AdminScholarshipController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Verifikasi Pengajuan
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/applications',
            [AdminApplicationController::class, 'index']
        )->name('applications.index');

        Route::get(
            '/applications/{id}',
            [AdminApplicationController::class, 'show']
        )->name('applications.show');

        Route::put(
            '/applications/{id}/approve',
            [AdminApplicationController::class, 'approve']
        )->name('applications.approve');

        Route::put(
            '/applications/{id}/reject',
            [AdminApplicationController::class, 'reject']
        )->name('applications.reject');

        /*
        |--------------------------------------------------------------------------
        | Verifikasi Pembayaran
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payments',
            [AdminPaymentController::class, 'index']
        )->name('payments.index');

        Route::get(
            '/payments/{id}',
            [AdminPaymentController::class, 'show']
        )->name('payments.show');

        Route::put(
            '/payments/{id}/approve',
            [AdminPaymentController::class, 'approve']
        )->name('payments.approve');

        Route::put(
            '/payments/{id}/reject',
            [AdminPaymentController::class, 'reject']
        )->name('payments.reject');

        /*
        |--------------------------------------------------------------------------
        | Kelola Pengumuman
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'announcements',
            AdminAnnouncementController::class
        );

    });
