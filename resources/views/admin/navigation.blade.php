@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-secondary">Navigation</h1>
        <p class="mt-1 text-sm text-black/50">Manage site-wide navigation links and branding</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.navigation.update') }}" x-data="{
    links: {{ Js::from($navigation['links']) }},
    dragging: null,
    dragover: null,
    addLink() { this.links.push({ href: '', label: '' }); },
    removeLink(i) { this.links.splice(i, 1); },
    onDragStart(i) { this.dragging = i; },
    onDragOver(i)  { this.dragover = i; },
    onDrop(i) {
        if (this.dragging === null || this.dragging === i) return;
        const moved = this.links.splice(this.dragging, 1)[0];
        this.links.splice(i, 0, moved);
        this.dragging = null;
        this.dragover = null;
    },
    onDragEnd() { this.dragging = null; this.dragover = null; },
}">
    @csrf

    {{-- Brand --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Branding</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Brand Name</label>
                <input type="text" name="navigation[brandName]" value="{{ $navigation['brandName'] }}" class="input" placeholder="Halton Muslim Roots" required minlength="2" maxlength="80" />
            </div>
        </div>
    </div>

    {{-- Donate Link --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Donate Button</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Label</label>
                <input type="text" name="navigation[donateLink][label]" value="{{ $navigation['donateLink']['label'] }}" class="input" placeholder="Donate" required minlength="2" maxlength="40" />
            </div>
            <div>
                <label class="label">URL / Path</label>
                <input type="text" name="navigation[donateLink][href]" value="{{ $navigation['donateLink']['href'] }}" class="input" placeholder="/support-hmr" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://example.com</code></p>
        </div>
    </div>

    {{-- Nav Links --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Navigation Links</h2>
        <p class="mb-4 text-xs text-black/50">Drag rows to reorder. Programs sub-pages (/media, /get-involved) automatically appear as dropdown children.</p>

        <div class="space-y-3">
            <template x-for="(link, i) in links" :key="i">
                <div class="flex items-center gap-3 rounded-xl border-2 p-2 transition-all duration-150 cursor-grab active:cursor-grabbing"
                     :class="dragover === i ? 'border-primary bg-yellow-50 scale-[1.01]' : 'border-gray-200 bg-white'"
                     draggable="true"
                     @dragstart="onDragStart(i)"
                     @dragover.prevent="onDragOver(i)"
                     @drop.prevent="onDrop(i)"
                     @dragend="onDragEnd">
                    <span class="w-5 shrink-0 text-center text-xs text-black/30 select-none">⠿</span>
                    <span class="w-5 shrink-0 text-center text-xs text-black/30" x-text="i + 1"></span>
                    <div class="flex-1">
                        <input type="text" :name="`navigation[links][${i}][href]`" x-model="link.href"
                               class="input w-full" placeholder="/path or /#anchor" list="page-paths" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                        <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p>
                    </div>
                    <input type="text" :name="`navigation[links][${i}][label]`" x-model="link.label"
                              class="input flex-1" placeholder="Label" required minlength="2" maxlength="40" />
                    <button type="button" @click="removeLink(i)"
                            style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="shrink-0 rounded-lg px-3 py-2 text-xs transition hover:opacity-90">✕</button>
                </div>
            </template>
        </div>

        <button type="button" @click="addLink()"
                class="mt-4 rounded-lg border border-dashed border-primary/40 px-4 py-2 text-sm font-medium text-secondary transition hover:border-primary hover:bg-accent/40">
            + Add Link
        </button>
    </div>

    <div class="mx-2 mt-2 sm:mx-0">
        <button type="submit" class="inline-flex items-center justify-center rounded bg-primary px-6 py-3 text-sm font-bold uppercase tracking-wide text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-primary/30">
            Save Navigation
        </button>
    </div>
</form>

<datalist id="page-paths">
    @foreach($pages as $p)
        <option value="{{ $p['path'] }}">{{ $p['path'] }}{{ !empty($p['navLabel']) ? ' ('.$p['navLabel'].')' : '' }}</option>
    @endforeach
</datalist>

{{-- Page Hierarchy --}}
<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-1 font-semibold text-secondary">Site Page Hierarchy</h2>
    <p class="mb-4 text-xs text-black/40">Read-only reference. Use the Pages editor to add or rename pages.</p>
    <ul class="space-y-1 text-sm">
        @php
            // Build tree: group children under their parent path
            $tree = [];
            foreach ($pages as $page) {
                $parts  = array_values(array_filter(explode('/', $page['path']), fn($p) => $p !== ''));
                $depth  = count($parts);
                $parent = $depth > 1 ? '/' . implode('/', array_slice($parts, 0, -1)) : ($depth === 1 ? '/' : null);
                $tree[] = ['page' => $page, 'depth' => $depth, 'parent' => $parent];
            }
        @endphp
        @foreach($tree as $node)
            @php
                $page  = $node['page'];
                $depth = $node['depth'];
                $isHome = $page['path'] === '/';
                $indent = $isHome ? 0 : $depth;
            @endphp
            <li style="padding-left: {{ $indent * 1.25 }}rem"
                class="flex items-center gap-2 rounded-lg px-3 py-1.5 {{ $depth === 0 ? 'bg-gray-50 font-semibold' : ($depth === 1 ? 'hover:bg-gray-50' : 'text-black/60') }}">
                @if($isHome)
                    <span class="text-primary">⌂</span>
                @elseif($depth === 1)
                    <span class="text-black/25">─</span>
                @else
                    <span class="text-black/20">└─</span>
                @endif
                <span class="font-mono text-xs text-black/50">{{ $page['path'] }}</span>
                @if(!empty($page['navLabel']))
                    <span class="text-black/40">·</span>
                    <span>{{ $page['navLabel'] }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
.btn-primary { @apply rounded-xl bg-primary px-6 py-3 font-semibold text-secondary transition hover:bg-yellow-400; }
</style>
@endsection
