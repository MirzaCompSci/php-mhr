@php
    $quickLinks       = $footer['quickLinks'] ?? [];
    $sections         = $footer['sections'] ?? [];

    $programsLink = collect($quickLinks)->first(function ($link) {
        return mb_strtolower(trim($link['label'] ?? '')) === 'programs';
    });
    $programsParent = $programsLink['href'] ?? null;

    $programsDescendants = collect($quickLinks)
        ->filter(function ($link) use ($programsParent) {
            if (!$programsParent || !str_starts_with($programsParent, '/')) {
                return false;
            }

            $href = (string) ($link['href'] ?? '');
            return $href !== '' && str_starts_with($href, $programsParent . '/');
        })
        ->values()
        ->all();

    $programDescendantHrefs = collect($programsDescendants)
        ->pluck('href')
        ->filter(fn ($href) => is_string($href) && $href !== '')
        ->values()
        ->all();

    $programChildrenByParent = [];
    foreach ($programsDescendants as $descendant) {
        $href = (string) ($descendant['href'] ?? '');
        $parts = explode('/', trim($href, '/'));
        array_pop($parts);
        $parent = '/' . implode('/', $parts);
        $parent = $parent === '' ? '/' : $parent;

        if (
            $parent !== $programsParent
            && (
                !str_starts_with($parent, $programsParent . '/')
                || !in_array($parent, $programDescendantHrefs, true)
            )
        ) {
            $parent = $programsParent;
        }

        $programChildrenByParent[$parent] = $programChildrenByParent[$parent] ?? [];
        $programChildrenByParent[$parent][] = $descendant;
    }

    $programTreeList = [];
    $walkPrograms = function (string $parent, int $depth) use (&$walkPrograms, &$programTreeList, $programChildrenByParent): void {
        foreach ($programChildrenByParent[$parent] ?? [] as $child) {
            $href = (string) ($child['href'] ?? '');
            $programTreeList[] = [
                'link' => $child,
                'depth' => $depth,
            ];
            $walkPrograms($href, $depth + 1);
        }
    };
    if ($programsParent) {
        $walkPrograms($programsParent, 0);
    }

    $topLevelQuickLinks = collect($quickLinks)
        ->filter(function ($link) use ($programsParent) {
            if (!$programsParent || !str_starts_with($programsParent, '/')) {
                return true;
            }

            return ($link['href'] ?? '') !== $programsParent
                && !str_starts_with($link['href'] ?? '', $programsParent . '/');
        })
        ->values()
        ->all();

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
                                @foreach($programTreeList as $node)
                                    @php
                                        $child = $node['link'];
                                        $depth = $node['depth'];
                                    @endphp
                                    <li style="padding-left: {{ $depth * 0.85 }}rem;">
                                        <a href="{{ $child['href'] }}" class="transition-colors duration-300 hover:text-primary">
                                            @if($depth > 0)
                                                <span class="mr-2 text-white/45" aria-hidden="true">↳</span>
                                            @endif
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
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
