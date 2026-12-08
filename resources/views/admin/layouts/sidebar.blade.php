@php
    $navItem = fn (string $pattern) => request()->routeIs($pattern) ? 'nav-item active' : 'nav-item';
@endphp
<aside id="sidebar" aria-label="Admin navigation">
    <div class="h-16 px-5 flex items-center border-b border-line"><a href="{{ route('admin.dashboard') }}" aria-label="Dashboard"><img data-logo="light" class="logo-light h-14 w-auto" src="{{ $adminLogoLight }}" alt="Logo"><img data-logo="dark" class="logo-dark h-14 w-auto" src="{{ $adminLogoDark }}" alt="Logo"></a></div>
    <nav class="flex-1 overflow-y-auto px-4 pb-4">
        <p class="nav-title">Main</p><a href="{{ route('admin.dashboard') }}" class="{{ $navItem('admin.dashboard') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4zM14 20h6v-9h-6zM4 20h6v-4H4zM14 8h6V4h-6z" />
            </svg><span>Dashboard</span></a>
        <p class="nav-title">Content</p><a href="{{ route('admin.projects.index') }}" class="{{ $navItem('admin.projects.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            </svg><span>Projects</span></a><a href="{{ route('admin.blog.index') }}" class="{{ $navItem('admin.blog.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13H5zM8 10h8M8 14h8M8 18h5" />
            </svg><span>Blog posts</span></a><a href="{{ route('admin.services.index') }}" class="{{ $navItem('admin.services.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m13 3-9 11h7l-1 7 9-11h-7z" />
            </svg><span>Services</span></a><a href="{{ route('admin.pricing.index') }}" class="{{ $navItem('admin.pricing.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12V4h8l10 10-8 8z" />
                <circle cx="7.5" cy="8.5" r="1.5" />
            </svg><span>Pricing</span></a><a href="{{ route('admin.skills.index') }}" class="{{ $navItem('admin.skills.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
            </svg><span>Skills</span></a><a href="{{ route('admin.experience.index') }}" class="{{ $navItem('admin.experience.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16v11H4zM9 8V5h6v3M4 13h16" />
            </svg><span>Experience</span></a>
        <p class="nav-title">Inbox</p><a href="{{ route('admin.messages.index') }}" class="{{ $navItem('admin.messages.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6" />
            </svg><span>Messages</span><span class="nav-badge {{ $unreadCount ? '' : 'hidden' }}" data-unread>{{ $unreadCount }}</span></a>
        <p class="nav-title">Account</p><a href="{{ route('admin.settings.index') }}" class="{{ $navItem('admin.settings.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
            </svg><span>Site settings</span></a><a href="{{ route('admin.cache.index') }}" class="{{ $navItem('admin.cache.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 11a8 8 0 0 0-14.9-3.5M4 4v4h4M4 13a8 8 0 0 0 14.9 3.5M20 20v-4h-4" />
            </svg><span>Clear cache</span></a><a href="{{ route('admin.analytics.index') }}" class="{{ $navItem('admin.analytics.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5M4 19h16M8 15l3.5-4 3 2.5L20 7" />
            </svg><span>Site analytics</span></a><a href="{{ route('admin.profile.index') }}" class="{{ $navItem('admin.profile.*') }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0" />
            </svg><span>My profile</span></a>
    </nav>
    <div class="p-4 border-t border-line space-y-1"><a class="nav-item" href="{{ route('home') }}" target="_blank" rel="noopener"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
            </svg><span>View website</span></a><button type="button" class="nav-item w-full" data-logout><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10" />
            </svg><span>Log out</span></button></div>
</aside>
