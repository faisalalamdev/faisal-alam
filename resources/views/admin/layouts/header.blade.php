<header id="topbar">
    <div class="h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0"><button type="button" id="sbToggle" class="icon-btn lg:hidden" aria-label="Menu"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg></button>
            <div class="min-w-0">
                <p class="text-xs text-muted leading-none">Admin</p>
                <h1 class="font-semibold leading-tight truncate">@yield('admin_page_title', 'Dashboard')</h1>
            </div>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm hidden sm:inline-flex"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                </svg> View site</a>
            <button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle theme"><span data-ic="sun"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                    </svg></span><span data-ic="moon" class="hidden"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                    </svg></span></button>
            <a href="{{ route('admin.messages.index') }}" class="icon-btn relative" aria-label="Messages"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0" />
                </svg><span class="nav-badge {{ $unreadCount ? '' : 'hidden' }} absolute -top-1 -right-1" data-unread>{{ $unreadCount }}</span></a>
            <div class="dd"><button type="button" data-dd aria-label="Account menu" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full border border-line bg-surface hover:border-brand transition"><img data-user-avatar class="w-8 h-8 rounded-full object-cover" src="{{ $adminUser?->avatar ? asset($adminUser->avatar) : asset('assets/backend/images/no-image.svg') }}" alt=""><span class="hidden sm:block text-sm font-medium max-w-[8rem] truncate" data-user-name>{{ $adminUser?->name }}</span></button>
                <div class="dd-menu">
                    <div class="px-3 py-2 border-b border-line mb-1">
                        <p class="font-semibold text-sm" data-user-name>{{ $adminUser?->name }}</p>
                        <p class="text-xs text-muted truncate" data-user-email>{{ $adminUser?->email }}</p>
                    </div>
                    <a href="{{ route('admin.profile.index') }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0" />
                        </svg> My profile</a><a href="{{ route('admin.settings.index') }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                        </svg> Site settings</a><button type="button" data-logout><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10" />
                        </svg> Log out</button>
                </div>
            </div>
        </div>
    </div>
</header>
