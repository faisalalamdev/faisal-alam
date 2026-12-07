@extends('admin.layouts.auth')
@section('auth_title', 'Login')
@section('auth_page', 'login')
@section('auth_contents')

            <h1 class="text-2xl font-bold text-center">Welcome back</h1>
            <p class="text-sm text-muted text-center mt-1 mb-6">Sign in to manage your portfolio.</p>

            @if (session('status'))
                <div class="mb-5 p-3 rounded-lg bg-tint1 text-sm text-center" role="status">{{ session('status') }}</div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('admin.login') }}" novalidate class="space-y-4">
                @csrf
                <div>
                    <label class="label" for="email">Email address</label>
                    <input class="field @error('email') invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@example.com" required autofocus>
                    @error('email')<p class="err show">{{ $message }}</p>@enderror
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label class="label" for="password">Password</label>
                        <button type="button" class="text-xs text-brand hover:underline" data-toggle-pass="#password">Show</button>
                    </div>
                    <input class="field @error('password') invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')<p class="err show">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="remember" value="1" class="accent-[rgb(var(--brand))]" @checked(old('remember'))> Remember me</label>
                    <a class="text-brand hover:underline" href="{{ route('admin.password.request') }}">Forgot password?</a>
                </div>
                <button id="loginBtn" class="btn btn-primary w-full !py-3" type="submit">Sign in</button>
            </form>

            <p class="text-center text-sm mt-6"><a class="text-muted hover:text-brand" href="{{ url('/') }}">← Back to website</a></p>

@endsection
