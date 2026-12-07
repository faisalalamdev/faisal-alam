@extends('admin.dashboard')
@section('admin_title', 'Clear Cache — Admin')
@section('admin_page_title', 'Clear Cache')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <h2 class="page-title">Clear Cache</h2>
            <p class="text-sm text-muted">Refresh the website when it still shows old data after a change or update.</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.45fr_1fr] gap-6 items-start">

        <section class="card" aria-labelledby="ccListTitle">
            <div class="card-h">
                <h2 id="ccListTitle">What will be cleared</h2>
                <span class="badge">{{ count($caches) }} caches</span>
            </div>
            <ul id="cacheList">
                @foreach ($caches as $key => $cache)
                    <li class="cc-row" data-cache="{{ $key }}">
                        <span class="ic c1 cc-ic" data-state="ready" aria-hidden="true">
                            <svg class="ic-ready" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                            <svg class="ic-busy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 3a9 9 0 1 0 9 9" /></svg>
                            <svg class="ic-fail" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-sm">{{ $cache['title'] }}</p>
                            <p class="text-xs text-muted">{{ $cache['text'] }}</p>
                        </div>
                        <span class="cc-status text-xs text-muted" data-status></span>
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="space-y-6">

            <section class="card" aria-labelledby="ccRunTitle">
                <div class="card-h">
                    <h2 id="ccRunTitle">Clear everything</h2>
                </div>
                <div class="card-b space-y-4">
                    <div class="cc-note">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6zM9 12l2 2 4-4" /></svg>
                        <p>Safe to run. No data, images or settings are deleted. The first visit afterwards may load a little slower while the cache rebuilds.</p>
                    </div>
                    <button type="button" id="clearCacheBtn" class="btn btn-primary w-full !py-3 cc-btn">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 11a8 8 0 0 0-14.9-3.5M4 4v4h4M4 13a8 8 0 0 0 14.9 3.5M20 20v-4h-4" /></svg>
                        <span>Clear all cache</span>
                    </button>
                    <p class="text-xs text-muted text-center" id="lastCleared">
                        @if ($lastCleared)
                            Last cleared {{ \Illuminate\Support\Carbon::parse($lastCleared)->diffForHumans() }}
                        @else
                            Not cleared from here yet
                        @endif
                    </p>
                </div>
            </section>

            <section class="card" aria-labelledby="ccWhenTitle">
                <div class="card-h">
                    <h2 id="ccWhenTitle">When to use it</h2>
                </div>
                <ol class="card-b space-y-3 text-sm">
                    <li class="flex gap-3"><span class="cc-num">1</span>After uploading new files or an update to the live server.</li>
                    <li class="flex gap-3"><span class="cc-num">2</span>When a change in the admin panel is not visible on the website.</li>
                    <li class="flex gap-3"><span class="cc-num">3</span>When a page shows old text, images or links.</li>
                </ol>
            </section>

        </div>

    </div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/cache.js') }}"></script>
@endpush
