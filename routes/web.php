<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('members', MemberController::class);
    Route::resource('registrations', RegistrationController::class);
    Route::resource('payments', PaymentController::class);

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('packages', PackageController::class)->except(['index', 'show']);
        Route::resource('trainers', TrainerController::class)->except(['index', 'show']);
    });

    Route::resource('packages', PackageController::class)->only(['index', 'show']);
    Route::resource('trainers', TrainerController::class)->only(['index', 'show']);
});
