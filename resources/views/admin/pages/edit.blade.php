@extends('admin.layout')

@section('content')
<div class="mb-2 flex items-center gap-3 text-sm text-black/40">
    <a href="{{ route('admin.pages.index') }}" class="hover:text-secondary">Pages</a>
    <span>/</span>
    <span class="font-mono">{{ $page['path'] }}</span>
</div>
<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-secondary">{{ $page['title'] }}</h1>
        <p class="mt-1 text-sm text-black/50">Edit page details and manage sections</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ $page['path'] }}" target="_blank" class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-secondary hover:bg-gray-50">↗ Preview</a>
        @if($page['path'] !== '/')
            <form method="POST" action="{{ route('admin.pages.destroy', $index) }}" onsubmit="return confirm('Delete this page permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-xl border border-red-200 px-4 py-2 text-sm font-medium text-red-500 hover:bg-red-50">Delete Page</button>
            </form>
        @endif
    </div>
</div>

{{-- Page meta form --}}
@php
    $currentPath = $page['path'] ?? '/';
    $initialParent = '/';
    $initialSlug = '';

    if ($currentPath !== '/') {
        $trimmed = trim($currentPath, '/');
        $parts = $trimmed === '' ? [] : explode('/', $trimmed);
        $initialSlug = array_pop($parts) ?? '';
        $initialParent = empty($parts) ? '/' : '/' . implode('/', $parts);
    }
@endphp

<form method="POST" action="{{ route('admin.pages.update', $index) }}" class="mb-8"
      x-data="{
          parent: {{ Js::from(old('parent', $initialParent)) }},
          slug: {{ Js::from(old('slug', $initialSlug)) }},
          get path() {
              const s = this.slug.replace(/[^a-z0-9-]/gi, '-').replace(/-+/g, '-').toLowerCase().replace(/^-|-$/g, '');
              if (!this.parent || this.parent === '/') return s ? '/' + s : '';
              return s ? this.parent.replace(/\/$/, '') + '/' + s : '';
          }
      }">
    @csrf
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Page Settings</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @if($page['path'] !== '/')
                <div>
                    <label class="label">Parent Page</label>
                    <select x-model="parent" name="parent" class="input">
                        <option value="/">/ — (top-level page)</option>
                        @foreach(($allPages ?? []) as $p)
                            @if(($p['path'] ?? '') !== '/' && ($p['path'] ?? '') !== ($page['path'] ?? ''))
                                <option value="{{ $p['path'] }}">{{ $p['path'] }}{{ !empty($p['navLabel']) ? '  (' . $p['navLabel'] . ')' : '' }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Page Slug</label>
                    <input type="text" name="slug" x-model="slug" class="input" placeholder="page-slug" />
                </div>
            @endif
            <div>
                <label class="label">Path</label>
                <input type="text" name="path" value="{{ $page['path'] }}" class="input font-mono" pattern="\/.+" title="Path must start with /" {{ $page['path'] === '/' ? 'readonly' : '' }} />
                @if($page['path'] !== '/')
                    <p class="mt-1 text-xs text-black/35">Generated path: <code x-text="path || '—'"></code></p>
                @endif
            </div>
            <div>
                <label class="label">Nav Label <span class="text-black/30 font-normal">(blank = hidden)</span></label>
                <input type="text" name="navLabel" value="{{ $page['navLabel'] }}" class="input" minlength="2" maxlength="40" />
            </div>
            <div>
                <label class="label">Page Title</label>
                <input type="text" name="title" value="{{ $page['title'] }}" class="input" required minlength="3" maxlength="90" />
            </div>
            <div>
                <label class="label">Meta Description</label>
                <input type="text" name="description" value="{{ $page['description'] }}" class="input" maxlength="180" />
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="inline-flex items-center justify-center rounded bg-primary px-6 py-3 text-sm font-bold uppercase tracking-wide text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                Save Page Settings
            </button>
        </div>
    </div>
</form>

{{-- Sections list --}}
<div class="mb-4 flex items-center justify-between">
    <h2 class="font-semibold text-secondary">Sections <span class="ml-2 rounded-full bg-accent px-2 py-0.5 text-xs font-semibold text-secondary">{{ count($page['sections']) }}</span></h2>
    <a href="{{ route('admin.sections.create', $index) }}" class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-secondary hover:bg-yellow-400">+ Add Section</a>
</div>

@php
    $typeColors = [
        'homeHero'         => 'bg-secondary text-white',
        'heroBanner'       => 'bg-secondary/80 text-white',
        'aboutBlock'       => 'bg-blue-100 text-blue-800',
        'projectsCarousel' => 'bg-green-100 text-green-800',
        'contactSection'   => 'bg-purple-100 text-purple-800',
        'richText'         => 'bg-gray-100 text-gray-700',
        'cardGrid'         => 'bg-yellow-100 text-yellow-800',
        'ctaBand'          => 'bg-orange-100 text-orange-800',
        'faqList'          => 'bg-pink-100 text-pink-800',
    ];
@endphp

@if(empty($page['sections']))
    <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-sm text-black/40">
        No sections yet. <a href="{{ route('admin.sections.create', $index) }}" class="text-primary hover:underline">Add the first section →</a>
    </div>
@else
    <div class="space-y-3">
        @foreach($page['sections'] as $si => $section)
            <div class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm">
                <div class="flex flex-col gap-1">
                    <form method="POST" action="{{ route('admin.sections.moveUp', [$index, $si]) }}">
                        @csrf
                        <button type="submit" class="text-xs text-black/30 hover:text-secondary {{ $si === 0 ? 'invisible' : '' }}">▲</button>
                    </form>
                    <form method="POST" action="{{ route('admin.sections.moveDown', [$index, $si]) }}">
                        @csrf
                        <button type="submit" class="text-xs text-black/30 hover:text-secondary {{ $si === count($page['sections']) - 1 ? 'invisible' : '' }}">▼</button>
                    </form>
                </div>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $typeColors[$section['type']] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $section['type'] }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-secondary truncate">
                        {{ $section['title'] ?? $section['headline'] ?? $section['id'] ?? '—' }}
                    </p>
                    @if(!empty($section['id']))
                        <p class="text-xs font-mono text-black/30">#{{ $section['id'] }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.sections.edit', [$index, $si]) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-secondary hover:border-primary/40 hover:bg-accent/40">Edit</a>
                    <form method="POST" action="{{ route('admin.sections.destroy', [$index, $si]) }}" onsubmit="return confirm('Delete this section?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-100 px-3 py-1.5 text-xs font-medium text-red-400 hover:bg-red-50">✕</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
.btn-primary { @apply rounded-xl bg-primary px-6 py-3 font-semibold text-secondary transition hover:bg-yellow-400; }
</style>
@endsection
