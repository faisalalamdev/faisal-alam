@extends('frontend.dashboard')
@php($ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'])
@section('frontend_title', 'Experience & Education | ' . $ownerName)
@section('frontend_description', 'Work experience, education and professional training of ' . $ownerName . ', ' . $site['tagline'] . ' with ' . $site['statYears'] . ' years of experience.')
@section('frontend_contents')

    <section class="hero-bg pt-14 pb-8 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pb-6">
            <p class="eyebrow reveal">Experience</p>
            <h1 class="h1 mt-2 max-w-3xl reveal">Where I've <span class="hl">worked</span></h1>
            <p class="lead mt-3 reveal">{{ $site['statYears'] }} years of professional full stack development.</p>
        </div>
    </section>

    <section class="py-12">

        <div class="max-w-4xl mx-auto px-5">

            <div class="timeline space-y-10">

                @forelse ($jobs as $job)
                    <article class="timeline-item reveal">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h2 class="text-lg font-semibold">{{ $job->title }} <span class="text-brand">· {{ $job->org }}</span></h2>
                            @if ($job->period())
                                <span class="text-sm text-muted">{{ $job->period() }}</span>
                            @endif
                        </div>
                        @if (! empty($job->points))
                            <ul class="mt-3 space-y-1.5 text-muted text-[.95rem]">
                                @foreach ($job->points as $point)
                                    <li class="flex gap-2.5"><span class="text-brand2">›</span>{{ $point }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @empty
                    <p class="text-muted">Work history will be added soon.</p>
                @endforelse

            </div>

        </div>

    </section>

    <section class="py-12 band">

        <div class="max-w-6xl mx-auto px-5 grid md:grid-cols-2 gap-10">

            <div>
                <p class="eyebrow">Education</p>
                <h2 class="h2 mt-2 mb-6">Academic background</h2>
                <div class="timeline space-y-6">
                    @forelse ($education as $entry)
                        <div class="timeline-item reveal">
                            <h3 class="font-semibold">{{ $entry->title }}</h3>
                            <p class="text-muted text-sm">{{ collect([$entry->org, $entry->period()])->filter()->implode(' · ') }}</p>
                        </div>
                    @empty
                        <p class="text-muted text-sm">Nothing listed yet.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <p class="eyebrow">Training</p>
                <h2 class="h2 mt-2 mb-6">Professional training</h2>
                <div class="timeline space-y-6">
                    @forelse ($training as $entry)
                        <div class="timeline-item reveal">
                            <h3 class="font-semibold">{{ $entry->title }}</h3>
                            <p class="text-muted text-sm">{{ collect([$entry->org, $entry->period()])->filter()->implode(' · ') }}</p>
                        </div>
                    @empty
                        <p class="text-muted text-sm">Nothing listed yet.</p>
                    @endforelse
                </div>

                <div class="card p-6 mt-10 reveal">
                    <h3 class="font-semibold">Want the full details?</h3>
                    <p class="text-muted text-sm mt-1">Download my up-to-date resume.</p>
                    <a href="{{ $site['resumeUrl'] }}" download="{{ $site['resumeName'] }}" class="btn btn-primary mt-4">Download CV (PDF)</a>
                </div>
            </div>

        </div>

    </section>

@endsection
