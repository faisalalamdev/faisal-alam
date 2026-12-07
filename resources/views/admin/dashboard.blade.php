<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('admin_title', 'Admin')</title>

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

<body class="font-sans">

    @include('admin.layouts.sidebar')

    <div id="sbOverlay"></div>

    <div class="with-sb min-h-screen flex flex-col">

        @include('admin.layouts.header')

        <main class="flex-1 p-4 sm:p-6 max-w-[1400px] w-full mx-auto">

             @yield('admin_contents')

        </main>

        @include('admin.layouts.footer')

    </div>

    <form id="logoutForm" method="POST" action="{{ route('admin.logout') }}" class="hidden">@csrf</form>

    @php
        $adminRoutes = [
            'login' => route('admin.login'),
            'dashboard' => route('admin.dashboard'),
            'projects.index' => route('admin.projects.index'),
            'projects.create' => route('admin.projects.create'),
            'projects.store' => route('admin.projects.store'),
            'projects.edit' => route('admin.projects.edit', '__ID__'),
            'projects.update' => route('admin.projects.update', '__ID__'),
            'projects.toggle' => route('admin.projects.toggle', '__ID__'),
            'projects.destroy' => route('admin.projects.destroy', '__ID__'),
            'projects.bulk-destroy' => route('admin.projects.bulk-destroy'),
            'blog.index' => route('admin.blog.index'),
            'blog.store' => route('admin.blog.store'),
            'blog.edit' => route('admin.blog.edit', '__ID__'),
            'blog.update' => route('admin.blog.update', '__ID__'),
            'blog.destroy' => route('admin.blog.destroy', '__ID__'),
            'services.index' => route('admin.services.index'),
            'services.store' => route('admin.services.store'),
            'services.edit' => route('admin.services.edit', '__ID__'),
            'services.update' => route('admin.services.update', '__ID__'),
            'services.toggle' => route('admin.services.toggle', '__ID__'),
            'services.destroy' => route('admin.services.destroy', '__ID__'),
            'skills.store' => route('admin.skills.store'),
            'skills.update' => route('admin.skills.update', '__ID__'),
            'skills.destroy' => route('admin.skills.destroy', '__ID__'),
            'experience.store' => route('admin.experience.store'),
            'experience.update' => route('admin.experience.update', '__ID__'),
            'experience.destroy' => route('admin.experience.destroy', '__ID__'),
            'messages.index' => route('admin.messages.index'),
            'messages.update' => route('admin.messages.update', '__ID__'),
            'messages.destroy' => route('admin.messages.destroy', '__ID__'),
            'messages.bulk-destroy' => route('admin.messages.bulk-destroy'),
            'messages.mark-all-read' => route('admin.messages.mark-all-read'),
            'settings.update' => route('admin.settings.update', '__ID__'),
            'settings.branding.upload' => route('admin.settings.branding.upload', '__ID__'),
            'settings.branding.reset' => route('admin.settings.branding.reset', '__ID__'),
            'settings.resume' => route('admin.settings.resume'),
            'settings.clear-cache' => route('admin.settings.clear-cache'),
            'profile.update' => route('admin.profile.update'),
            'profile.avatar' => route('admin.profile.avatar'),
            'profile.avatar.remove' => route('admin.profile.avatar.remove'),
            'profile.password' => route('admin.profile.password'),
        ];
    @endphp

    @php
        $adminConfig = [
            'siteUrl' => url('/') . '/',
            'assetUrl' => asset('assets/backend') . '/',
            'routes' => $adminRoutes,
            'csrf' => csrf_token(),
        ];
        $adminPayload = array_merge([
            'user' => $adminUser?->toAdminArray() ?? [],
            'settings' => $adminSettings,
            'unread' => $unreadCount,
        ], $adminData ?? []);
        $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    @endphp
    <script>
        window.ADMIN_CONFIG = {!! json_encode($adminConfig, $jsonFlags) !!};
        window.ADMIN_DATA = {!! json_encode($adminPayload, $jsonFlags) !!};
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets/backend/js/admin-config.js') }}"></script>
    <script src="{{ asset('assets/backend/js/store.js') }}"></script>
    <script src="{{ asset('assets/backend/js/admin.js') }}"></script>

    @if (session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', () => UI.toast('success', {!! json_encode(session('status'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}));
        </script>
    @endif

    @stack('admin_scripts')

</body>

</html>
