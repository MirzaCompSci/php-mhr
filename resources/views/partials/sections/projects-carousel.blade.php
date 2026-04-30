@php
    $projects        = $section['projects'] ?? [];
    $carouselProjects = count($projects) > 1 ? array_merge($projects, $projects) : $projects;
@endphp

<section class="bg-white py-16 sm:py-20" id="{{ $section['id'] ?? 'projects' }}">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-4 sm:mb-12 sm:gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="text-center lg:max-w-2xl lg:text-left">
                <h2 class="mb-2 text-3xl font-bold text-secondary sm:text-4xl">{{ $section['title'] ?? '' }}</h2>
                <p class="mx-auto max-w-2xl text-sm text-black sm:text-base">{{ $section['description'] ?? '' }}</p>
            </div>
            <div class="flex items-center justify-center gap-3 lg:justify-end">
                <button type="button" aria-label="Scroll projects left" onclick="carouselScroll(this, -1)" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-primary/20 bg-white text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white sm:h-12 sm:w-12">
                    <span aria-hidden="true" class="text-lg sm:text-xl">←</span>
                </button>
                <button type="button" aria-label="Scroll projects right" onclick="carouselScroll(this, 1)" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-primary/20 bg-white text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white sm:h-12 sm:w-12">
                    <span aria-hidden="true" class="text-lg sm:text-xl">→</span>
                </button>
            </div>
        </div>
    </div>
    <div class="relative left-1/2 w-screen -translate-x-1/2 overflow-hidden border-y border-primary/15 bg-accent/55 py-6 shadow-[0_22px_60px_rgba(29,95,90,0.08)] sm:py-7"
         x-data="projectCarousel()"
         x-init="init()"
         @mouseenter="pause()"
         @mouseleave="resume()"
    >
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-6 bg-gradient-to-r from-white via-white/85 to-transparent sm:w-12 lg:w-24"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-6 bg-gradient-to-l from-white via-white/85 to-transparent sm:w-12 lg:w-24"></div>

        <div x-ref="scroller" class="overflow-x-auto scroll-smooth px-3 sm:px-6 lg:px-8" style="scrollbar-width:none">
            <div class="flex w-max gap-4 sm:gap-5">
                @foreach($carouselProjects as $index => $project)
                    <article class="flex min-h-[22rem] w-[17rem] shrink-0 flex-col overflow-hidden rounded-3xl border border-primary/15 bg-white shadow-lg transition-transform duration-300 hover:-translate-y-1 hover:shadow-2xl sm:min-h-96 sm:w-84 lg:w-96">
                        <div
                            class="relative flex h-40 items-end overflow-hidden p-5 text-white sm:h-52 sm:p-6 {{ empty($project['image']) ? 'bg-gradient-to-br ' . $project['gradient'] : '' }}"
                            @if(!empty($project['image']))
                            style="background-image: url('{{ asset($project['image']) }}'); background-size: cover; background-position: center;"
                            @endif
                        >
                            @if(!empty($project['image']))
                                <div class="absolute inset-0 bg-gradient-to-br {{ $project['gradient'] }} opacity-65"></div>
                            @endif
                            <span class="relative rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] backdrop-blur-sm">{{ $project['category'] }}</span>
                        </div>
                        <div class="flex flex-1 flex-col p-4 pb-6 sm:p-6 sm:pb-8">
                            <div class="mb-4 flex items-center justify-between gap-3 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-black/45 sm:text-xs">
                                <span>{{ $project['location'] }}</span>
                                <span>{{ $project['year'] }}</span>
                            </div>
                            <h3 class="mb-3 text-xl font-semibold tracking-tight text-secondary sm:text-2xl">{{ $project['title'] }}</h3>
                            <p class="mb-5 flex-1 text-sm leading-6 text-black/65 sm:leading-7">{{ $project['description'] }}</p>
                            <a href="{{ $project['href'] ?: '/#contact' }}" class="mt-auto inline-flex items-center gap-2 font-semibold text-primary transition-colors duration-300 hover:text-secondary">
                                {{ $project['linkLabel'] ?: 'Support this work' }}
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
function projectCarousel() {
    return {
        animId: null,
        paused: false,
        prev: null,
        init() {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const scroller = this.$refs.scroller;
            if (reduced || !scroller) return;
            this.prev = performance.now();
            const animate = (now) => {
                const el = this.$refs.scroller;
                if (el && !this.paused) {
                    const loop = el.scrollWidth / 2;
                    el.scrollLeft += (now - this.prev) * 0.02;
                    if (el.scrollLeft >= loop) el.scrollLeft -= loop;
                }
                this.prev = now;
                this.animId = requestAnimationFrame(animate);
            };
            this.animId = requestAnimationFrame(animate);
        },
        pause() { this.paused = true; },
        resume() { this.paused = false; },
        scrollBy(dir) {
            const el = this.$refs.scroller;
            if (!el) return;
            const loop = el.scrollWidth / 2;
            const amount = Math.min(el.clientWidth * 0.82, 420);
            if (dir < 0 && el.scrollLeft <= 4) el.scrollLeft = loop - amount;
            if (dir > 0 && el.scrollLeft >= loop - el.clientWidth - 4) el.scrollLeft -= loop;
            this.paused = true;
            el.scrollBy({ left: dir * amount, behavior: 'smooth' });
            setTimeout(() => { this.paused = false; }, 1400);
        }
    };
}
</script>
