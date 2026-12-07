@extends('admin.layouts.auth')
@section('auth_title', 'Reset password')
@section('auth_page', 'reset')
@section('auth_contents')

            <div id="resetWrap">
                <h1 class="text-2xl font-bold text-center">Set a new password</h1>
                <p class="text-sm text-muted text-center mt-1 mb-6">Choose a strong password you haven't used before.</p>

                <form id="resetForm" method="POST" action="{{ route('admin.password.store') }}" novalidate class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <div>
                        <label class="label" for="email">Email address</label>
                        <input class="field @error('email') invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $request->email) }}" autocomplete="username" required>
                        @error('email')<p class="err show">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <div>
                            <div class="flex items-center justify-between">
                                <label class="label" for="password">New password</label>
                                <button type="button" class="text-xs text-brand hover:underline" data-toggle-pass="#password">Show</button>
                            </div>
                            <input class="field @error('password') invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required autofocus>
                            @error('password')<p class="err show">{{ $message }}</p>@enderror
                        </div>
                        <div id="strBar" class="strength mt-2"><span></span></div>
                        <p id="strLabel" class="hint"></p>
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="label" for="password_confirmation">Confirm password</label>
                            <button type="button" class="text-xs text-brand hover:underline" data-toggle-pass="#password_confirmation">Show</button>
                        </div>
                        <input class="field @error('password_confirmation') invalid @enderror" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        @error('password_confirmation')<p class="err show">{{ $message }}</p>@enderror
                    </div>
                    <button class="btn btn-primary w-full !py-3" type="submit">Update password</button>
                </form>
            </div>

            <p class="text-center text-sm mt-6"><a class="text-brand hover:underline" href="{{ route('admin.login') }}">← Back to login</a></p>

@endsection
