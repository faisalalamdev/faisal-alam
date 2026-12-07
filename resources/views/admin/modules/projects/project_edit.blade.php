@extends('admin.dashboard')
@section('admin_title', 'Edit project — Admin')
@section('admin_page_title', 'Edit project')
@section('admin_contents')

    @include('admin.modules.projects.project_form')

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/project-form.js') }}"></script>
@endpush
