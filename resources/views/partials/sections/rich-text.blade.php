@php $splitLayout = ($section['alignment'] ?? '') === 'split'; @endphp

<section id="{{ $section['id'] ?? '' }}" class="bg-white px-4 py-18 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl gap-10 {{ $splitLayout ? 'grid lg:grid-cols-[0.9fr_1.1fr]' : '' }}">
        <div>
            @if(!empty($section['eyebrow']))
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.28em] text-primary">{{ $section['eyebrow'] }}</p>
            @endif
            <h2 class="text-3xl font-bold tracking-tight text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
            @if(!empty($section['subtitle']))
                <p class="mt-4 text-base text-black/60">{{ $section['subtitle'] }}</p>
            @endif
        </div>
        <div class="space-y-5 text-base leading-8 text-black/70">
            @foreach($section['paragraphs'] ?? [] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
</section>
