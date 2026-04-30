<section class="bg-accent px-4 py-16 sm:px-6 sm:py-20 lg:px-8" id="{{ $section['id'] ?? 'contact' }}">
    <div class="mx-auto max-w-6xl">
        <div class="mb-10 text-center sm:mb-12">
            <h2 class="mb-2 text-3xl font-bold text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
            <p class="text-sm text-black sm:text-base">{{ $section['subtitle'] ?? '' }}</p>
        </div>
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-12">
            <div class="flex flex-col gap-8 text-center lg:text-left">
                @foreach($section['details'] ?? [] as $detail)
                    <div class="flex flex-col items-center gap-4 sm:flex-row sm:items-start sm:gap-5">
                        <span class="min-w-fit text-3xl">{{ $detail['icon'] }}</span>
                        <div class="min-w-0">
                            <h3 class="mb-1 text-secondary">{{ $detail['label'] }}</h3>
                            @if(!empty($detail['lines']))
                                <p class="text-sm leading-relaxed text-black">
                                    @foreach($detail['lines'] as $lIndex => $line)
                                        {{ $line }}@if($lIndex < count($detail['lines']) - 1)<br />@endif
                                    @endforeach
                                </p>
                            @elseif(!empty($detail['value']))
                                <p class="text-sm text-black">{{ $detail['value'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @php $form = $section['form'] ?? []; @endphp
            <form class="flex flex-col gap-4 rounded-2xl bg-white p-5 shadow-lg sm:p-6" action="#" method="POST">
                @csrf
                <input type="text" name="name" placeholder="{{ $form['namePlaceholder'] ?? 'Your Name' }}" required class="rounded-lg border border-gray-300 px-4 py-3 text-sm transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
                <input type="email" name="email" placeholder="{{ $form['emailPlaceholder'] ?? 'Your Email' }}" required class="rounded-lg border border-gray-300 px-4 py-3 text-sm transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
                <textarea name="message" placeholder="{{ $form['messagePlaceholder'] ?? 'Your Message' }}" rows="5" required class="rounded-lg border border-gray-300 px-4 py-3 text-sm transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-primary px-6 py-3 font-semibold text-secondary transition-all duration-300 hover:bg-yellow-300 sm:w-fit sm:px-8">
                    {{ $form['submitLabel'] ?? 'Send Message' }}
                </button>
            </form>
        </div>
    </div>
</section>
