<section class="py-12">

    <div class="max-w-6xl mx-auto px-5">

        <div class="flex flex-wrap items-end justify-between gap-4 mb-7">

            <div>
                <p class="eyebrow reveal">Selected work</p>
                <h2 class="h2 mt-2 reveal">Featured projects</h2>
            </div>

            <a href="{{ route('projects') }}" class="btn btn-ghost reveal">
                All {{ $site['statSites'] ?: $projectCount }} projects
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

        </div>

        <div class="grid md:grid-cols-2 gap-6">

            @forelse ($featuredProjects as $project)
                <article data-shot-host class="card spot group block reveal relative hover:-translate-y-1" style="--d:{{ ($loop->index % 4) * 90 }}ms">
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
                        <h3 class="text-lg font-semibold tracking-tight flex items-center justify-between gap-3">
                            <a href="{{ route('projects.show', $project->slug) }}" class="card-link">{{ $project->title }}</a>
                            <span class="grid place-items-center w-9 h-9 rounded-full border border-line group-hover:bg-brand group-hover:text-bg group-hover:border-brand transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                                </svg>
                            </span>
                        </h3>
                        <p class="text-muted text-sm mt-2">{{ $project->summary }}</p>
                        <a href="{{ $project->url }}" target="_blank" rel="noopener" class="card-live">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z" /></svg>
                            <span>Live site: {{ $project->host() }}</span>
                        </a>
                    </div>
                </article>
            @empty
                <p class="text-muted md:col-span-2">New projects are coming soon.</p>
            @endforelse

        </div>

    </div>

</section>
