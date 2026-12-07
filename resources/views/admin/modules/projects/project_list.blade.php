@extends('admin.dashboard')
@section('admin_title', 'Projects — Admin')
@section('admin_page_title', 'Projects')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6"><div><h2 class="text-xl font-bold">Projects</h2><p class="text-sm text-muted">Manage every website in your portfolio.</p></div><div class="flex flex-wrap gap-2"><a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add project</a></div></div><div class="card"><div class="card-h"><div class="relative w-full sm:w-72"><input id="q" type="search" class="field !pl-10" placeholder="Search…"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg></span></div><div class="flex flex-wrap items-center gap-2"><select id="fCat" class="field !w-auto !py-2"><option value="">All categories</option></select><select id="fVis" class="field !w-auto !py-2"><option value="">All visibility</option><option value="true">Visible</option><option value="false">Hidden</option></select><select id="fFeat" class="field !w-auto !py-2"><option value="">All</option><option value="true">Featured</option><option value="false">Not featured</option></select><button id="bulkDel" class="btn btn-danger btn-sm hidden"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg> Delete selected (<span>0</span>)</button></div></div><div id="tbl"></div></div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/projects.js') }}"></script>
@endpush
