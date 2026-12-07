@extends('admin.layouts.auth')
@section('auth_title', 'Forgot password')
@section('auth_page', 'forgot')
@section('auth_contents')

            @if (session('status'))
                <div id="sentWrap" class="text-center">
                    <div class="ic c3 mx-auto !w-14 !h-14 mb-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg></div>
                    <h1 class="text-2xl font-bold">Check your email</h1>
                    <p class="text-sm text-muted mt-2">If an account exists for <b class="text-ink">{{ old('email') }}</b>, a password reset link has been sent. It expires in {{ config('auth.passwords.admins.expire', 60) }} minutes.</p>
                </div>
            @else
                <div id="forgotWrap">
                    <div class="ic c1 mx-auto !w-14 !h-14 mb-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/></svg></div>
                    <h1 class="text-2xl font-bold text-center">Forgot password?</h1>
                    <p class="text-sm text-muted text-center mt-1 mb-6">Enter your email and we'll send you a reset link.</p>

                    <form id="forgotForm" method="POST" action="{{ route('admin.password.email') }}" novalidate class="space-y-4">
                        @csrf
                        <div>
                            <label class="label" for="email">Email address</label>
                            <input class="field @error('email') invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@example.com" required autofocus>
                            @error('email')<p class="err show">{{ $message }}</p>@enderror
                        </div>
                        <button class="btn btn-primary w-full !py-3" type="submit">Send reset link</button>
                    </form>
                </div>
            @endif

            <p class="text-center text-sm mt-6"><a class="text-brand hover:underline" href="{{ route('admin.login') }}">← Back to login</a></p>

@endsection
