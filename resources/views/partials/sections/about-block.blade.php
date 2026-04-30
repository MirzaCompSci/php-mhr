<section class="bg-white px-4 pb-16 pt-6 sm:px-6 sm:pb-20 sm:pt-10 lg:px-8 lg:pt-0.5" id="{{ $section['id'] ?? 'about' }}">
    <div class="mx-auto max-w-4xl">
        <div class="mb-10 text-center sm:mb-12">
            <h2 class="mb-2 text-3xl font-bold text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
            <p class="text-sm text-black sm:text-base">{{ $section['subtitle'] ?? '' }}</p>
        </div>
        <div class="text-center lg:text-left">
            @foreach($section['paragraphs'] ?? [] as $index => $paragraph)
                <p class="leading-relaxed text-black {{ $index < count($section['paragraphs']) - 1 ? 'mb-4' : '' }}">{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
</section>
