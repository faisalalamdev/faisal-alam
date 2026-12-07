@extends('admin.dashboard')
@section('admin_title', 'Dashboard — Admin')
@section('admin_page_title', 'Dashboard')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <h2 id="welcome" class="text-xl font-bold">Welcome back</h2>
            <p class="text-sm text-muted">Here's what's happening with your portfolio.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2"><span id="siteStatus"></span><a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg> Add project</a></div>
    </div>

    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card stat c1">
            <div class="flex items-center justify-between">
                <div class="ic"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    </svg></div><span id="sFeatured" class="text-xs text-muted"></span>
            </div>
            <p id="sProjects" class="text-3xl font-bold mt-4">0</p>
            <p class="text-sm text-muted">Projects</p>
        </div>
        <div class="card stat c2">
            <div class="flex items-center justify-between">
                <div class="ic"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13H5zM8 10h8M8 14h8M8 18h5" />
                    </svg></div>
            </div>
            <p id="sPosts" class="text-3xl font-bold mt-4">0</p>
            <p class="text-sm text-muted">Blog posts & case studies</p>
        </div>
        <div class="card stat c3">
            <div class="flex items-center justify-between">
                <div class="ic"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6" />
                    </svg></div><span id="sTotalMsgs" class="text-xs text-muted"></span>
            </div>
            <p id="sMsgs" class="text-3xl font-bold mt-4">0</p>
            <p class="text-sm text-muted">Unread messages</p>
        </div>
        <div class="card stat c4">
            <div class="flex items-center justify-between">
                <div class="ic"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m13 3-9 11h7l-1 7 9-11h-7z" />
                    </svg></div>
            </div>
            <p id="sServices" class="text-3xl font-bold mt-4">0</p>
            <p class="text-sm text-muted">Services</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-4 mt-4">
        <div class="card lg:col-span-2">
            <div class="card-h">
                <h2>Messages · last 6 months</h2><a class="text-sm text-brand hover:underline" href="{{ route('admin.messages.index') }}">Open inbox →</a>
            </div>
            <div class="card-b">
                <div id="bars" class="flex items-end gap-3 h-48"></div>
            </div>
        </div>
        <div class="card">
            <div class="card-h">
                <h2>Projects by category</h2>
            </div>
            <div class="card-b flex flex-col items-center gap-5">
                <div id="donut"></div>
                <ul id="donutLegend" class="w-full space-y-2"></ul>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-4 mt-4">
        <div class="card lg:col-span-2">
            <div class="card-h">
                <h2>Recent projects</h2><a class="text-sm text-brand hover:underline" href="{{ route('admin.projects.index') }}">View all →</a>
            </div>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Added</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="recentProjects"></tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-h">
                <h2>Recent messages</h2>
            </div>
            <div id="recentMsgs" class="p-2"></div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-h">
            <h2>Quick actions</h2>
        </div>
        <div class="card-b grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <a href="{{ route('admin.projects.create') }}" class="btn btn-ghost justify-start"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg> New project</a><a href="{{ route('admin.blog.create') }}" class="btn btn-ghost justify-start"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg> New blog post</a><a href="{{ route('admin.settings.index') }}#logos" class="btn btn-ghost justify-start"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <circle cx="9" cy="10" r="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 16-5-5-9 9" />
                </svg> Change logos</a><a href="{{ route('admin.settings.index') }}#system" class="btn btn-ghost justify-start"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                </svg> Maintenance mode</a>
        </div>
    </div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/dashboard.js') }}"></script>
@endpush
