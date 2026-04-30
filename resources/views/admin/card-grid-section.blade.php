@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-secondary">{{ $config['label'] }}</h1>
        <p class="mt-1 text-sm text-black/50">{{ $config['description'] }}</p>
    </div>
    <a href="{{ $config['pagePath'] }}" target="_blank" class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-secondary hover:bg-gray-50">↗ View Page</a>
</div>

<form method="POST" action="{{ route('admin.card-sections.update', $sectionKey) }}" x-data="cardGridEditor({{ Js::from($section['items'] ?? []) }})">
    @csrf

    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Section Copy</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Eyebrow</label>
                <input type="text" name="grid[eyebrow]" value="{{ $section['eyebrow'] ?? '' }}" class="input" required minlength="2" maxlength="50" />
            </div>
            <div>
                <label class="label">Section Title</label>
                <input type="text" name="grid[title]" value="{{ $section['title'] ?? '' }}" class="input" required minlength="3" maxlength="90" />
            </div>
            <div class="sm:col-span-2">
                <label class="label">Section Description</label>
                <textarea name="grid[description]" rows="3" class="input" required minlength="10" maxlength="500">{{ $section['description'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 class="font-semibold text-secondary">Cards</h2>
        <button type="button" @click="addItem()" class="rounded bg-primary px-5 py-2 text-sm font-bold uppercase tracking-wide text-secondary transition-colors duration-300 hover:bg-secondary hover:text-white">
            + Add Card
        </button>
    </div>

    <div class="space-y-5">
        <template x-for="(item, i) in items" :key="item.uid">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm" draggable="true" @dragstart="startDrag(i)" @dragover.prevent @drop="dropItem(i)">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="cursor-grab rounded-lg border border-gray-200 px-2 py-1 text-xs text-black/40">↕</span>
                        <div>
                            <p class="text-sm font-semibold text-secondary" x-text="item.title || `Card ${i + 1}`"></p>
                            <p class="text-xs text-black/40">Drag to reorder</p>
                        </div>
                    </div>
                    <button type="button" @click="removeItem(i)" style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="rounded-lg px-3 py-2 text-xs font-medium transition hover:opacity-90">Delete Card</button>
                </div>

                <div class="grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(280px,0.9fr)]">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Eyebrow</label><input type="text" :name="`grid[items][${i}][eyebrow]`" x-model="item.eyebrow" class="input" required minlength="2" maxlength="40" /></div>
                        <div><label class="label-sm">Title</label><input type="text" :name="`grid[items][${i}][title]`" x-model="item.title" class="input" required minlength="3" maxlength="80" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Description</label><textarea :name="`grid[items][${i}][description]`" x-model="item.description" rows="3" class="input" required minlength="10" maxlength="320"></textarea></div>
                        <div><label class="label-sm">Link URL</label><input type="text" :name="`grid[items][${i}][href]`" x-model="item.href" class="input" list="page-paths" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" /><p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p></div>
                        <div><label class="label-sm">Link Label</label><input type="text" :name="`grid[items][${i}][linkLabel]`" x-model="item.linkLabel" class="input" required minlength="2" maxlength="30" /></div>
                    </div>

                    <div>
                        <label class="label-sm">Live Preview</label>
                        <article class="rounded-3xl border border-primary/15 bg-white p-6 shadow-lg">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-primary" x-text="item.eyebrow || 'Eyebrow'"></p>
                            <h3 class="mb-3 text-2xl font-semibold tracking-tight text-secondary" x-text="item.title || 'Card Title'"></h3>
                            <p class="mb-6 text-sm leading-7 text-black/65" x-text="item.description || 'Card description preview appears here.'"></p>
                            <p class="inline-flex items-center gap-2 font-semibold text-primary">
                                <span x-text="item.linkLabel || 'Learn More'"></span>
                                <span aria-hidden="true">→</span>
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="inline-flex items-center justify-center rounded bg-primary px-6 py-3 text-sm font-bold uppercase tracking-wide text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-primary/30">
            Save {{ $config['label'] }}
        </button>
        <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-medium text-secondary hover:bg-gray-50">Cancel</a>
    </div>
</form>

<datalist id="page-paths">
    @foreach($pagePaths as $p)
        <option value="{{ $p }}">{{ $p }}</option>
    @endforeach
</datalist>

{{-- Page reference --}}
<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-1 font-semibold text-secondary">Site Pages Reference</h2>
    <p class="mb-4 text-xs text-black/40">Click a path to copy it, then paste into any link field above.</p>
    <div class="flex flex-wrap gap-2">
        @foreach($pagePaths as $p)
            <button type="button"
                onclick="navigator.clipboard.writeText('{{ $p }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = '{{ $p }}', 1200); })"
                class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 font-mono text-xs text-secondary transition hover:border-primary hover:bg-accent">
                {{ $p }}
            </button>
        @endforeach
    </div>
</div>

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.label-sm { @apply mb-1 block text-xs font-semibold text-secondary/70; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
</style>

<script>
function cardGridEditor(initialItems) {
    return {
        dragIndex: null,
        items: (initialItems || []).map((item, index) => ({ ...item, uid: `card-${index}-${Math.random().toString(36).slice(2, 9)}` })),
        addItem() {
            this.items.push({
                uid: `card-${Date.now()}-${Math.random().toString(36).slice(2, 9)}`,
                eyebrow: '',
                title: '',
                description: '',
                href: '',
                linkLabel: 'Learn More',
            });
        },
        removeItem(index) {
            this.items.splice(index, 1);
        },
        startDrag(index) {
            this.dragIndex = index;
        },
        dropItem(index) {
            if (this.dragIndex === null || this.dragIndex === index) {
                this.dragIndex = null;
                return;
            }
            const moved = this.items.splice(this.dragIndex, 1)[0];
            this.items.splice(index, 0, moved);
            this.dragIndex = null;
        },
    };
}
</script>
@endsection