@extends('frontend.dashboard')
@section('frontend_title', $site['siteTitle'] . ' | ' . $site['tagline'])
@section('frontend_contents')

    @include('frontend.home.01_hero')

    @include('frontend.home.02_years_experience')

    @include('frontend.home.03_toolbox')

    @include('frontend.home.04_featured_projects')

    @include('frontend.home.05_services')

    @include('frontend.home.06_process')

    @include('frontend.home.07_call_to_action')

@endsection
