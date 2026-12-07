<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsVisit;
use App\Services\Analytics\VisitorDetector;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    /**
     * Date ranges offered by the filter.
     *
     * @var array<string, string>
     */
    public const RANGES = [
        'today' => 'Today',
        '7d' => 'Last 7 days',
        '30d' => 'Last 30 days',
        '90d' => 'Last 90 days',
        '12m' => 'Last 12 months',
    ];

    /**
     * Request (device) filter.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'all' => 'All Requests',
        'desktop' => 'Desktop',
        'mobile' => 'Mobile',
        'tablet' => 'Tablet',
    ];

    private const LIMIT = 50;

    public function index(Request $request): View
    {
        $range = array_key_exists($request->query('range'), self::RANGES) ? $request->query('range') : '30d';
        $type = array_key_exists($request->query('type'), self::TYPES) ? $request->query('type') : 'all';

        [$start, $end, $bucket] = $this->period($range);

        $views = $this->views($start, $end, $type);
        $totalViews = (clone $views)->count();

        $visits = $this->visits($start, $end, $type);
        $visitCount = (clone $visits)->count();
        $bounces = (clone $visits)->where('page_views', '<=', 1)->count();
        $avgSeconds = (int) round((float) (clone $visits)->avg(DB::raw($this->durationSql())));

        $stats = [
            'views' => $totalViews,
            'visitors' => (clone $views)->distinct()->count('analytics_visits.visitor_key'),
            'bounceRate' => $visitCount ? round($bounces / $visitCount * 100, 1) : 0,
            'avgTime' => $this->duration($avgSeconds),
        ];

        $sections = [
            'pages' => ['title' => 'Pages', 'items' => $this->breakdown($views, 'analytics_page_views.path', $totalViews)],
            'referrers' => ['title' => 'Referrers', 'items' => $this->breakdown((clone $views)->whereNotNull('analytics_visits.referrer_host'), 'analytics_visits.referrer_host')],
            'browsers' => ['title' => 'Browser', 'items' => $this->breakdown($views, 'analytics_visits.browser', $totalViews)],
            'os' => ['title' => 'Operating Systems', 'items' => $this->breakdown($views, 'analytics_visits.os', $totalViews)],
            'devices' => ['title' => 'Devices', 'items' => $this->breakdown($views, 'analytics_visits.device', $totalViews)],
            'countries' => ['title' => 'Countries', 'items' => $this->countries($views, $totalViews)],
        ];

        return view('admin.modules.analytics.analytics', [
            'ranges' => self::RANGES,
            'types' => self::TYPES,
            'range' => $range,
            'type' => $type,
            'stats' => $stats,
            'sections' => $sections,
            'periodLabel' => $start->format('M d, Y').' – '.$end->format('M d, Y'),
            'adminData' => ['analytics' => $this->timeline($views, $start, $end, $bucket)],
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    private function period(string $range): array
    {
        $end = now()->endOfDay();

        return match ($range) {
            'today' => [now()->startOfDay(), $end, 'hour'],
            '7d' => [now()->subDays(6)->startOfDay(), $end, 'day'],
            '90d' => [now()->subDays(89)->startOfDay(), $end, 'day'],
            '12m' => [now()->subMonths(11)->startOfMonth(), $end, 'month'],
            default => [now()->subDays(29)->startOfDay(), $end, 'day'],
        };
    }

    /**
     * Page views in the period, joined with their visit.
     */
    private function views(Carbon $start, Carbon $end, string $type): Builder
    {
        return AnalyticsPageView::query()
            ->join('analytics_visits', 'analytics_visits.id', '=', 'analytics_page_views.visit_id')
            ->whereBetween('analytics_page_views.created_at', [$start, $end])
            ->when($type !== 'all', fn ($q) => $q->where('analytics_visits.device', ucfirst($type)));
    }

    /**
     * Visits that started in the period.
     */
    private function visits(Carbon $start, Carbon $end, string $type): Builder
    {
        return AnalyticsVisit::query()
            ->whereBetween('started_at', [$start, $end])
            ->when($type !== 'all', fn ($q) => $q->where('device', ucfirst($type)));
    }

    /**
     * Views per value of a column, most viewed first.
     *
     * @return array<int, array{label: string, views: int, pct: float}>
     */
    private function breakdown(Builder $views, string $column, ?int $total = null): array
    {
        $rows = (clone $views)
            ->selectRaw("{$column} as label, COUNT(*) as views")
            ->groupBy($column)
            ->orderByDesc('views')
            ->limit(self::LIMIT)
            ->toBase()
            ->get();

        $total ??= (int) $rows->sum('views');

        return $rows->map(fn ($row) => [
            'label' => (string) ($row->label ?? 'Unknown'),
            'views' => (int) $row->views,
            'pct' => $total ? round($row->views / $total * 100, 1) : 0,
        ])->all();
    }

    /**
     * @return array<int, array{label: string, views: int, pct: float, flag: string}>
     */
    private function countries(Builder $views, int $total): array
    {
        return collect($this->breakdown($views, 'analytics_visits.country', $total))
            ->map(function ($row) {
                $code = $row['label'] === 'Unknown' || $row['label'] === '' ? null : $row['label'];

                return array_merge($row, ['flag' => VisitorDetector::flag($code), 'label' => VisitorDetector::countryName($code)]);
            })
            ->all();
    }

    /**
     * Views and unique visitors per hour, day or month, with empty buckets filled in.
     *
     * @return array{labels: array<int, string>, views: array<int, int>, visitors: array<int, int>}
     */
    private function timeline(Builder $views, Carbon $start, Carbon $end, string $bucket): array
    {
        $key = $this->bucketSql($bucket, 'analytics_page_views.created_at');

        $rows = (clone $views)
            ->selectRaw("{$key} as bucket, COUNT(*) as views, COUNT(DISTINCT analytics_visits.visitor_key) as visitors")
            ->groupBy(DB::raw($key))
            ->toBase()
            ->get()
            ->keyBy(fn ($row) => (string) $row->bucket);

        $labels = $viewCounts = $visitorCounts = [];
        $cursor = $start->copy();

        while ($cursor <= $end) {
            [$id, $label, $step] = match ($bucket) {
                'hour' => [$cursor->format('H'), $cursor->format('H:00'), 'addHour'],
                'month' => [$cursor->format('Y-m'), $cursor->format('M Y'), 'addMonth'],
                default => [$cursor->format('Y-m-d'), $cursor->format('M d'), 'addDay'],
            };

            $labels[] = $label;
            $viewCounts[] = (int) ($rows[$id]->views ?? 0);
            $visitorCounts[] = (int) ($rows[$id]->visitors ?? 0);
            $cursor->{$step}();
        }

        return ['labels' => $labels, 'views' => $viewCounts, 'visitors' => $visitorCounts];
    }

    private function bucketSql(string $bucket, string $column): string
    {
        $driver = DB::connection()->getDriverName();

        return match ($driver) {
            'sqlite' => match ($bucket) {
                'hour' => "strftime('%H', {$column})",
                'month' => "strftime('%Y-%m', {$column})",
                default => "date({$column})",
            },
            'pgsql' => match ($bucket) {
                'hour' => "to_char({$column}, 'HH24')",
                'month' => "to_char({$column}, 'YYYY-MM')",
                default => "to_char({$column}, 'YYYY-MM-DD')",
            },
            default => match ($bucket) {
                'hour' => "DATE_FORMAT({$column}, '%H')",
                'month' => "DATE_FORMAT({$column}, '%Y-%m')",
                default => "DATE({$column})",
            },
        };
    }

    private function durationSql(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => '(julianday(last_seen_at) - julianday(started_at)) * 86400',
            'pgsql' => 'EXTRACT(EPOCH FROM (last_seen_at - started_at))',
            default => 'TIMESTAMPDIFF(SECOND, started_at, last_seen_at)',
        };
    }

    /**
     * "18m 55s", "1h 4m" or "42s".
     */
    private function duration(int $seconds): string
    {
        if ($seconds >= 3600) {
            return intdiv($seconds, 3600).'h '.intdiv($seconds % 3600, 60).'m';
        }

        return $seconds >= 60 ? intdiv($seconds, 60).'m '.($seconds % 60).'s' : $seconds.'s';
    }
}
