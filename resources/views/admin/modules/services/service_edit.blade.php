@extends('admin.dashboard')
@section('admin_title', 'Edit service — Admin')
@section('admin_page_title', 'Edit service')
@section('admin_contents')

    @include('admin.modules.services.service_form')

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/service-form.js') }}"></script>
@endpush
