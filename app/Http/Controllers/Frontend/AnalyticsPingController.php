<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Middleware\TrackVisit;
use App\Models\AnalyticsVisit;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AnalyticsPingController extends Controller
{
    /**
     * Keeps the current visit alive while the page stays open, so visit time is measured.
     */
    public function __invoke(Request $request): Response
    {
        $now = now();
        $visitorId = $request->cookie(TrackVisit::VISITOR_COOKIE);

        AnalyticsVisit::query()
            ->where(function ($query) use ($request, $visitorId) {
                $query->where('session_key', hash('sha256', $request->session()->getId()));

                if (is_string($visitorId) && $visitorId !== '') {
                    $query->orWhere('visitor_key', hash_hmac('sha256', $visitorId, (string) config('app.key')));
                }
            })
            ->where('last_seen_at', '>=', $now->copy()->subMinutes(AnalyticsVisit::TIMEOUT_MINUTES))
            ->latest('id')
            ->limit(1)
            ->update(['last_seen_at' => $now]);

        return response()->noContent();
    }
}
