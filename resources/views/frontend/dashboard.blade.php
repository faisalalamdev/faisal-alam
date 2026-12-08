<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = html_entity_decode(trim($__env->yieldContent('frontend_title')), ENT_QUOTES | ENT_HTML5) ?: $site['siteTitle'];
        $metaDescription = html_entity_decode(trim($__env->yieldContent('frontend_description')), ENT_QUOTES | ENT_HTML5) ?: $site['metaDescription'];
        $metaImage = html_entity_decode(trim($__env->yieldContent('frontend_image')), ENT_QUOTES | ENT_HTML5) ?: asset('assets/frontend/images/profile.jpg');
        $canonical = html_entity_decode(trim($__env->yieldContent('frontend_canonical')), ENT_QUOTES | ENT_HTML5) ?: url()->current();
        $siteName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'];
        $socialLinks = array_values(array_filter([$site['github'], $site['linkedin'], $site['facebook'], $site['twitter'], $site['website']]));
        $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
        $siteSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => $siteName,
                    'description' => $site['metaDescription'],
                    'inLanguage' => 'en',
                ],
                array_filter([
                    '@type' => 'Person',
                    '@id' => url('/') . '#person',
                    'name' => $siteName,
                    'jobTitle' => $site['tagline'],
                    'url' => url('/'),
                    'email' => $site['email'] ? 'mailto:' . $site['email'] : null,
                    'telephone' => $site['phone'] ?: null,
                    'image' => asset('assets/frontend/images/profile.jpg'),
                    'address' => $site['location'] ? ['@type' => 'PostalAddress', 'addressLocality' => $site['location']] : null,
                    'sameAs' => $socialLinks ?: null,
                ]),
            ],
        ];
        $siteConfig = [
            'email' => $site['email'],
            'phone' => $site['phone'],
            'wa' => preg_replace('/\D+/', '', (string) $site['whatsapp']),
            'github' => $site['github'],
            'linkedin' => $site['linkedin'],
            'web' => $site['website'],
            'theme' => $site['defaultTheme'] ?: 'light',
            'contactUrl' => route('contact.store'),
            'pingUrl' => route('analytics.ping'),
            'timezone' => config('app.timezone'),
        ];
    @endphp

    <title>{{ $metaTitle }}</title>

    <meta name="description" content="{{ $metaDescription }}">
    @php($metaKeywords = html_entity_decode(trim($__env->yieldContent('frontend_keywords')), ENT_QUOTES | ENT_HTML5) ?: $site['metaKeywords'])
    @if ($metaKeywords)
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="@yield('frontend_robots', 'index, follow')">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">

    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="@yield('frontend_og_type', 'website')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <meta name="theme-color" content="#161626">

    @if ($site['faviconUrl'])
        <link rel="icon" href="{{ $site['faviconUrl'] }}">
    @else
        <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/frontend/images/favicon-32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/frontend/images/favicon-16.png') }}">
    @endif
    <link rel="apple-touch-icon" href="{{ asset('assets/frontend/images/apple-touch-icon.png') }}">
    <link rel="preload" href="{{ asset('assets/fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="@versioned('assets/frontend/css/style.css')">
    {{-- Tailwind utilities load after the theme CSS, the same order the Tailwind CDN used --}}
    <link rel="stylesheet" href="@versioned('assets/frontend/css/tailwind.css')">

    <script>
        window.SITE = {!! json_encode($siteConfig, $jsonFlags) !!};
    </script>
    <script src="@versioned('assets/frontend/js/layout.js')"></script>

    <script type="application/ld+json">{!! json_encode($siteSchema, $jsonFlags) !!}</script>
    @stack('frontend_schema')
</head>

<body class="font-sans">

    @include('frontend.layouts.header')

    <main id="main">

        @yield('frontend_contents')

    </main>

    @include('frontend.layouts.footer')

    @include('frontend.layouts.floating_actions')

    <script src="@versioned('assets/frontend/js/main.js')"></script>
    <script src="@versioned('assets/frontend/js/pages.js')"></script>

</body>

</html>
