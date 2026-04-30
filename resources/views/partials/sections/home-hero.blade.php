@php
    $heroImages = collect($section['backgroundImages'] ?? [])
        ->map(function ($key) {
            // New uploads have a file extension already (e.g. /hero-assets/hero-abc.jpg).
            // Legacy keys (e.g. "hero-bg") have no extension, so we append .jpeg.
            return str_contains($key, '.') ? asset($key) : asset($key . '.jpeg');
        })
        ->filter()
        ->values()
        ->all();

    if (empty($heroImages)) {
        $heroImages = [asset('hero-bg.jpeg'), asset('hero-bg-2.jpeg'), asset('hero-bg-3.jpeg')];
    }

    $impactPanels = $section['impactPanels'] ?? [];
    $supportItems = $section['supportItems'] ?? [];

    $iconsSvg = [
        'donation' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true" class="h-12 w-12 text-primary"><path d="M14 34h9l9 8c1.8 1.6 4.6 1.6 6.4 0l9.6-8H62" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 31h12v17H2" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M23 25h10.5a5.5 5.5 0 1 1 0 11H28" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M44 18c0-4.4-3.6-8-8-8s-8 3.6-8 8c0 6.2 8 12 8 12s8-5.8 8-12Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'volunteer' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true" class="h-12 w-12 text-primary"><path d="M20 13c2.7 5.9 7.2 10.4 13.1 13.1C27.2 28.8 22.7 33.3 20 39.2 17.3 33.3 12.8 28.8 6.9 26.1 12.8 23.4 17.3 18.9 20 13Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M34 25c1.4-7 7-12 14-12 8 0 14 6.1 14 14.1 0 14.8-14 24.9-14 24.9S34 41.9 34 27.1c0-.7 0-1.4.1-2.1Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="m42.5 28.5 4.5 4.5 8-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'sponsorship' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true" class="h-12 w-12 text-primary"><path d="M2 31h12v17H2" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 34h9l9 8c1.8 1.6 4.6 1.6 6.4 0l9.6-8H62" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="42" cy="16" r="8" stroke="currentColor" stroke-width="2.5"/><path d="M42 12v8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M38 16h8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
    ];
@endphp

<section class="relative overflow-hidden bg-white" id="{{ $section['id'] ?? 'home' }}">
    {{-- Hero image slideshow --}}
    <div
        class="relative flex min-h-[80svh] items-center justify-center overflow-hidden sm:min-h-[88svh]"
        x-data="{
            active: 0,
            images: {{ json_encode($heroImages) }},
            init() {
                if (this.images.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                setInterval(() => { this.active = (this.active + 1) % this.images.length; }, 4000);
            }
        }"
    >
        <div class="absolute inset-0 bg-secondary"></div>
        @foreach($heroImages as $index => $image)
            <div
                class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000"
                :class="active === {{ $index }} ? 'opacity-100' : 'opacity-0'"
                style="background-image: url('{{ $image }}');"
            ></div>
        @endforeach
        <div class="absolute inset-0 bg-black/50"></div>

        @if(!empty($section['headline']) || !empty($section['subheadline']))
            <div class="relative z-10 mx-auto max-w-5xl px-4 pb-24 pt-28 text-center text-white sm:px-6 sm:pb-32 sm:pt-32 lg:px-8 lg:pb-36 lg:pt-24">
                @if(!empty($section['headline']))
                    <h1 class="mb-5 text-3xl font-bold leading-tight text-balance sm:mb-6 sm:text-5xl lg:text-6xl xl:text-7xl">{{ $section['headline'] }}</h1>
                @endif
                @if(!empty($section['subheadline']))
                    <p class="mx-auto max-w-3xl text-sm leading-relaxed text-pretty sm:text-lg lg:text-xl">{{ $section['subheadline'] }}</p>
                @endif
            </div>
        @endif
    </div>

    {{-- Impact panels --}}
    @if(!empty($impactPanels))
        <div class="relative z-20 -mt-14 px-4 sm:-mt-20 sm:px-6 lg:-mt-28 lg:px-8">
            <div class="mx-auto grid max-w-6xl gap-px overflow-hidden rounded-4xl border border-white/15 bg-white/10 shadow-[0_22px_60px_rgba(0,0,0,0.18)] backdrop-blur-sm md:grid-cols-3">
                @foreach($impactPanels as $panel)
                    <div class="{{ $panel['accent'] }} p-6 sm:p-8 lg:p-10">
                        <h2 class="text-xl font-semibold tracking-tight sm:text-3xl lg:text-4xl">{{ $panel['title'] }}</h2>
                        @if(!empty($panel['value']))
                            <p class="mt-5 text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                               x-data="{ display: 0, started: false }"
                               x-intersect.once="
                                   if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                       started = true;
                                       let start = performance.now(), duration = 1800, target = {{ $panel['value'] }};
                                       const frame = (now) => {
                                           let p = Math.min((now - start) / duration, 1);
                                           let e = 1 - Math.pow(1 - p, 3);
                                           display = Math.floor(target * e);
                                           if (p < 1) requestAnimationFrame(frame);
                                           else display = target;
                                       };
                                       requestAnimationFrame(frame);
                                   } else { display = {{ $panel['value'] }}; }
                               "
                               x-text="display.toLocaleString('en-US')"
                            >0</p>
                            <p class="mt-6 max-w-xs text-base leading-relaxed text-white/80 sm:text-xl lg:text-[2rem] lg:leading-[1.3]">{{ $panel['description'] }}</p>
                        @else
                            <p class="mt-5 max-w-sm text-base leading-7 text-current/75 sm:text-lg sm:leading-8">{{ $panel['description'] }}</p>
                            @if(!empty($panel['href']) && !empty($panel['cta']))
                                <a href="{{ $panel['href'] }}" class="mt-7 inline-flex w-full items-center justify-center rounded-xl border border-secondary/10 bg-white px-6 py-3 text-base font-semibold text-secondary shadow-[0_8px_20px_rgba(0,0,0,0.12)] transition-transform duration-300 hover:-translate-y-0.5 hover:bg-secondary hover:text-white sm:mt-8 sm:w-auto sm:px-7 sm:py-4 sm:text-lg">
                                    {{ $panel['cta'] }}
                                </a>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Support items --}}
    @if(!empty($supportItems))
        <div class="bg-white px-4 pb-16 pt-16 sm:px-6 sm:pt-24 lg:px-8 lg:pb-24 lg:pt-28">
            <div class="mx-auto grid max-w-6xl gap-10 md:grid-cols-3 md:gap-8 lg:gap-14">
                @foreach($supportItems as $item)
                    <article class="flex flex-col items-center gap-5 rounded-[1.75rem] border border-primary/15 bg-accent/60 p-6 text-center shadow-[0_14px_35px_rgba(29,95,90,0.08)] transition-transform duration-300 hover:-translate-y-1 md:flex-row md:items-start md:text-left">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white shadow-sm">
                            {!! $iconsSvg[$item['icon']] ?? $iconsSvg['donation'] !!}
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold tracking-tight text-secondary sm:text-2xl">{{ $item['title'] }}</h3>
                            <p class="mt-4 max-w-sm text-base leading-8 text-black/60">{{ $item['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @endif
</section>
