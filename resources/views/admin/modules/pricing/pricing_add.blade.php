@extends('admin.dashboard')
@section('admin_title', 'Add package — Admin')
@section('admin_page_title', 'Add package')
@section('admin_contents')

    @include('admin.modules.pricing.pricing_form')

@endsection

@push('admin_scripts')
    <script src="@versioned('assets/backend/js/pricing-form.js')"></script>
@endpush
