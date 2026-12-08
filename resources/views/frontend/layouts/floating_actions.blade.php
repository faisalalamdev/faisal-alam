{{-- Bottom-right floating actions: WhatsApp chat launcher (top) and Back to Top (bottom). --}}
@php($ownerFirstName = \Illuminate\Support\Str::before(\Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'], ' '))
<div class="fab-stack" data-fab-stack>

    @if ($site['whatsappUrl'])
        <div class="wa-launcher" data-wa>
            <div class="wa-panel" id="wa-panel" role="dialog" aria-labelledby="wa-title" aria-hidden="true" data-wa-panel>
                <div class="wa-head">
                    <span class="wa-avatar">
                        <img src="{{ asset('assets/frontend/images/logo-icon-64.png') }}" alt="" width="40" height="40" loading="lazy" decoding="async">
                        <i aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <p id="wa-title" class="font-semibold leading-tight">{{ $ownerFirstName }} · WhatsApp</p>
                        <p class="text-xs opacity-80">{{ $site['location'] ?: 'Bangladesh' }} · <span data-wa-time>BST (GMT+6)</span></p>
                    </div>
                    <button type="button" class="wa-close" data-wa-close aria-label="Close chat">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                    </button>
                </div>
                <div class="wa-body">
                    <p class="wa-bubble">Hi there 👋<br>Tell me a little about your project and I'll get back to you on WhatsApp.</p>
                    <div class="wa-topics" data-wa-topics>
                        @foreach ([
                            'Laravel website' => "Hi! I'd like to discuss a Laravel website project.",
                            'WordPress website' => "Hi! I'd like to discuss a WordPress website project.",
                            'E-commerce store' => "Hi! I'm planning an e-commerce store and would like to discuss it.",
                            'Pricing' => 'Hi! I have a question about your website packages and pricing.',
                        ] as $topic => $text)
                            <button type="button" data-wa-topic="{{ $text }}">{{ $topic }}</button>
                        @endforeach
                    </div>
                    <form class="wa-form" data-wa-form action="{{ $site['whatsappUrl'] }}" target="_blank">
                        <label for="wa-message" class="sr-only">Your message</label>
                        <textarea id="wa-message" name="text" rows="2" maxlength="500" placeholder="Type your message…" data-wa-input></textarea>
                        <button type="submit" class="wa-send" aria-label="Send on WhatsApp">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.4 20.4 21 12 3.4 3.6 3.4 10l12.6 2-12.6 2z" /></svg>
                        </button>
                    </form>
                    <p class="wa-note">Opens WhatsApp in a new tab.</p>
                </div>
            </div>

            <button type="button" class="fab fab-wa" data-wa-toggle aria-expanded="false" aria-controls="wa-panel" aria-label="Chat on WhatsApp">
                <span class="fab-label" aria-hidden="true">Chat with me</span>
                <svg class="fab-ic-open w-7 h-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z" /></svg>
                <svg class="fab-ic-close w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </div>
    @endif

    <button type="button" class="fab fab-top" data-back-to-top aria-label="Back to top" tabindex="-1">
        <svg class="fab-ring" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" pathLength="100" /><circle cx="24" cy="24" r="22" pathLength="100" data-top-progress /></svg>
        <svg class="w-5 h-5 relative" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6" /></svg>
    </button>

</div>
