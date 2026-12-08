<footer class="site-footer mt-16">

    <div class="max-w-6xl mx-auto px-5 py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-muted">

        <p class="flex items-center gap-2">
            <img src="{{ asset('assets/frontend/images/logo-icon-64.png') }}" alt="" width="32" height="32" class="w-8 h-8 rounded-md" loading="lazy" decoding="async">
            © {{ date('Y') }} {{ \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'] }} · {{ \Illuminate\Support\Str::after($site['siteTitle'], '— ') ?: $site['tagline'] }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-1">
            <a class="hover:text-brand transition" href="{{ route('home') }}">Home</a>
            <a class="hover:text-brand transition" href="{{ route('about') }}">About</a>
            <a class="hover:text-brand transition" href="{{ route('services') }}">Services</a>
            <a class="hover:text-brand transition" href="{{ route('pricing') }}">Pricing</a>
            <a class="hover:text-brand transition" href="{{ route('projects') }}">Projects</a>
            <a class="hover:text-brand transition" href="{{ route('experience') }}">Experience</a>
            <a class="hover:text-brand transition" href="{{ route('blog') }}">Blog</a>
        </div>

        <div class="flex items-center gap-4">
            @foreach (['github' => 'GitHub', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'twitter' => 'X'] as $key => $label)
                @if ($site[$key])
                    <a class="hover:text-brand transition" target="_blank" rel="noopener" href="{{ $site[$key] }}">{{ $label }}</a>
                @endif
            @endforeach
            @if ($site['email'])
                <a class="hover:text-brand transition" href="mailto:{{ $site['email'] }}">Email</a>
            @endif
        </div>

    </div>

</footer>
