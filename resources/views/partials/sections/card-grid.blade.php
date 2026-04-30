<section id="{{ $section['id'] ?? '' }}" class="bg-accent/60 px-4 py-18 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">
        <div class="mb-10 text-center">
            @if(!empty($section['eyebrow']))
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.28em] text-primary">{{ $section['eyebrow'] }}</p>
            @endif
            <h2 class="text-3xl font-bold tracking-tight text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
            @if(!empty($section['description']))
                <p class="mx-auto mt-4 max-w-3xl text-base text-black/65">{{ $section['description'] }}</p>
            @endif
        </div>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($section['items'] ?? [] as $item)
                <article class="rounded-[1.75rem] border border-primary/15 bg-white p-6 shadow-[0_18px_40px_rgba(29,95,90,0.08)]">
                    @if(!empty($item['eyebrow']))
                        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.24em] text-primary">{{ $item['eyebrow'] }}</p>
                    @endif
                    <h3 class="text-2xl font-semibold tracking-tight text-secondary">{{ $item['title'] }}</h3>
                    <p class="mt-4 text-base leading-7 text-black/65">{{ $item['description'] }}</p>
                    @if(!empty($item['href']) && !empty($item['linkLabel']))
                        <a href="{{ $item['href'] }}" class="mt-6 inline-flex items-center gap-2 font-semibold text-secondary transition-colors duration-300 hover:text-primary">
                            {{ $item['linkLabel'] }}
                            <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
