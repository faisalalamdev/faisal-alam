@extends('frontend.dashboard')
@php
    $ownerName = \Illuminate\Support\Str::before($site['siteTitle'], ' —') ?: $site['siteTitle'];
    $postImage = $post->image ? asset($post->image) : asset('assets/frontend/images/profile.jpg');
@endphp
@section('frontend_title', $post->seoTitle() . ' | ' . $ownerName)
@section('frontend_description', $post->seoDescription())
@if ($post->meta_keywords)
    @section('frontend_keywords', $post->meta_keywords)
@endif
@section('frontend_image', $postImage)
@section('frontend_og_type', 'article')

@push('frontend_schema')
    @if ($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    @endif
    <meta property="article:modified_time" content="{{ $post->updated_at?->toAtomString() }}">
    <meta property="article:section" content="{{ $post->kind }}">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'BlogPosting',
                'headline' => $post->title,
                'description' => $post->seoDescription(),
                'keywords' => $post->meta_keywords ?: null,
                'image' => $postImage,
                'url' => route('blog.show', $post->slug),
                'mainEntityOfPage' => route('blog.show', $post->slug),
                'datePublished' => $post->published_at?->toAtomString(),
                'dateModified' => $post->updated_at?->toAtomString(),
                'articleSection' => $post->kind,
                'wordCount' => str_word_count($post->plainText()),
                'author' => ['@type' => 'Person', '@id' => url('/') . '#person', 'name' => $ownerName, 'url' => route('about')],
                'publisher' => ['@id' => url('/') . '#person'],
            ]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('frontend_contents')

    <section class="pt-10 pb-10">

        <div class="max-w-3xl mx-auto px-5">

            <nav aria-label="Breadcrumb">
                <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm text-muted hover:text-brand transition mb-8">← All articles</a>
            </nav>

            <div class="flex items-center gap-3 mb-5 reveal">
                <span class="chip">{{ $post->kind }}</span>
                <span class="text-xs font-mono text-muted">
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->date_label ?: $post->published_at->format('M Y') }}</time>
                    @else
                        {{ $post->date_label }}
                    @endif
                    @if ($post->read_time)
                        · {{ $post->read_time }} read
                    @endif
                </span>
            </div>

            <h1 class="h1">{{ $post->title }}</h1>

            <img class="reveal w-full rounded-3xl border border-line mt-10 aspect-[16/8] object-cover" {!! \App\Services\MediaUploader::responsiveAttributes($post->image ?: 'assets/frontend/images/profile.jpg', '(min-width: 1024px) 1024px, 100vw') !!} alt="{{ $post->title }}" width="1200" height="600" fetchpriority="high" decoding="async">

            <article class="prose reveal mt-10 max-w-2xl mx-auto">
                @foreach ($post->body ?? [] as $block)
                    @if ($block['t'] === 'h')
                        <h2>{{ $block['c'] }}</h2>
                    @elseif ($block['t'] === 'ul')
                        <ul>
                            @foreach ((array) $block['c'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @elseif ($block['t'] === 'code')
                        <pre><code>{{ $block['c'] }}</code></pre>
                    @else
                        <p>{{ $block['c'] }}</p>
                    @endif
                @endforeach
            </article>

            <div class="max-w-2xl mx-auto mt-16 card p-6 reveal flex flex-wrap items-center justify-between gap-4">
                <p class="font-semibold">Need help with a project like this?</p>
                <a href="{{ route('contact') }}" class="btn btn-primary"><span>Let's talk</span></a>
            </div>

            @if ($otherPosts->isNotEmpty())
            <nav class="grid sm:grid-cols-2 gap-4 mt-16" aria-label="More articles">
                @foreach ($otherPosts as $otherPost)
                    <a href="{{ route('blog.show', $otherPost->slug) }}" class="card spot p-6 reveal">
                        <p class="font-mono text-xs text-muted">{{ strtoupper($otherPost->kind) }}</p>
                        <p class="text-base font-semibold mt-2">{{ $otherPost->title }}</p>
                    </a>
                @endforeach
            </nav>
            @endif

        </div>

    </section>

@endsection
