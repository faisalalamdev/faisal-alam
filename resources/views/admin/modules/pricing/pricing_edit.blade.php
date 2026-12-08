@extends('admin.dashboard')
@section('admin_title', 'Edit package — Admin')
@section('admin_page_title', 'Edit package')
@section('admin_contents')

    @include('admin.modules.pricing.pricing_form')

@endsection

@push('admin_scripts')
    <script src="@versioned('assets/backend/js/pricing-form.js')"></script>
@endpush
