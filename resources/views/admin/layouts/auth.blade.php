<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('auth_title', 'Login') — Admin</title>

    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#161626">

    @if ($adminFavicon)
        <link rel="icon" href="{{ $adminFavicon }}">
    @else
        <link rel="icon" href="{{ asset('assets/backend/images/favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/backend/images/favicon-32.png') }}">
    @endif
    <link rel="apple-touch-icon" href="{{ asset('assets/backend/images/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('assets/backend/js/tailwind.config.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/admin.css') }}">
    <script src="{{ asset('assets/backend/js/boot.js') }}"></script>
</head>

<body class="font-sans" data-page="@yield('auth_page', 'login')">
    <button class="icon-btn fixed top-4 right-4" data-theme-toggle aria-label="Toggle theme"><span data-ic="sun"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></span><span data-ic="moon" class="hidden"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></span></button>

    <main class="auth-bg">
        <div id="authCard" class="card w-full max-w-md p-7 sm:p-9 rise shadow-2xl" @if ($errors->any()) data-failed="1" @endif>
            <div class="text-center">
                <a href="{{ route('admin.login') }}" class="inline-block mb-6">
                    <img data-logo="light" class="logo-light h-14 w-auto mx-auto" src="{{ $adminLogoLight }}" alt="{{ $adminSettings['siteTitle'] ?? config('app.name') }}">
                    <img data-logo="dark" class="logo-dark h-14 w-auto mx-auto" src="{{ $adminLogoDark }}" alt="{{ $adminSettings['siteTitle'] ?? config('app.name') }}">
                </a>
            </div>

            @yield('auth_contents')
        </div>
    </main>

    @php
        $authConfig = ['siteUrl' => url('/'), 'assetUrl' => asset('assets/backend') . '/', 'routes' => (object) [], 'csrf' => csrf_token()];
    @endphp
    <script>
        window.ADMIN_CONFIG = {!! json_encode($authConfig, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!};
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets/backend/js/admin-config.js') }}"></script>
    <script src="{{ asset('assets/backend/js/admin.js') }}"></script>
    <script src="{{ asset('assets/backend/js/auth.js') }}"></script>
</body>

</html>
