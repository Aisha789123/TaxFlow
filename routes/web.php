<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ToeslagApplicationController as AdminToeslagApplicationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaxReturnController;
use App\Http\Controllers\ToeslagApplicationController;
use App\Http\Controllers\ToeslagController;
use App\Models\ToeslagApplication;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/inloggen', [LoginController::class, 'create'])->name('login');
    Route::post('/inloggen', [LoginController::class, 'store'])->name('login.store');

    Route::get('/registreren', [RegisterController::class, 'create'])->name('register');
    Route::post('/registreren', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/wachtwoord-vergeten', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/wachtwoord-vergeten', [ForgotPasswordController::class, 'store'])->name('password.email');

    Route::get('/wachtwoord-resetten/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/wachtwoord-resetten', [ResetPasswordController::class, 'store'])->name('password.update');
});

// 'not-blocked' logs a user out as soon as an admin blocks the account.
Route::middleware(['auth', 'not-blocked'])->group(function () {
    Route::post('/uitloggen', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/mijn-overzicht', DashboardController::class)->name('dashboard');

    Route::get('/toeslagen', [ToeslagController::class, 'index'])->name('toeslagen.index');

    $toeslagTypes = implode('|', array_keys(ToeslagApplication::TYPES));

    Route::get('/toeslagen/aanvragen', [ToeslagApplicationController::class, 'index'])->name('toeslag-aanvragen.index');
    Route::get('/toeslagen/aanvragen/nieuw/{type}', [ToeslagApplicationController::class, 'create'])
        ->where('type', $toeslagTypes)->name('toeslag-aanvragen.create');
    Route::post('/toeslagen/aanvragen/nieuw/{type}', [ToeslagApplicationController::class, 'store'])
        ->where('type', $toeslagTypes)->name('toeslag-aanvragen.store');
    Route::get('/toeslagen/aanvragen/{aanvraag}/bewerken', [ToeslagApplicationController::class, 'edit'])->name('toeslag-aanvragen.edit');
    Route::patch('/toeslagen/aanvragen/{aanvraag}', [ToeslagApplicationController::class, 'update'])->name('toeslag-aanvragen.update');
    Route::patch('/toeslagen/aanvragen/{aanvraag}/annuleren', [ToeslagApplicationController::class, 'cancel'])->name('toeslag-aanvragen.cancel');
    Route::delete('/toeslagen/aanvragen/{aanvraag}', [ToeslagApplicationController::class, 'destroy'])->name('toeslag-aanvragen.destroy');

    Route::get('/aangiften', [TaxReturnController::class, 'index'])->name('tax-returns.index');
    Route::get('/aangiften/{taxReturn}', [TaxReturnController::class, 'show'])->name('tax-returns.show');

    Route::get('/aanslagen', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/aanslagen/{assessment}', [AssessmentController::class, 'show'])->name('assessments.show');

    Route::get('/berichten', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/berichten/{message}', [MessageController::class, 'show'])->name('messages.show');

    Route::get('/mijn-gegevens', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/mijn-gegevens', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/mijn-gegevens/wachtwoord', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Only admins can open these pages (see EnsureUserIsAdmin).
    Route::middleware('admin')->prefix('beheer')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('/gebruikers', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/gebruikers/{user}/blokkeren', [AdminUserController::class, 'block'])->name('users.block');
        Route::patch('/gebruikers/{user}/deblokkeren', [AdminUserController::class, 'unblock'])->name('users.unblock');
        Route::delete('/gebruikers/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/aanvragen', [AdminToeslagApplicationController::class, 'index'])->name('applications.index');
        Route::patch('/aanvragen/{aanvraag}/goedkeuren', [AdminToeslagApplicationController::class, 'approve'])->name('applications.approve');
        Route::patch('/aanvragen/{aanvraag}/afwijzen', [AdminToeslagApplicationController::class, 'reject'])->name('applications.reject');
    });
});
