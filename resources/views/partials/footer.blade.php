@php
    $quickLinks       = $footer['quickLinks'] ?? [];
    $sections         = $footer['sections'] ?? [];
    $programsParent   = '/programs';
    $programsChildren = ['/media', '/get-involved'];

    $programsLink        = collect($quickLinks)->firstWhere('href', $programsParent);
    $programsChildLinks  = collect($quickLinks)->filter(fn($l) => in_array($l['href'], $programsChildren))->values()->all();
    $topLevelQuickLinks  = collect($quickLinks)->filter(fn($l) => $l['href'] !== $programsParent && !in_array($l['href'], $programsChildren))->values()->all();

    $gridCols = count($sections) > 1
        ? 'sm:grid-cols-2 lg:grid-cols-3'
        : 'sm:grid-cols-2';
@endphp

<footer class="bg-[#0b3f3a] px-4 py-12 text-white sm:px-6 lg:px-8" id="donate">
    <div class="mx-auto max-w-6xl">
        <div class="mb-8 grid gap-10 text-center sm:text-left {{ $gridCols }}">
            <div class="sm:col-span-2 lg:col-span-1">
                <h3 class="mb-4 text-primary">{{ $footer['quickLinksTitle'] ?? '' }}</h3>
                <ul class="list-none space-y-3">
                    @foreach($topLevelQuickLinks as $link)
                        <li><a href="{{ $link['href'] }}" class="text-white transition-colors duration-300 hover:text-primary">{{ $link['label'] }}</a></li>
                    @endforeach
                    @if($programsLink)
                        <li>
                            <a href="{{ $programsLink['href'] }}" class="text-white transition-colors duration-300 hover:text-primary">{{ $programsLink['label'] }}</a>
                            <ul class="mt-3 list-none space-y-2 pl-4 text-sm text-white/80">
                                @foreach($programsChildLinks as $child)
                                    <li><a href="{{ $child['href'] }}" class="transition-colors duration-300 hover:text-primary">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
            @foreach($sections as $section)
                <div>
                    <h3 class="mb-4 text-primary">{{ $section['title'] }}</h3>
                    <ul class="list-none space-y-3">
                        @foreach($section['links'] as $link)
                            <li><a href="{{ $link['href'] }}" class="text-white transition-colors duration-300 hover:text-primary">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <div class="border-t border-white/10 pt-5 text-center text-sm text-white">
            <p>{{ $footer['copyright'] ?? '' }}</p>
        </div>
    </div>
</footer>
