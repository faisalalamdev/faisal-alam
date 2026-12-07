<section class="py-12 band-peach">

    <div class="max-w-6xl mx-auto px-5">

        <p class="eyebrow reveal">Services</p>
        <h2 class="h2 mt-2 mb-7 reveal">What I can do for you</h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

            @foreach ($services->take(6) as $service)
                <div class="card hoverable tint-top tint-bg c{{ $loop->index % 4 + 1 }} p-6 reveal" style="--d:{{ ($loop->index % 3) * 60 }}ms">
                    <div class="ic">{{ $service->icon }}</div>
                    <h3 class="text-lg font-semibold mt-4">{{ $service->title }}</h3>
                    <p class="text-muted text-sm mt-2">{{ $service->description }}</p>
                </div>
            @endforeach

        </div>

        <p class="mt-6 reveal">
            <a href="{{ route('services') }}" class="text-brand font-medium hover:underline">See all services →</a>
        </p>

    </div>

</section>
