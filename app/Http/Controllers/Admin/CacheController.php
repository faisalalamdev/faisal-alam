<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class CacheController extends Controller
{
    /**
     * Every cache this page clears, in display order.
     *
     * @var array<string, array{title: string, text: string, command: string}>
     */
    public const CACHES = [
        'application' => ['title' => 'Application cache', 'text' => 'Stored data such as settings, menus and content lists.', 'command' => 'cache:clear'],
        'config' => ['title' => 'Config cache', 'text' => 'Cached configuration and .env values.', 'command' => 'config:clear'],
        'route' => ['title' => 'Route cache', 'text' => 'Cached list of website addresses.', 'command' => 'route:clear'],
        'view' => ['title' => 'View cache', 'text' => 'Compiled page templates.', 'command' => 'view:clear'],
        'event' => ['title' => 'Event cache', 'text' => 'Cached event listeners.', 'command' => 'event:clear'],
        'compiled' => ['title' => 'Compiled files', 'text' => 'Compiled framework class files.', 'command' => 'clear-compiled'],
        'optimize' => ['title' => 'Optimize cache', 'text' => 'Bootstrap files created by optimize.', 'command' => 'optimize:clear'],
    ];

    private const LAST_CLEARED_KEY = 'admin_cache_last_cleared';

    /**
     * The Clear Cache page.
     */
    public function index(): View
    {
        return view('admin.modules.cache.clear_cache', [
            'caches' => self::CACHES,
            'lastCleared' => $this->lastCleared(),
        ]);
    }

    /**
     * Clear every cache one by one and report the result of each.
     */
    public function clear(): JsonResponse
    {
        $results = [];

        foreach (self::CACHES as $key => $cache) {
            try {
                Artisan::call($cache['command']);
                $results[$key] = ['ok' => true, 'message' => 'Cleared'];
            } catch (Throwable $e) {
                report($e);
                $results[$key] = ['ok' => false, 'message' => $e->getMessage()];
            }
        }

        Setting::flush();

        $failed = collect($results)->where('ok', false)->count();
        $clearedAt = now();

        // Saved after cache:clear so the time survives the clear itself.
        Cache::forever(self::LAST_CLEARED_KEY, $clearedAt->toIso8601String());

        return response()->json([
            'message' => $failed ? "{$failed} cache(s) could not be cleared" : 'All caches cleared',
            'results' => $results,
            'clearedAt' => $clearedAt->toIso8601String(),
            'clearedAtLabel' => 'just now',
        ], $failed === count($results) ? 500 : 200);
    }

    /**
     * When the caches were last cleared from this page.
     */
    private function lastCleared(): ?string
    {
        try {
            return Cache::get(self::LAST_CLEARED_KEY);
        } catch (Throwable) {
            return null;
        }
    }
}
