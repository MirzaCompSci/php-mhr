@extends('admin.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-secondary">Footer</h1>
    <p class="mt-1 text-sm text-black/50">Manage footer links, sections, and copyright text</p>
</div>

<form method="POST" action="{{ route('admin.footer.update') }}" x-data="{
    quickLinks: {{ Js::from($footer['quickLinks']) }},
    sections: {{ Js::from($footer['sections']) }},
    addQuickLink() { this.quickLinks.push({ href: '', label: '' }); },
    removeQuickLink(i) { this.quickLinks.splice(i, 1); },
    addSection() { this.sections.push({ title: '', links: [] }); },
    removeSection(i) { this.sections.splice(i, 1); },
    addSectionLink(si) { this.sections[si].links.push({ href: '', label: '' }); },
    removeSectionLink(si, li) { this.sections[si].links.splice(li, 1); }
}">
    @csrf

    {{-- Basic --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Quick Links Column Title</label>
                <input type="text" name="footer[quickLinksTitle]" value="{{ $footer['quickLinksTitle'] }}" class="input" placeholder="Explore HMR" required minlength="2" maxlength="60" />
            </div>
            <div>
                <label class="label">Copyright Text</label>
                <input type="text" name="footer[copyright]" value="{{ $footer['copyright'] }}" class="input" required minlength="5" maxlength="120" />
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Quick Links</h2>
        <div class="space-y-3">
            <template x-for="(link, i) in quickLinks" :key="i">
                <div class="flex items-center gap-3">
                    <div class="flex-1">
                        <input type="text" :name="`footer[quickLinks][${i}][href]`" x-model="link.href" class="input w-full" placeholder="/path" list="page-paths" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                        <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p>
                    </div>
                    <input type="text" :name="`footer[quickLinks][${i}][label]`" x-model="link.label" class="input flex-1" placeholder="Label" required minlength="2" maxlength="40" />
                    <button type="button" @click="removeQuickLink(i)" style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="shrink-0 rounded-lg px-3 py-2 text-xs transition hover:opacity-90">✕</button>
                </div>
            </template>
        </div>
        <button type="button" @click="addQuickLink()" class="mt-4 rounded-lg border border-dashed border-primary/40 px-4 py-2 text-sm font-medium text-secondary hover:border-primary hover:bg-accent/40">+ Add Link</button>
    </div>

    {{-- Footer sections --}}
    <div class="mb-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Footer Sections</h2>
            <button type="button" @click="addSection()" class="rounded-lg bg-secondary px-3 py-1.5 text-xs font-semibold text-white hover:bg-secondary/80">+ Add Section</button>
        </div>

        <template x-for="(section, si) in sections" :key="si">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center gap-3">
                    <input type="text" :name="`footer[sections][${si}][title]`" x-model="section.title" class="input flex-1 font-semibold" placeholder="Section Title" required minlength="2" maxlength="50" />
                    <button type="button" @click="removeSection(si)" style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="shrink-0 rounded-lg px-3 py-2 text-xs transition hover:opacity-90">Remove Section</button>
                </div>
                <div class="space-y-3">
                    <template x-for="(link, li) in section.links" :key="li">
                        <div class="flex items-center gap-3">
                            <div class="flex-1">
                                <input type="text" :name="`footer[sections][${si}][links][${li}][href]`" x-model="link.href" class="input w-full" placeholder="/path" list="page-paths" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                                <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p>
                            </div>
                            <input type="text" :name="`footer[sections][${si}][links][${li}][label]`" x-model="link.label" class="input flex-1" placeholder="Label" required minlength="2" maxlength="40" />
                            <button type="button" @click="removeSectionLink(si, li)" style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="shrink-0 rounded-lg px-3 py-2 text-xs transition hover:opacity-90">✕</button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="addSectionLink(si)" class="mt-3 rounded-lg border border-dashed border-primary/40 px-4 py-2 text-sm font-medium text-secondary hover:border-primary hover:bg-accent/40">+ Add Link</button>
            </div>
        </template>
    </div>

    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-secondary transition hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-primary/30">
        Save Footer
    </button>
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
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
</style>
@endsection
