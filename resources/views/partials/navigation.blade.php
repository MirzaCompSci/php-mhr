@php
    $navLinks    = $navigation['links'] ?? [];
    $donateLink  = $navigation['donateLink'] ?? ['href' => '#donate', 'label' => 'Donate'];
    $brandName   = $navigation['brandName'] ?? 'Halton Muslim Roots';

    $programsLink = collect($navLinks)->first(function ($link) {
        return mb_strtolower(trim($link['label'] ?? '')) === 'programs';
    });
    $programsParentHref = $programsLink['href'] ?? null;

    $programsDescendants = collect($navLinks)
        ->filter(function ($link) use ($programsParentHref) {
            if (!$programsParentHref || !str_starts_with($programsParentHref, '/')) {
                return false;
            }

            $href = (string) ($link['href'] ?? '');
            return $href !== '' && str_starts_with($href, $programsParentHref . '/');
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
            $parent !== $programsParentHref
            && (
                !str_starts_with($parent, $programsParentHref . '/')
                || !in_array($parent, $programDescendantHrefs, true)
            )
        ) {
            $parent = $programsParentHref;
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
    if ($programsParentHref) {
        $walkPrograms($programsParentHref, 0);
    }

    $topLevelLinks = collect($navLinks)
        ->filter(function ($link) use ($programsParentHref) {
            if (!$programsParentHref || !str_starts_with($programsParentHref, '/')) {
                return true;
            }

            return ($link['href'] ?? '') !== $programsParentHref
                && !str_starts_with($link['href'] ?? '', $programsParentHref . '/');
        })
        ->values()
        ->all();

    $firstSectionType  = $page['sections'][0]['type'] ?? '';
    $transparentTypes  = ['homeHero', 'heroBanner'];
    $canBeTransparent  = in_array($firstSectionType, $transparentTypes);

    $currentPath = '/' . ltrim(request()->path(), '/');
@endphp

<nav
    x-data="{
        isScrolled: {{ $canBeTransparent ? 'false' : 'true' }},
        isMenuOpen: false,
        isProgramsOpen: false,
        init() {
            const check = () => { this.isScrolled = window.scrollY > 50 {{ $canBeTransparent ? '' : '|| true' }}; };
            check();
            window.addEventListener('scroll', check);
            window.addEventListener('resize', () => { if (window.innerWidth >= 1024) this.isMenuOpen = false; });
        }
    }"
    :class="(isScrolled || isMenuOpen) ? 'bg-white shadow-lg' : 'bg-transparent'"
    class="fixed top-0 z-50 w-full transition-all duration-300"
>
    <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 py-4 lg:py-5">
            <div class="flex min-w-0 items-center pr-3">
                <a href="{{ url('/') }}" :class="(isScrolled || isMenuOpen) ? 'text-primary' : 'text-white'" class="max-w-42 text-sm leading-tight font-bold text-balance sm:max-w-none sm:text-xl lg:text-2xl transition-colors duration-300">{{ $brandName }}</a>
            </div>
            <button
                type="button"
                :class="(isScrolled || isMenuOpen) ? 'text-secondary' : 'text-white'"
                class="inline-flex shrink-0 items-center justify-center rounded-md p-2 lg:hidden"
                @click="isMenuOpen = !isMenuOpen"
                :aria-expanded="isMenuOpen.toString()"
                aria-label="Toggle navigation menu"
            >
                <span class="text-2xl leading-none" x-text="isMenuOpen ? '×' : '☰'"></span>
            </button>
            <ul class="hidden list-none items-center gap-6 lg:flex xl:gap-10">
                @foreach($topLevelLinks as $link)
                    <li>
                        <a href="{{ $link['href'] }}"
                           :class="(isScrolled || isMenuOpen) ? 'text-secondary hover:text-primary' : 'text-white hover:text-primary'"
                           class="text-sm font-semibold uppercase tracking-wide transition-colors duration-300 {{ $currentPath === $link['href'] ? 'text-primary' : '' }}">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
                @if($programsLink)
                    <li class="group relative">
                        <div class="flex items-center gap-2">
                            <a href="{{ $programsLink['href'] }}"
                               :class="(isScrolled || isMenuOpen) ? 'text-secondary hover:text-primary' : 'text-white hover:text-primary'"
                               class="text-sm font-semibold uppercase tracking-wide transition-colors duration-300 {{ $currentPath === $programsLink['href'] || str_starts_with($currentPath, $programsParentHref . '/') ? 'text-primary' : '' }}">
                                {{ $programsLink['label'] }}
                            </a>
                            <span aria-hidden="true" class="inline-flex items-center text-xs transition-transform duration-300 group-hover:translate-y-0.5">▾</span>
                        </div>
                        <div class="invisible absolute left-0 top-full z-20 mt-3 w-72 origin-top-left translate-y-2 rounded-2xl border border-black/10 bg-white/95 p-2 opacity-0 shadow-[0_18px_40px_rgba(0,0,0,0.14)] backdrop-blur-sm transition-[opacity,transform,visibility] duration-250 ease-out group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                            <ul class="flex list-none flex-col gap-1">
                                @foreach($programTreeList as $node)
                                    @php
                                        $child = $node['link'];
                                        $depth = $node['depth'];
                                    @endphp
                                    <li>
                                        <a href="{{ $child['href'] }}"
                                           style="padding-left: {{ 1 + ($depth * 0.75) }}rem;"
                                           class="block rounded-xl px-4 py-3 text-sm font-semibold text-secondary transition-colors duration-300 hover:bg-accent hover:text-primary {{ $currentPath === $child['href'] ? 'bg-accent text-primary' : '' }}">
                                            @if($depth > 0)
                                                <span class="mr-2 text-black/35" aria-hidden="true">↳</span>
                                            @endif
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endif
                <li>
                    <a href="{{ $donateLink['href'] }}"
                       :class="(isScrolled || isMenuOpen) ? 'bg-primary text-secondary hover:bg-secondary hover:text-white' : 'bg-white/20 text-white border border-white hover:bg-primary hover:text-secondary hover:border-primary'"
                       class="rounded px-5 py-2 text-sm font-bold uppercase tracking-wide transition-colors duration-300">
                        {{ $donateLink['label'] }}
                    </a>
                </li>
            </ul>
        </div>
        {{-- Mobile menu --}}
        <div x-show="isMenuOpen" class="pb-5 pt-4 lg:hidden" x-cloak>
            <div class="rounded-2xl border border-black/10 bg-white/95 p-4 shadow-xl backdrop-blur-sm">
                <ul class="flex list-none flex-col gap-2">
                    @foreach($topLevelLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}"
                               @click="isMenuOpen = false"
                               class="block rounded-xl px-3 py-3 text-sm font-semibold uppercase tracking-wide text-secondary transition-colors duration-300 hover:bg-accent hover:text-primary {{ $currentPath === $link['href'] ? 'bg-accent text-primary' : '' }}">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                    @if($programsLink)
                        <li class="rounded-xl border border-primary/10 bg-accent/40 p-1">
                            <div class="flex items-center justify-between gap-3 rounded-xl px-3 py-3 text-sm font-semibold uppercase tracking-wide text-secondary">
                                <a href="{{ $programsLink['href'] }}" @click="isMenuOpen = false" class="min-w-0 flex-1 text-secondary transition-colors duration-300 hover:text-primary {{ $currentPath === $programsLink['href'] ? 'text-primary' : '' }}">
                                    {{ $programsLink['label'] }}
                                </a>
                                <button type="button" @click="isProgramsOpen = !isProgramsOpen" :aria-expanded="isProgramsOpen.toString()" aria-label="Toggle Programs submenu" class="inline-flex shrink-0 items-center justify-center rounded-md px-2 py-1 text-secondary">
                                    <span aria-hidden="true" x-text="isProgramsOpen ? '▴' : '▾'" class="text-xs"></span>
                                </button>
                            </div>
                            <ul x-show="isProgramsOpen" class="mt-1 flex list-none flex-col gap-1 pl-3">
                                @foreach($programTreeList as $node)
                                    @php
                                        $child = $node['link'];
                                        $depth = $node['depth'];
                                    @endphp
                                    <li>
                                        <a href="{{ $child['href'] }}"
                                           @click="isMenuOpen = false"
                                           style="padding-left: {{ 0.75 + ($depth * 0.75) }}rem;"
                                           class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-secondary transition-colors duration-300 hover:bg-accent hover:text-primary {{ $currentPath === $child['href'] ? 'bg-accent text-primary' : '' }}">
                                            @if($depth > 0)
                                                <span class="mr-2 text-black/35" aria-hidden="true">↳</span>
                                            @endif
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                    <li class="pt-1">
                        <a href="{{ $donateLink['href'] }}" @click="isMenuOpen = false" class="block rounded-xl bg-primary px-3 py-3 text-center text-sm font-bold uppercase tracking-wide text-secondary transition-colors duration-300 hover:bg-secondary hover:text-white">
                            {{ $donateLink['label'] }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
