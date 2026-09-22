<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaxReturnController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/inloggen', [LoginController::class, 'create'])->name('login');
    Route::post('/inloggen', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/uitloggen', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/mijn-overzicht', DashboardController::class)->name('dashboard');

    Route::get('/aangiften', [TaxReturnController::class, 'index'])->name('tax-returns.index');
    Route::get('/aangiften/{taxReturn}', [TaxReturnController::class, 'show'])->name('tax-returns.show');

    Route::get('/aanslagen', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/aanslagen/{assessment}', [AssessmentController::class, 'show'])->name('assessments.show');

    Route::get('/berichten', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/berichten/{message}', [MessageController::class, 'show'])->name('messages.show');

    Route::get('/mijn-gegevens', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/mijn-gegevens', [ProfileController::class, 'update'])->name('profile.update');
});
