<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormateurSessionController;
use App\Http\Controllers\FormationCatalogController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\ParticipantEnrollmentController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────

Route::middleware('locale')->get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('show.login');
});
Route::get('/formations', [FormationCatalogController::class, 'index'])->name('formations.catalog');

Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['fr', 'en'], true), 404);

    session(['locale' => $locale]);

    if (auth()->check()) {
        auth()->user()->forceFill(['langue' => $locale])->save();
    }

    return back();
})->name('locale.switch');

// ─── Auth (guests only) ───────────────────────────────────────────────────────

Route::middleware(['guest', 'locale'])->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('show.register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('show.login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}',  [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',         [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth', 'locale'])->group(function () {
    Route::get('/participant/enrollments', [ParticipantEnrollmentController::class, 'index'])->name('participant.enrollments');
    Route::get('/formateur/sessions', [FormateurSessionController::class, 'index'])->name('formateur.sessions');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ─── Protected Dashboards (auth + role) ─────────────────────────────────────

Route::middleware(['auth', 'active', 'locale'])->group(function () {

    Route::middleware('role:super_admin')
        ->get('/dashboard/super-admin', [DashboardController::class, 'superAdmin'])
        ->name('super_admin.dashboard');

    Route::middleware('role:super_admin|admin')
        ->get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    Route::middleware('role:super_admin|admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');
            Route::resource('categories', CategoryController::class)->except(['show']);

            Route::patch('formations/{formation}/toggle', [FormationController::class, 'toggleStatus'])->name('formations.toggle');
            Route::resource('formations', FormationController::class)->except(['show']);

            Route::patch('users/{user}/toggle', [\App\Http\Controllers\UserController::class, 'toggleStatus'])->name('users.toggle');
            Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);
        });

    Route::middleware('role:formateur')
        ->get('/dashboard/formateur', [DashboardController::class, 'formateur'])
        ->name('formateur.dashboard');

    Route::middleware('role:participant')
        ->get('/dashboard/participant', [DashboardController::class, 'participant'])
        ->name('participant.dashboard');
});
