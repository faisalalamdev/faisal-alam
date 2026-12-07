<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Admin\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Admin\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')
->prefix('admin')
->as('admin.')
->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth:admin')
->prefix('admin')
->as('admin.')
->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/

Route::middleware('auth:admin')
->prefix('admin')
->as('admin.')
->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::controller(ProjectController::class)->prefix('projects')->as('projects.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('bulk-delete', 'bulkDestroy')->name('bulk-destroy');
        Route::get('{project:id}/edit', 'edit')->name('edit');
        Route::put('{project:id}', 'update')->name('update');
        Route::patch('{project:id}/toggle', 'toggle')->name('toggle');
        Route::delete('{project:id}', 'destroy')->name('destroy');
    });

    // Blog posts
    Route::controller(PostController::class)->prefix('blog')->as('blog.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{post:id}/edit', 'edit')->name('edit');
        Route::put('{post:id}', 'update')->name('update');
        Route::delete('{post:id}', 'destroy')->name('destroy');
    });

    // Services
    Route::controller(ServiceController::class)->prefix('services')->as('services.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{service}/edit', 'edit')->name('edit');
        Route::put('{service}', 'update')->name('update');
        Route::patch('{service}/toggle', 'toggle')->name('toggle');
        Route::delete('{service}', 'destroy')->name('destroy');
    });

    // Skills
    Route::controller(SkillController::class)->prefix('skills')->as('skills.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{skill}', 'update')->name('update');
        Route::delete('{skill}', 'destroy')->name('destroy');
    });

    // Experience, education & training
    Route::controller(ExperienceController::class)->prefix('experience')->as('experience.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{experience}', 'update')->name('update');
        Route::delete('{experience}', 'destroy')->name('destroy');
    });

    // Messages
    Route::controller(MessageController::class)->prefix('messages')->as('messages.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('mark-all-read', 'markAllRead')->name('mark-all-read');
        Route::post('bulk-delete', 'bulkDestroy')->name('bulk-destroy');
        Route::patch('{message}', 'update')->name('update');
        Route::delete('{message}', 'destroy')->name('destroy');
    });

    // Site settings
    Route::controller(SettingController::class)->prefix('settings')->as('settings.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('resume', 'uploadResume')->name('resume');
        Route::post('branding/{key}', 'uploadBrand')->name('branding.upload');
        Route::delete('branding/{key}', 'resetBrand')->name('branding.reset');
        Route::put('{group}', 'update')->name('update');
    });

    // Profile
    // Clear Cache
    Route::controller(CacheController::class)->prefix('cache')->as('cache.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('clear', 'clear')->middleware('throttle:10,1')->name('clear');
    });

    // Site Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::controller(ProfileController::class)->prefix('profile')->as('profile.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/', 'update')->name('update');
        Route::post('avatar', 'avatar')->name('avatar');
        Route::delete('avatar', 'removeAvatar')->name('avatar.remove');
        Route::put('password', 'password')->name('password');
    });
});
