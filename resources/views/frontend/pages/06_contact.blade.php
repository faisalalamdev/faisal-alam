@extends('frontend.dashboard')
@php($ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'])
@section('frontend_title', 'Contact | ' . $ownerName)
@section('frontend_description', 'Contact ' . $ownerName . ' to discuss your Laravel or WordPress project, timeline and budget.')
@section('frontend_contents')

    <section class="hero-bg pt-14 pb-8 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pb-6">
            <p class="eyebrow reveal">Contact</p>
            <h1 class="h1 mt-2 max-w-3xl reveal">Let's <span class="hl">work together</span></h1>
            <p class="lead mt-3 reveal">Tell me about your project, timeline and budget — I usually reply quickly.</p>
        </div>
    </section>

    <section class="py-12">

        <div class="max-w-6xl mx-auto px-5 grid lg:grid-cols-[1fr_1.6fr] gap-8">

            <div class="space-y-3">

                @if ($site['email'])
                    <a href="mailto:{{ $site['email'] }}" class="card hoverable tint-top tint-bg c1 p-4 block reveal">
                        <p class="text-xs font-semibold text-brand uppercase tracking-wider">Email</p>
                        <p class="mt-0.5 font-medium break-all">{{ $site['email'] }}</p>
                    </a>
                @endif

                @if ($site['phone'])
                    <a href="{{ $site['phoneHref'] }}" class="card hoverable tint-top tint-bg c2 p-4 block reveal">
                        <p class="text-xs font-semibold text-brand uppercase tracking-wider">Phone</p>
                        <p class="mt-0.5 font-medium break-all">{{ $site['phone'] }}</p>
                    </a>
                @endif

                @if ($site['whatsappUrl'])
                    <a href="{{ $site['whatsappUrl'] }}" class="card hoverable tint-top tint-bg c3 p-4 block reveal" target="_blank" rel="noopener">
                        <p class="text-xs font-semibold text-brand uppercase tracking-wider">WhatsApp</p>
                        <p class="mt-0.5 font-medium break-all">Message me directly</p>
                    </a>
                @endif

                @if ($site['location'])
                    <div class="card hoverable tint-top tint-bg c4 p-4 block reveal">
                        <p class="text-xs font-semibold text-brand uppercase tracking-wider">Location</p>
                        <address class="mt-0.5 font-medium break-all not-italic">{{ $site['location'] }}</address>
                    </div>
                @endif

                <div class="card p-4 reveal">
                    <p class="text-xs font-semibold text-brand uppercase tracking-wider mb-2">Elsewhere</p>
                    <div class="flex flex-wrap gap-4 text-sm">
                        @foreach (['github' => 'GitHub', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'twitter' => 'X', 'website' => 'Portfolio'] as $key => $label)
                            @if ($site[$key])
                                <a class="hover:text-brand" target="_blank" rel="noopener" href="{{ $site[$key] }}">{{ $label }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>

            </div>

            <form data-contact-form method="POST" action="{{ route('contact.store') }}" class="card p-6 space-y-4 reveal">
                @csrf

                @if (session('contact_status'))
                    <p class="text-sm text-brand" role="status">{{ session('contact_status') }}</p>
                @endif

                <div class="hidden" aria-hidden="true">
                    <label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm text-muted">Name</span>
                        <input class="field mt-1" name="name" value="{{ old('name') }}" maxlength="120" required placeholder="Your name">
                        <span data-error-for="name" class="@error('name') @else hidden @enderror block text-xs text-red-500 mt-1">@error('name'){{ $message }}@enderror</span>
                    </label>
                    <label class="block">
                        <span class="text-sm text-muted">Email</span>
                        <input class="field mt-1" name="email" value="{{ old('email') }}" maxlength="190" type="email" required placeholder="you@example.com">
                        <span data-error-for="email" class="@error('email') @else hidden @enderror block text-xs text-red-500 mt-1">@error('email'){{ $message }}@enderror</span>
                    </label>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm text-muted">Subject</span>
                        <input class="field mt-1" name="subject" value="{{ old('subject', $selectedPlan ? $selectedPlan->name . ' (' . $selectedPlan->formattedPrice() . ' package)' : '') }}" maxlength="190" placeholder="Project inquiry">
                        <span data-error-for="subject" class="@error('subject') @else hidden @enderror block text-xs text-red-500 mt-1">@error('subject'){{ $message }}@enderror</span>
                    </label>
                    <label class="block">
                        <span class="text-sm text-muted">Budget (optional)</span>
                        <select class="field mt-1" name="budget">
                            <option value="">Select…</option>
                            @foreach ($budgetOptions as $budget)
                                <option @selected(old('budget', $selectedPlan?->budgetLabel()) === $budget)>{{ $budget }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm text-muted">Message</span>
                    <textarea class="field mt-1" name="message" rows="6" required minlength="10" maxlength="5000" placeholder="Tell me about your project…">{{ old('message') }}</textarea>
                        <span data-error-for="message" class="@error('message') @else hidden @enderror block text-xs text-red-500 mt-1">@error('message'){{ $message }}@enderror</span>
                </label>

                <div class="flex flex-wrap items-center gap-4">
                    <button class="btn btn-primary" type="submit">
                        Send message
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </button>
                    <span data-contact-note class="text-sm text-muted" role="status"></span>
                </div>

            </form>

        </div>

    </section>

@endsection
