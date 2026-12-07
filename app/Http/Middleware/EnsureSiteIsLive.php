<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Shows the maintenance page to visitors while "Maintenance mode" is on in Site settings.
 * Signed-in admins still see the live site.
 */
class EnsureSiteIsLive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::get('maintenance') || auth('admin')->check()) {
            return $next($request);
        }

        $eta = null;

        try {
            $eta = Setting::get('maintenanceEta') ? Carbon::parse(Setting::get('maintenanceEta')) : null;
        } catch (Throwable) {
            $eta = null;
        }

        $response = response()->view('errors.503', ['eta' => $eta], 503);

        if ($eta && $eta->isFuture()) {
            $response->headers->set('Retry-After', (string) max(60, (int) now()->diffInSeconds($eta)));
        }

        return $response;
    }
}
