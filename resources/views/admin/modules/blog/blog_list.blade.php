@extends('admin.dashboard')
@section('admin_title', 'Blog posts — Admin')
@section('admin_page_title', 'Blog posts')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6"><div><h2 class="text-xl font-bold">Blog posts & case studies</h2><p class="text-sm text-muted">Write and manage articles.</p></div><div class="flex flex-wrap gap-2"><a href="{{ route('admin.blog.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> New post</a></div></div><div class="card"><div class="card-h"><div class="relative w-full sm:w-72"><input id="q" type="search" class="field !pl-10" placeholder="Search…"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg></span></div><div class="flex flex-wrap items-center gap-2"><select id="fKind" class="field !w-auto !py-2"><option value="">All types</option></select><select id="fStatus" class="field !w-auto !py-2"><option value="">All status</option><option value="published">Published</option><option value="draft">Draft</option></select></div></div><div id="tbl"></div></div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/blog.js') }}"></script>
@endpush
