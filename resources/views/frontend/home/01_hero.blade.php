<section class="hero-bg pt-14 pb-12" aria-labelledby="hero-title">

    <div class="max-w-6xl mx-auto px-5 grid md:grid-cols-[1.4fr_1fr] gap-10 items-center">

        <div>

            @if ($site['available'])
                <p class="inline-flex items-center gap-2 text-sm text-muted card !rounded-full px-3 py-1 reveal">
                    <span class="live-dot"></span>
                    Available for new projects
                </p>
            @endif

            @php
                // *text* in the headline is highlighted; otherwise "Laravel & WordPress" is.
                $heroTitle = e($site['heroTitle']);
                $heroTitle = str_contains($heroTitle, '*')
                    ? preg_replace('/\*(.+?)\*/', '<span class="hl">$1</span>', $heroTitle)
                    : str_replace('Laravel &amp; WordPress', '<span class="hl">Laravel &amp; WordPress</span>', $heroTitle);
            @endphp
            <h1 id="hero-title" class="h1 mt-5 reveal" style="--d:60ms">{!! $heroTitle !!}</h1>

            @if ($site['heroText'])
                <p class="lead mt-4 reveal" style="--d:120ms">{{ $site['heroText'] }}</p>
            @endif

            <div class="flex flex-wrap gap-3 mt-7 reveal" style="--d:180ms">
                <a href="{{ route('projects') }}" class="btn btn-primary">
                    View my work
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
                <a href="{{ route('contact') }}" class="btn btn-ghost">Contact me</a>
                @if ($site['resumePath'])
                    <a href="{{ $site['resumeUrl'] }}" download="{{ $site['resumeName'] }}" class="btn btn-ghost">Download CV</a>
                @endif
            </div>

        </div>

        <div class="reveal flex md:justify-end" style="--d:120ms">
            <div class="relative w-fit mx-auto">
                <div class="photo-frame">
                    <picture>
                        <source type="image/webp" srcset="{{ asset('assets/frontend/images/profile.webp') }}">
                        <img src="{{ asset('assets/frontend/images/profile.jpg') }}" width="226" height="283" alt="{{ \Illuminate\Support\Str::before($site['siteTitle'], ' —') }}" class="w-52 sm:w-56 object-cover" fetchpriority="high" decoding="async">
                    </picture>
                </div>
                <span class="float-badge b1">Laravel</span>
                <span class="float-badge b2">WordPress</span>
                <span class="float-badge b3">{{ $site['statSites'] }} live sites</span>
            </div>
        </div>

    </div>

</section>
