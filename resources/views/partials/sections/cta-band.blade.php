<section id="{{ $section['id'] ?? '' }}" class="bg-white px-4 pb-20 pt-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-5xl rounded-[2rem] bg-secondary px-6 py-10 text-center text-white shadow-[0_20px_50px_rgba(29,95,90,0.2)] sm:px-10 sm:py-14">
        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
        @if(!empty($section['description']))
            <p class="mx-auto mt-4 max-w-2xl text-base leading-8 text-white/80">{{ $section['description'] }}</p>
        @endif
        @if(!empty($section['buttonLabel']) && !empty($section['buttonHref']))
            <a href="{{ $section['buttonHref'] }}" class="mt-8 inline-flex rounded-xl bg-primary px-6 py-3 text-base font-semibold text-secondary transition-colors duration-300 hover:bg-white">
                {{ $section['buttonLabel'] }}
            </a>
        @endif
    </div>
</section>
