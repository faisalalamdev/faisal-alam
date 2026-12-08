@extends('admin.dashboard')
@section('admin_title', 'Pricing — Admin')
@section('admin_page_title', 'Pricing')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-bold">Pricing packages</h2>
        <p class="text-sm text-muted">Packages shown on the public pricing page. All prices are in Bangladeshi Taka (৳).</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pricing') }}" target="_blank" rel="noopener" class="btn btn-ghost">View page</a>
        <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add package</a>
    </div>
</div>
<div class="card">
    <div class="card-h">
        <div class="relative w-full sm:w-72"><input id="q" type="search" class="field !pl-10" placeholder="Search…"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg></span></div>
        <div class="flex flex-wrap items-center gap-2">
            <select id="fCat" class="field !w-auto !py-2"><option value="">All categories</option>@foreach (\App\Models\PricingPlan::CATEGORIES as $category)<option>{{ $category }}</option>@endforeach</select>
            <select id="fVis" class="field !w-auto !py-2"><option value="">All</option><option value="true">Visible</option><option value="false">Hidden</option></select>
        </div>
    </div>
    <div id="tbl"></div>
</div>

@endsection

@push('admin_scripts')
    <script src="@versioned('assets/backend/js/pricing.js')"></script>
@endpush
