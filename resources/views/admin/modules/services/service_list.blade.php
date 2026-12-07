@extends('admin.dashboard')
@section('admin_title', 'Services — Admin')
@section('admin_page_title', 'Services')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6"><div><h2 class="text-xl font-bold">Services</h2><p class="text-sm text-muted">What you offer to clients.</p></div><div class="flex flex-wrap gap-2"><a href="{{ route('admin.services.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add service</a></div></div><div class="card"><div class="card-h"><div class="relative w-full sm:w-72"><input id="q" type="search" class="field !pl-10" placeholder="Search…"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg></span></div><div class="flex flex-wrap items-center gap-2"><select id="fVis" class="field !w-auto !py-2"><option value="">All</option><option value="true">Visible</option><option value="false">Hidden</option></select></div></div><div id="tbl"></div></div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/services.js') }}"></script>
@endpush
