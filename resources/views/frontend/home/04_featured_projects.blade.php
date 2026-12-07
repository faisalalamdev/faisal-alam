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
                <a href="{{ route('projects.show', $project->slug) }}" data-shot-host class="card spot group block reveal hover:-translate-y-1" style="--d:{{ ($loop->index % 4) * 90 }}ms">
                    <div class="p-3 pb-0">
                        <div class="shot">
                            <div class="shot-bar"><i></i><i></i><i></i><span>{{ $project->host() }}</span></div>
                            <div class="shot-view">
                                <img src="{{ $project->image ? asset($project->image) : asset('assets/frontend/images/profile.png') }}" alt="{{ $project->title }} website preview" loading="lazy">
                                <span class="shot-hint">hover to scroll ↓</span>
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
                            {{ $project->title }}
                            <span class="grid place-items-center w-9 h-9 rounded-full border border-line group-hover:bg-brand group-hover:text-bg group-hover:border-brand transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                                </svg>
                            </span>
                        </h3>
                        <p class="text-muted text-sm mt-2">{{ $project->summary }}</p>
                    </div>
                </a>
            @empty
                <p class="text-muted md:col-span-2">New projects are coming soon.</p>
            @endforelse

        </div>

    </div>

</section>
