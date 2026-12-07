<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Shows the maintenance page on the public website while "Maintenance mode" is on in Site settings.
 *
 * Visitors get the maintenance page (HTTP 503). A signed-in admin keeps browsing the live site with a
 * notice bar on top, and can preview the maintenance page with ?maintenance-preview=1.
 * The admin panel is not behind this middleware, so it always stays available.
 */
class EnsureSiteIsLive
{
    public const PREVIEW_PARAM = 'maintenance-preview';

    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::get('maintenance')) {
            return $next($request);
        }

        $isAdmin = auth('admin')->check();

        if ($isAdmin && ! $request->boolean(self::PREVIEW_PARAM)) {
            View::share('maintenanceAdminNotice', true);

            return $this->noStore($next($request));
        }

        $eta = $this->eta();

        $response = $request->expectsJson()
            ? response()->json(['message' => 'The website is under maintenance. Please try again soon.'], 503)
            : response()->view('errors.503', ['eta' => $eta, 'adminPreview' => $isAdmin], 503);

        if ($eta && $eta->isFuture()) {
            $response->headers->set('Retry-After', (string) max(60, (int) now()->diffInSeconds($eta)));
        }

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $this->noStore($response);
    }

    /**
     * The expected "back online" time, if one was set.
     */
    private function eta(): ?Carbon
    {
        try {
            $value = Setting::get('maintenanceEta');

            return $value ? Carbon::parse($value) : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Never let browsers or proxies keep a copy, so switching the mode takes effect immediately.
     */
    private function noStore(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');

        return $response;
    }
}
