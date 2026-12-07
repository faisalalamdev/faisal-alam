@extends('admin.dashboard')
@section('admin_title', 'New post — Admin')
@section('admin_page_title', 'New post')
@section('admin_contents')

    @include('admin.modules.blog.blog_form')

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/blog-form.js') }}"></script>
@endpush
