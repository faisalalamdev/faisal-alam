@extends('admin.dashboard')
@section('admin_title', 'Add project — Admin')
@section('admin_page_title', 'Add project')
@section('admin_contents')

    @include('admin.modules.projects.project_form')

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/project-form.js') }}"></script>
@endpush
