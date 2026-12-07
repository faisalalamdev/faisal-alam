@extends('frontend.dashboard')
@php($ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'])
@section('frontend_title', 'Projects | ' . $ownerName)
@section('frontend_description', 'Portfolio of ' . ($site['statSites'] ?: $projects->count()) . ' ' . $categories->keys()->join(', ', ' and ') . ' websites delivered by ' . $ownerName . ' for business, education, travel and finance clients.')
@section('frontend_contents')

    <section class="hero-bg pt-14 pb-8 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pb-6">
            <p class="eyebrow reveal">Portfolio</p>
            <h1 class="h1 mt-2 max-w-3xl reveal"><span class="hl">{{ $site['statSites'] ?: $projects->count() }} websites</span> delivered</h1>
            <p class="lead mt-3 reveal">Hover any preview to scroll the full page. Click a project for details.</p>
        </div>
    </section>

    <section class="py-10">

        <div class="max-w-6xl mx-auto px-5">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

                <div data-projects-filters class="flex flex-wrap gap-2">
                    <button type="button" data-filter="All" class="btn btn-ghost !py-2 !px-5 text-sm filter !bg-brand !text-bg !border-brand">All <span class="font-mono text-xs opacity-60">{{ $projects->count() }}</span></button>
                    @foreach ($categories as $category => $count)
                        <button type="button" data-filter="{{ $category }}" class="btn btn-ghost !py-2 !px-5 text-sm filter">{{ $category }} <span class="font-mono text-xs opacity-60">{{ $count }}</span></button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-72">
                    <input data-projects-search type="search" class="field !pl-10" placeholder="Search projects…" aria-label="Search projects">
                    <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </div>

            </div>

            <p class="text-sm text-muted mb-5">Showing <span data-projects-shown class="text-brand font-semibold">{{ $projects->count() }}</span> projects</p>

            <div data-projects-grid class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($projects as $project)
                    <article data-shot-host data-category="{{ $project->category }}" data-search="{{ \Illuminate\Support\Str::lower(implode(' ', array_filter([$project->title, $project->industry, $project->summary, implode(' ', $project->stack ?? [])]))) }}" class="card spot group block reveal relative hover:-translate-y-1" style="--d:{{ ($loop->index % 3) * 90 }}ms">
                        <div class="p-3 pb-0">
                            <div class="shot">
                                <div class="shot-bar"><i></i><i></i><i></i><span>{{ $project->host() }}</span></div>
                                <div class="shot-view">
                                @if ($project->image)
                                    <img {!! \App\Services\MediaUploader::responsiveAttributes($project->image, '(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw') !!} alt="{{ $project->title }} website preview" width="900" height="2700" loading="lazy" decoding="async">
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
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <span class="chip cat-{{ \Illuminate\Support\Str::slug($project->category) }}">{{ $project->category }}</span>
                                @if ($project->industry)
                                    <span class="text-xs font-mono text-muted">{{ $project->industry }}</span>
                                @endif
                            </div>
                            <h2 class="text-lg font-semibold tracking-tight flex items-center justify-between gap-3">
                                <a href="{{ route('projects.show', $project->slug) }}" class="card-link">{{ $project->title }}</a>
                                <span class="grid place-items-center w-9 h-9 rounded-full border border-line group-hover:bg-brand group-hover:text-bg group-hover:border-brand transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                                    </svg>
                                </span>
                            </h2>
                            <p class="text-muted text-sm mt-2">{{ $project->summary }}</p>
                            <a href="{{ $project->url }}" target="_blank" rel="noopener" class="card-live">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z" /></svg>
                                <span>Live site: {{ $project->host() }}</span>
                            </a>
                        </div>
                    </article>
                @endforeach

            </div>

            <p data-projects-empty class="{{ $projects->isEmpty() ? '' : 'hidden' }} text-center text-muted py-16">No projects match your search.</p>

            <p class="text-center text-muted text-sm mt-10">More project demonstrations and walkthroughs available on request, subject to client confidentiality.</p>

        </div>

    </section>

@endsection
