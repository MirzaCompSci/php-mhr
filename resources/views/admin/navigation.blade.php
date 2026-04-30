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
    addLink() { this.links.push({ href: '', label: '' }); },
    removeLink(i) { this.links.splice(i, 1); }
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
        <p class="mb-4 text-xs text-black/50">Order matters. Drag or reorder by re-entering. Programs sub-pages (/media, /get-involved) automatically appear as dropdown children.</p>

        <div class="space-y-3">
            <template x-for="(link, i) in links" :key="i">
                <div class="flex items-center gap-3">
                    <span class="w-6 text-center text-xs text-black/30" x-text="i + 1"></span>
                    <div class="flex-1">
                        <input type="text" :name="`navigation[links][${i}][href]`" x-model="link.href"
                               class="input w-full" placeholder="/path or /#anchor" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                        <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p>
                    </div>
                    <input type="text" :name="`navigation[links][${i}][label]`" x-model="link.label"
                              class="input flex-1" placeholder="Label" required minlength="2" maxlength="40" />
                    <button type="button" @click="removeLink(i)"
                            class="shrink-0 rounded-lg border border-red-200 px-3 py-2 text-xs text-red-500 transition hover:bg-red-50">✕</button>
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

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
.btn-primary { @apply rounded-xl bg-primary px-6 py-3 font-semibold text-secondary transition hover:bg-yellow-400; }
</style>
@endsection
