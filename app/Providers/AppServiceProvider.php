<?php

namespace App\Providers;

use App\View\Composers\AdminComposer;
use App\View\Composers\SiteComposer;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['frontend.*', 'errors.*', 'errors::*'], SiteComposer::class);

        View::composer(['admin.dashboard', 'admin.layouts.auth'], AdminComposer::class);

        // @versioned('assets/…/file.css') → asset URL with ?v=<last modified time>, so browsers can cache
        // CSS/JS for a long time and still pick up every deploy straight away.
        Blade::directive('versioned', fn (string $path) => "<?php echo e(asset({$path}).'?v='.(@filemtime(public_path({$path})) ?: '1')); ?>");
    }
}
