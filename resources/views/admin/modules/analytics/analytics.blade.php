@extends('admin.dashboard')
@section('admin_title', 'Site Analytics — Admin')
@section('admin_page_title', 'Site Analytics')
@section('admin_contents')

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <h2 class="page-title">Analytics Dashboard</h2>
            <p class="text-sm text-muted mt-1">Track your website performance and visitor insights · <span class="font-mono text-xs">{{ $periodLabel }}</span></p>
        </div>

        <form method="GET" action="{{ route('admin.analytics.index') }}" class="flex flex-wrap items-center gap-2" aria-label="Analytics filters">
            <button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle theme">
                <span data-ic="sun"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg></span>
                <span data-ic="moon" class="hidden"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" /></svg></span>
            </button>
            <label class="relative">
                <span class="sr-only">Date range</span>
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4" /></svg>
                <select name="range" class="field !w-auto !py-2 !pl-9 !pr-8 text-sm">
                    @foreach ($ranges as $value => $label)
                        <option value="{{ $value }}" @selected($range === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="sr-only">Request type</span>
                <select name="type" class="field !w-auto !py-2 !pr-8 text-sm">
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn btn-primary !py-2">Apply Filters</button>
        </form>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card an-card an-stat"><b>{{ number_format($stats['views']) }}</b><span>Views</span></div>
        <div class="card an-card an-stat"><b>{{ number_format($stats['visitors']) }}</b><span>Visitors</span></div>
        <div class="card an-card an-stat"><b>{{ rtrim(rtrim(number_format($stats['bounceRate'], 1), '0'), '.') }}%</b><span>Bounce Rate</span></div>
        <div class="card an-card an-stat"><b>{{ $stats['avgTime'] }}</b><span>Average Visit Time</span></div>
    </div>

    <section class="card an-card mt-6 p-5 sm:p-6" aria-labelledby="trafficTitle">
        <h3 id="trafficTitle" class="font-bold">Traffic Overview</h3>
        <p class="text-sm text-muted">{{ $range === 'today' ? 'Hourly' : ($range === '12m' ? 'Monthly' : 'Daily') }} visitor and page view trends</p>
        <div class="an-chart mt-4">
            <canvas id="trafficChart" aria-label="Views and visitors over time" role="img"></canvas>
            <p id="chartFallback" class="an-empty hidden">The chart could not be loaded.</p>
        </div>
    </section>

    @php
        $deviceIcons = ['Desktop' => 'M3 5h18v11H3zM8 20h8M12 16v4', 'Mobile' => 'M8 3h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM11 18h2', 'Tablet' => 'M6 3h12a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM11 18h2'];
        $rowsLayout = [['pages', 'referrers'], ['browsers', 'os', 'devices', 'countries']];
    @endphp

    @foreach ($rowsLayout as $row)
        <div class="grid {{ count($row) === 2 ? 'lg:grid-cols-2' : 'sm:grid-cols-2 xl:grid-cols-4' }} gap-6 mt-6">
            @foreach ($row as $key)
                @php $section = $sections[$key]; $items = $section['items']; @endphp
                <section class="card an-card flex flex-col" aria-labelledby="an-{{ $key }}" data-an-list>
                    <div class="flex items-center justify-between px-5 pt-5 pb-2">
                        <h3 id="an-{{ $key }}" class="font-bold">{{ $section['title'] }}</h3>
                        @if (count($row) === 2)
                            <span class="text-xs text-muted">Views</span>
                        @endif
                    </div>
                    <ul class="an-list {{ count($row) === 2 ? 'wide' : '' }} px-5 pb-3 flex-1">
                        @forelse ($items as $item)
                            <li class="{{ $loop->index >= 5 ? 'hidden' : '' }}" @if ($loop->index >= 5) data-extra @endif>
                                <span class="an-name">
                                    @if ($key === 'countries')
                                        <span class="an-flag" aria-hidden="true">{{ $item['flag'] }}</span>
                                    @elseif ($key === 'devices')
                                        <span class="an-mark" aria-hidden="true"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $deviceIcons[$item['label']] ?? $deviceIcons['Desktop'] }}" /></svg></span>
                                    @elseif (in_array($key, ['browsers', 'os'], true))
                                        <span class="an-mark" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($item['label'], 0, 2)) }}</span>
                                    @endif
                                    <span title="{{ $item['label'] }}">{{ $item['label'] }}</span>
                                </span>
                                <span class="an-num">{{ number_format($item['views']) }}</span>
                                <span class="an-bar" aria-hidden="true"><i style="width: {{ max(1, $item['pct']) }}%"></i></span>
                                <span class="an-pct">{{ rtrim(rtrim(number_format($item['pct'], 1), '0'), '.') }}%</span>
                            </li>
                        @empty
                            <li class="an-empty !block">No data for this period yet.</li>
                        @endforelse
                    </ul>
                    @if (count($items) > 5)
                        <button type="button" class="an-more" data-an-more aria-expanded="false">View All</button>
                    @endif
                </section>
            @endforeach
        </div>
    @endforeach

    <p class="text-xs text-muted mt-6">Visits from search bots and signed-in admins are not counted. No IP addresses are stored.</p>

@endsection

@push('admin_scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.js"></script>
    <script src="{{ asset('assets/backend/js/analytics.js') }}"></script>
@endpush
