<?php

use App\Http\Controllers\Frontend\AnalyticsPingController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

Route::middleware('site.maintenance')->group(function () {
    Route::controller(HomeController::class)->middleware('track.visit')->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('about', 'about')->name('about');
        Route::get('services', 'services')->name('services');
        Route::get('experience', 'experience')->name('experience');
        Route::get('contact', 'contact')->name('contact');

        Route::get('projects', 'projects')->name('projects');
        Route::get('projects/{slug}', 'projectDetails')->name('projects.show');

        Route::get('blog', 'blog')->name('blog');
        Route::get('blog/{slug}', 'blogDetails')->name('blog.show');
    });

    Route::post('analytics/ping', AnalyticsPingController::class)
        ->middleware('throttle:120,1')
        ->name('analytics.ping');

    Route::post('contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contact.store');
});

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

/*
|--------------------------------------------------------------------------
| User & Admin
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
