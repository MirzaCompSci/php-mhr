<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $page['title'] ?? 'Halton Muslim Roots' }} – HMR</title>
    <meta name="description" content="{{ $page['description'] ?? '' }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#222222]">
    @include('partials.navigation', ['navigation' => $siteContent['navigation'], 'page' => $page])

    <main class="bg-white {{ !in_array($page['sections'][0]['type'] ?? '', ['homeHero','heroBanner']) ? 'pt-16' : '' }}">
        @if(!empty($page['sections']))
            @foreach($page['sections'] as $section)
                @include('partials.section', ['section' => $section])
            @endforeach
        @else
            <section class="px-4 pb-20 pt-32 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-4xl text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-secondary sm:text-5xl">{{ $page['title'] }}</h1>
                    @if(!empty($page['description']))
                        <p class="mt-5 text-lg leading-8 text-black/65">{{ $page['description'] }}</p>
                    @endif
                </div>
            </section>
        @endif
    </main>

    @include('partials.footer', ['footer' => $siteContent['footer']])

    <script>
        // Scroll-to-hash on page load
        (function() {
            if (window.location.hash) {
                setTimeout(function() {
                    var el = document.querySelector(window.location.hash);
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            }
        })();
    </script>
</body>
</html>
