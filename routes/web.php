<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| User (Belum Login)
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
| User Sudah Login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Scholarship
|--------------------------------------------------------------------------
*/
Route::get('/scholarships', [ScholarshipController::class, 'index'])
    ->name('scholarships.index');

Route::get('/scholarships/{id}', [ScholarshipController::class, 'show'])
    ->name('scholarships.show');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Application
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get(
        '/applications',
        [ApplicationController::class,'index']
    )->name('application.index');

    Route::get(
        '/applications/{id}',
        [ApplicationController::class,'show']
    )->name('application.show');


    Route::get(
        '/scholarships/{id}/apply',
        [ApplicationController::class,'create']
    )->name('application.create');

    Route::post(
        '/scholarships/{id}/apply',
        [ApplicationController::class,'store']
    )->name('application.store');
});

/*
|--------------------------------------------------------------------------
| Payment
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get(
        '/payments/{application}',
        [PaymentController::class, 'create']
    )->name('payment.create');

    Route::post(
        '/payments/{application}',
        [PaymentController::class, 'store']
    )->name('payment.store');

});
