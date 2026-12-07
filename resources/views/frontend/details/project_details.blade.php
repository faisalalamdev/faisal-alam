@extends('frontend.dashboard')
@php
    $ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'];
    $projectImage = $project->image ? asset($project->image) : asset('assets/frontend/images/profile.jpg');
@endphp
@section('frontend_title', $project->title . ' | ' . $ownerName)
@section('frontend_description', \Illuminate\Support\Str::limit($project->summary, 160))
@section('frontend_image', $projectImage)

@push('frontend_schema')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'CreativeWork',
                'name' => $project->title,
                'description' => $project->summary,
                'url' => route('projects.show', $project->slug),
                'image' => $projectImage,
                'genre' => $project->category,
                'about' => $project->industry,
                'keywords' => implode(', ', $project->stack ?? []),
                'creator' => ['@id' => url('/') . '#person'],
                'sameAs' => $project->url,
            ]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects', 'item' => route('projects')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $project->title, 'item' => route('projects.show', $project->slug)],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('frontend_contents')

    <section class="pt-10 pb-10">

        <div class="max-w-5xl mx-auto px-5">

            <nav aria-label="Breadcrumb">
                <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-sm text-muted hover:text-brand transition mb-8">← All projects</a>
            </nav>

            <div class="flex flex-wrap gap-2 mb-5 reveal">
                <span class="chip cat-{{ \Illuminate\Support\Str::slug($project->category) }}">{{ $project->category }}</span>
                @if ($project->industry)
                    <span class="chip chip-n">{{ $project->industry }}</span>
                @endif
            </div>

            <h1 class="h1">{{ $project->title }}</h1>
            <p class="reveal text-muted text-base max-w-2xl mt-4">{{ $project->summary }}</p>

            <div class="flex flex-wrap gap-3 mt-8 reveal">
                <a class="btn btn-primary" target="_blank" rel="noopener" href="{{ $project->url }}">
                    <span>Visit live site</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                    </svg>
                </a>
                <a class="btn btn-ghost" href="{{ route('contact') }}">Start a similar project</a>
            </div>

            <div class="mt-10 reveal">
                <div class="shot shadow-soft" data-shot-host>
                    <div class="shot-bar"><i></i><i></i><i></i><span>{{ $project->host() }}</span></div>
                    <div class="shot-view tall">
                        @if ($project->image)
                            <img {!! \App\Services\MediaUploader::responsiveAttributes($project->image, '(min-width: 1024px) 760px, 100vw') !!} alt="{{ $project->title }} full page preview" width="900" height="2700" loading="lazy" decoding="async">
                            <span class="shot-hint">hover to scroll ↓</span>
                        @else
                            <div class="shot-ph" role="img" aria-label="{{ $project->title }} preview coming soon">
                                <span class="shot-ph-mark">{{ $project->initials() }}</span>
                                <span class="shot-ph-title">{{ $project->title }}</span>
                                <span class="shot-ph-note">Screenshot coming soon</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-[1.6fr_1fr] gap-10 mt-16">

                <div class="reveal">
                    <p class="eyebrow mb-3">// Overview</p>
                    <div class="text-base text-muted space-y-4">
                        @foreach (preg_split('/\R{2,}/', trim($project->description ?: $project->summary)) as $paragraph)
                            <p>{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>

                    @if (! empty($project->features))
                        <p class="eyebrow mt-10 mb-4">// What's inside</p>
                        <ul class="grid sm:grid-cols-2 gap-3">
                            @foreach ($project->features as $feature)
                                <li class="card !rounded-2xl px-4 py-3 text-sm flex gap-3 items-start"><span class="text-brand mt-0.5">✦</span>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <aside class="card p-6 h-fit reveal" data-reveal="right">
                    <dl class="space-y-5 text-sm">
                        @if ($project->role)
                            <div>
                                <dt class="font-mono text-xs text-muted">ROLE</dt>
                                <dd class="mt-1">{{ $project->role }}</dd>
                            </div>
                        @endif
                        @if ($project->industry)
                            <div>
                                <dt class="font-mono text-xs text-muted">INDUSTRY</dt>
                                <dd class="mt-1">{{ $project->industry }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="font-mono text-xs text-muted">LIVE SITE</dt>
                            <dd class="mt-1"><a class="text-brand hover:underline break-all" target="_blank" rel="noopener" href="{{ $project->url }}">{{ $project->host() }}</a></dd>
                        </div>
                        @if (! empty($project->stack))
                            <div>
                                <dt class="font-mono text-xs text-muted mb-2">STACK</dt>
                                <dd class="flex flex-wrap gap-2 chips">
                                    @foreach ($project->stack as $tech)
                                        <span class="chip">{{ $tech }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                    </dl>
                </aside>

            </div>

            @if ($previousProject->id !== $project->id)
            <nav class="grid sm:grid-cols-2 gap-4 mt-14" aria-label="More projects">
                <a href="{{ route('projects.show', $previousProject->slug) }}" class="card spot p-6 reveal">
                    <p class="font-mono text-xs text-muted">← PREVIOUS</p>
                    <p class="text-lg font-semibold mt-2">{{ $previousProject->title }}</p>
                </a>
                <a href="{{ route('projects.show', $nextProject->slug) }}" class="card spot p-6 text-right reveal">
                    <p class="font-mono text-xs text-muted">NEXT →</p>
                    <p class="text-lg font-semibold mt-2">{{ $nextProject->title }}</p>
                </a>
            </nav>
            @endif

        </div>

    </section>

@endsection
