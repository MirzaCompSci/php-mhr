<section id="{{ $section['id'] ?? '' }}" class="bg-white px-4 py-18 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
        <div class="mb-10 text-center">
            @if(!empty($section['eyebrow']))
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.28em] text-primary">{{ $section['eyebrow'] }}</p>
            @endif
            <h2 class="text-3xl font-bold tracking-tight text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
            @if(!empty($section['description']))
                <p class="mx-auto mt-4 max-w-3xl text-base text-black/65">{{ $section['description'] }}</p>
            @endif
        </div>
        <div class="space-y-4">
            @foreach($section['questions'] ?? [] as $question)
                <article class="rounded-[1.5rem] border border-primary/15 bg-accent/35 p-6 shadow-[0_10px_30px_rgba(29,95,90,0.06)]">
                    <h3 class="text-xl font-semibold tracking-tight text-secondary">{{ $question['question'] }}</h3>
                    <p class="mt-3 text-base leading-7 text-black/65">{{ $question['answer'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
