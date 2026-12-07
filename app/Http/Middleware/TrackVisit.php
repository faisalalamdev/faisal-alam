<?php

namespace App\Http\Middleware;

use App\Models\AnalyticsPageView;
use App\Models\AnalyticsVisit;
use App\Services\Analytics\VisitorDetector;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Records page views on the public website for Site Analytics.
 * No IP addresses are stored: visitors are identified by a random first-party cookie.
 */
class TrackVisit
{
    public const VISITOR_COOKIE = 'fa_vid';

    public function __construct(private VisitorDetector $detector)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldTrack($request, $response)) {
            return $response;
        }

        try {
            $visitorId = $request->cookie(self::VISITOR_COOKIE);

            if (! is_string($visitorId) || ! Str::isUuid($visitorId)) {
                $visitorId = (string) Str::uuid();
                $response->headers->setCookie(Cookie::make(self::VISITOR_COOKIE, $visitorId, 60 * 24 * 365, null, null, $request->isSecure(), true, false, 'Lax'));
            }

            // The rows are written in terminate(), after the response has been sent to the browser,
            // so tracking never slows the page down.
$request->attributes->set(self::VISITOR_COOKIE, [$visitorId, $request->session()->getId()]);
        } catch (Throwable $e) {
            report($e);
        }

        return $response;
    }

    /**
     * Runs after the response has been sent (terminable middleware).
     */
    public function terminate(Request $request, Response $response): void
    {
        [$visitorId, $sessionId] = $request->attributes->get(self::VISITOR_COOKIE) ?? [null, null];

        if (! is_string($visitorId) || ! is_string($sessionId)) {
            return;
        }

        try {
            $this->record($request, $visitorId, $sessionId);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && ! $request->ajax()
            && ! $request->prefetch()
            && $response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && ! auth('admin')->check()
            && ! $this->detector->isBot($request);
    }

    private function record(Request $request, string $visitorId, string $sessionId): void
    {
        $now = now();
        $sessionKey = hash('sha256', $sessionId);
        $path = '/'.ltrim(substr($request->path(), 0, 250), '/');

        $visit = AnalyticsVisit::query()
            ->where('session_key', $sessionKey)
            ->where('last_seen_at', '>=', $now->copy()->subMinutes(AnalyticsVisit::TIMEOUT_MINUTES))
            ->latest('id')
            ->first();

        if (! $visit) {
            $agent = (string) $request->userAgent();

            $visit = AnalyticsVisit::query()->create([
                'session_key' => $sessionKey,
                'visitor_key' => hash_hmac('sha256', $visitorId, (string) config('app.key')),
                'entry_path' => $path,
                'referrer_host' => $this->detector->referrer($request),
                'browser' => $this->detector->browser($agent),
                'os' => $this->detector->os($agent),
                'device' => $this->detector->device($agent),
                'country' => $this->detector->country($request),
                'page_views' => 0,
                'started_at' => $now,
                'last_seen_at' => $now,
            ]);
        }

        AnalyticsPageView::query()->create(['visit_id' => $visit->id, 'path' => $path, 'created_at' => $now]);
        $visit->increment('page_views', 1, ['last_seen_at' => $now]);

        // Keep the tables small: occasionally drop data older than 13 months.
        if (random_int(1, 500) === 1) {
            AnalyticsVisit::query()->where('started_at', '<', $now->copy()->subMonths(13))->delete();
        }
    }
}
