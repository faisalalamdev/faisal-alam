@extends('frontend.dashboard')
@php
    $ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'];
    $lowestPrice = $plans->min('price');
    $categoryColors = ['Laravel' => 'c1', 'WordPress' => 'c2'];
    $categoryIntros = [
        'Laravel' => 'Custom-coded with Laravel — for businesses that need their own features, admin workflows and room to grow.',
        'WordPress' => 'Built on WordPress — quick to launch and easy to update yourself from a familiar dashboard.',
    ];
@endphp
@section('frontend_title', 'Website Development Pricing in Bangladesh (BDT) | ' . $ownerName)
@section('frontend_description', \Illuminate\Support\Str::limit('Clear BDT pricing for Laravel and WordPress portfolio and e-commerce websites' . ($lowestPrice ? ', starting from ' . \App\Services\Currency::format($lowestPrice) : '') . '. Features, deliverables and timelines for every package by ' . $ownerName . '.', 160))

@push('frontend_schema')
    @if ($plans->isNotEmpty())
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'OfferCatalog',
            'name' => 'Website development packages',
            'url' => route('pricing'),
            'itemListElement' => $plans->values()->map(fn ($plan, $i) => [
                '@type' => 'Offer',
                'position' => $i + 1,
                'name' => $plan->name,
                'description' => $plan->description,
                'price' => (string) $plan->price,
                'priceCurrency' => \App\Services\Currency::code(),
                'url' => route('pricing') . '#' . $plan->slug,
                'seller' => ['@id' => url('/') . '#person'],
                'itemOffered' => ['@type' => 'Service', 'name' => $plan->name, 'serviceType' => $plan->category . ' ' . $plan->typeLabel() . ' website development', 'areaServed' => 'BD'],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
@endpush

@section('frontend_contents')

    <section class="hero-bg pt-14 pb-8 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pb-6">
            <p class="eyebrow reveal">Pricing</p>
            <h1 class="h1 mt-2 max-w-3xl reveal">Clear packages, <span class="hl">honest prices.</span></h1>
            <p class="lead mt-3 reveal">Fixed starting prices in Bangladeshi Taka (৳) for Laravel and WordPress websites — what you get, how long it takes and what happens after launch.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-6xl mx-auto px-5">

            @if ($plans->isEmpty())
                <p class="text-muted">Packages will be listed here soon. <a href="{{ route('contact') }}" class="text-brand font-medium">Ask for a quote</a>.</p>
            @else
                <div data-plan-filters class="flex flex-wrap items-center gap-2 mb-10 reveal" role="group" aria-label="Filter packages">
                    <button type="button" data-filter="All" aria-pressed="true" class="btn btn-ghost !py-2 !px-5 text-sm filter !bg-brand !text-bg !border-brand">All packages</button>
                    @foreach ($plansByCategory->keys() as $category)
                        <button type="button" data-filter="{{ $category }}" aria-pressed="false" class="btn btn-ghost !py-2 !px-5 text-sm filter">{{ $category }}</button>
                    @endforeach
                </div>

                <div class="space-y-14">
                    @foreach ($plansByCategory as $category => $categoryPlans)
                        @php($color = $categoryColors[$category] ?? 'c' . ($loop->index % 4 + 1))
                        <div data-plan-group="{{ $category }}">
                            <div class="flex flex-wrap items-end justify-between gap-3 mb-6 reveal">
                                <div>
                                    <h2 class="h2 flex items-center gap-3"><span class="ic {{ $color }}" aria-hidden="true">{{ $category === 'WordPress' ? 'WP' : '</>' }}</span>{{ $category }} Development</h2>
                                    @isset($categoryIntros[$category])
                                        <p class="text-muted text-sm mt-2 max-w-2xl">{{ $categoryIntros[$category] }}</p>
                                    @endisset
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6 items-stretch">
                                @foreach ($categoryPlans as $plan)
                                    <article id="{{ $plan->slug }}" class="card price-card tint-top {{ $color }} {{ $plan->is_featured ? 'is-featured' : '' }} p-6 sm:p-7 flex flex-col reveal" style="--d:{{ $loop->index * 80 }}ms">
                                        @if ($plan->is_featured)
                                            <span class="plan-ribbon">Most requested</span>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="plan-type">
                                                @if ($plan->type === 'ecommerce')
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20 8H6.2M9 20h.01M17 20h.01" /></svg>
                                                @else
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><path stroke-linecap="round" d="M3 9h18M8 14h5" /></svg>
                                                @endif
                                                {{ $plan->typeLabel() }}
                                            </span>
                                            <span class="chip chip-n">{{ $plan->category }}</span>
                                        </div>

                                        <h3 class="text-xl font-semibold tracking-tight mt-4">{{ $plan->name }}</h3>
                                        @if ($plan->tagline)
                                            <p class="text-muted text-sm mt-1">{{ $plan->tagline }}</p>
                                        @endif

                                        <div class="mt-5">
                                            <p class="price-amount" aria-label="{{ number_format($plan->price) }} Bangladeshi Taka">{{ $plan->formattedPrice() }}</p>
                                            @if ($plan->price_note)
                                                <p class="text-xs text-muted mt-1">{{ $plan->price_note }}</p>
                                            @endif
                                        </div>

                                        @if ($plan->delivery_time || $plan->support_period)
                                            <div class="plan-meta mt-5">
                                                @if ($plan->delivery_time)
                                                    <span><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" d="M12 7v5l3 2" /></svg><span><b>Delivery</b>{{ $plan->delivery_time }}</span></span>
                                                @endif
                                                @if ($plan->support_period)
                                                    <span><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" /></svg><span><b>Support</b>{{ $plan->support_period }}</span></span>
                                                @endif
                                            </div>
                                        @endif

                                        <p class="text-sm text-muted mt-5">{{ $plan->description }}</p>

                                        @if (! empty($plan->features))
                                            <h4 class="plan-h">Key features</h4>
                                            <ul class="plan-list">
                                                @foreach ($plan->features as $feature)
                                                    <li><span class="plan-tick" aria-hidden="true">✓</span>{{ $feature }}</li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        @if (! empty($plan->deliverables))
                                            <h4 class="plan-h">You receive</h4>
                                            <ul class="plan-list plan-list-muted">
                                                @foreach ($plan->deliverables as $deliverable)
                                                    <li><span class="plan-tick" aria-hidden="true">→</span>{{ $deliverable }}</li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <div class="mt-auto pt-7 flex flex-wrap gap-2">
                                            <a href="{{ route('contact', ['plan' => $plan->slug]) }}" class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-ghost' }} flex-1 justify-center">
                                                Start with this package
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                                            </a>
                                            @if ($site['whatsappUrl'])
                                                <a href="{{ $site['whatsappUrl'] }}?text={{ rawurlencode('Hi ' . \Illuminate\Support\Str::before($ownerName, ' ') . ', I am interested in the ' . $plan->name . ' package (' . $plan->formattedPrice() . ').') }}" target="_blank" rel="noopener" class="btn btn-ghost justify-center" aria-label="Ask about {{ $plan->name }} on WhatsApp">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z" /></svg>
                                                    <span class="sm:hidden lg:inline">WhatsApp</span>
                                                </a>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <section class="py-12 band">
        <div class="max-w-6xl mx-auto px-5">
            <p class="eyebrow reveal">Portfolio or e-commerce?</p>
            <h2 class="h2 mt-2 mb-7 reveal">Choosing the right package</h2>
            <div class="card overflow-x-auto reveal">
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th scope="col"><span class="sr-only">Compare</span></th>
                            <th scope="col">Portfolio website</th>
                            <th scope="col">E-commerce website</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Best for</th>
                            <td>Freelancers, consultants, agencies and companies presenting their work and services</td>
                            <td>Shops and brands selling products online and taking orders</td>
                        </tr>
                        <tr>
                            <th scope="row">Main goal</th>
                            <td>Build trust and turn visitors into enquiries</td>
                            <td>Turn visitors into paid orders</td>
                        </tr>
                        <tr>
                            <th scope="row">Payments</th>
                            <td>Not needed</td>
                            <td>Local gateway (bKash, SSLCommerz or Nagad) plus Cash on Delivery</td>
                        </tr>
                        <tr>
                            <th scope="row">You manage</th>
                            <td>Pages, projects, services, blog posts, messages</td>
                            <td>Products, stock, orders, customers, coupons, delivery charges</td>
                        </tr>
                        <tr>
                            <th scope="row">Choose Laravel when</th>
                            <td>You want a custom design and admin without plugin upkeep</td>
                            <td>You need custom checkout rules, workflows or integrations</td>
                        </tr>
                        <tr>
                            <th scope="row">Choose WordPress when</th>
                            <td>You want to launch fast and edit everything yourself</td>
                            <td>A standard WooCommerce store covers how you sell</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-6xl mx-auto px-5 grid md:grid-cols-2 gap-6">
            <div class="card tint-bg c3 p-6 reveal">
                <h2 class="font-semibold text-lg">Included in every package</h2>
                <ul class="plan-list mt-3">
                    <li><span class="plan-tick" aria-hidden="true">✓</span>Mobile, tablet and desktop responsive layout</li>
                    <li><span class="plan-tick" aria-hidden="true">✓</span>SSL (https) setup and basic security hardening</li>
                    <li><span class="plan-tick" aria-hidden="true">✓</span>On-page SEO basics and speed optimisation</li>
                    <li><span class="plan-tick" aria-hidden="true">✓</span>Deployment to your hosting and launch checks</li>
                    <li><span class="plan-tick" aria-hidden="true">✓</span>Free bug-fix support after launch for the period shown</li>
                </ul>
            </div>
            <div class="card tint-bg c2 p-6 reveal" style="--d:80ms">
                <h2 class="font-semibold text-lg">Paid separately, at actual cost</h2>
                <ul class="plan-list plan-list-muted mt-3">
                    <li><span class="plan-tick" aria-hidden="true">•</span>Domain name and hosting (I can recommend and set them up)</li>
                    <li><span class="plan-tick" aria-hidden="true">•</span>Premium theme or plugin licences, if your project needs them</li>
                    <li><span class="plan-tick" aria-hidden="true">•</span>SMS gateway credits for order notifications</li>
                    <li><span class="plan-tick" aria-hidden="true">•</span>Transaction fees charged by payment gateways</li>
                    <li><span class="plan-tick" aria-hidden="true">•</span>Extra pages, features or integrations beyond the package scope</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-12 border-t border-line">
        <div class="max-w-3xl mx-auto px-5">
            <p class="eyebrow">FAQ</p>
            <h2 class="h2 mt-2 mb-5">Pricing questions</h2>
            <details class="faq reveal">
                <summary>Why is each price a “starting price”?</summary>
                <p>Each price covers the scope listed in the package. If your project needs more pages, products, integrations or custom features, I send a written quote for the extra work before starting — the price never changes silently.</p>
            </details>
            <details class="faq reveal">
                <summary>Are all prices in Bangladeshi Taka?</summary>
                <p>Yes. Every price on this site is a one-time project fee in BDT (৳). Recurring costs such as hosting and domain renewals are paid directly to the provider.</p>
            </details>
            <details class="faq reveal">
                <summary>Should I choose Laravel or WordPress?</summary>
                <p>WordPress is the faster, more affordable route when a standard website or WooCommerce store fits your needs and you want to edit content yourself. Laravel is the better fit when you need custom workflows, integrations or an application that will keep growing. If you are unsure, tell me what the site must do and I will recommend one honestly.</p>
            </details>
            <details class="faq reveal">
                <summary>Can I start with a portfolio site and add a shop later?</summary>
                <p>Yes. Both stacks can grow — WooCommerce can be added to an existing WordPress site, and a Laravel site can be extended with catalogue, cart and checkout modules. The cost depends on what you need at that point.</p>
            </details>
            <details class="faq reveal">
                <summary>What happens after the free support period?</summary>
                <p>Your site is fully yours, including the source code for Laravel projects. If you want ongoing updates, backups or new features, we can agree on maintenance or hourly work at that time.</p>
            </details>
            <div class="card cta-card p-7 mt-10 text-center reveal">
                <h3 class="font-semibold text-lg">Not sure which package fits?</h3>
                <p class="text-sm mt-1">Share your requirements and I will reply with a clear recommendation and a fixed quote in BDT.</p>
                <a href="{{ route('contact') }}" class="btn mt-4">
                    Get a free quote
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                </a>
            </div>
        </div>
    </section>

@endsection
