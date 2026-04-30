@php
    $themeMap = [
        'secondary' => 'bg-secondary text-white',
        'accent'    => 'bg-accent text-secondary',
        'primary'   => 'bg-primary text-secondary',
        'light'     => 'bg-white text-secondary',
    ];
    $themeClass = $themeMap[$section['theme'] ?? ''] ?? $themeMap['light'];
    $hasImage   = !empty($section['image']);
@endphp

<section
    id="{{ $section['id'] ?? '' }}"
    class="relative overflow-hidden px-4 pb-18 pt-32 sm:px-6 sm:pt-36 lg:px-8 {{ $themeClass }}"
    @if($hasImage)
    style="background-image: url('{{ asset($section['image']) }}'); background-position: center; background-size: cover;"
    @endif
>
    @if($hasImage)
        <div class="absolute inset-0 bg-secondary/65"></div>
    @endif
    <div class="relative mx-auto max-w-5xl rounded-[2rem] border border-white/10 bg-black/10 px-6 py-12 text-center shadow-[0_24px_60px_rgba(0,0,0,0.16)] backdrop-blur-sm sm:px-10 sm:py-16">
        @if(!empty($section['eyebrow']))
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.28em] text-primary">{{ $section['eyebrow'] }}</p>
        @endif
        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">{{ $section['title'] ?? '' }}</h1>
        @if(!empty($section['description']))
            <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-current/80 sm:text-xl">{{ $section['description'] }}</p>
        @endif
        @if(!empty($section['buttonLabel']) && !empty($section['buttonHref']))
            <a href="{{ $section['buttonHref'] }}" class="mt-8 inline-flex rounded-xl bg-white px-6 py-3 text-base font-semibold text-secondary transition-colors duration-300 hover:bg-accent">
                {{ $section['buttonLabel'] }}
            </a>
        @endif
    </div>
</section>
