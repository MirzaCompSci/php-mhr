@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.pages.index') }}" class="text-sm text-black/40 hover:text-secondary">← Pages</a>
    <span class="text-black/20">/</span>
    <h1 class="text-2xl font-bold text-secondary">New Page</h1>
</div>

<form method="POST" action="{{ route('admin.pages.store') }}" class="max-w-xl"
      x-data="{
          parent: {{ Js::from(old('parent', '/')) }},
          slug: {{ Js::from(old('slug', '')) }},
          get path() {
              const s = this.slug.replace(/[^a-z0-9-]/gi, '-').replace(/-+/g, '-').toLowerCase().replace(/^-|-$/g, '');
              if (!this.parent || this.parent === '/') return s ? '/' + s : '';
              return s ? this.parent.replace(/\/$/, '') + '/' + s : '';
          }
      }">
    @csrf
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">

        {{-- Parent picker --}}
        <div>
            <label class="label">Parent Page</label>
            <select x-model="parent" name="parent" class="input">
                <option value="/">/ — (top-level page)</option>
                @foreach($pages as $page)
                    @if($page['path'] !== '/')
                        <option value="{{ $page['path'] }}">{{ $page['path'] }}{{ $page['navLabel'] ? '  (' . $page['navLabel'] . ')' : '' }}</option>
                    @endif
                @endforeach
            </select>
            <p class="mt-1 text-xs text-black/35">Choose a parent to nest this page underneath it.</p>
        </div>

        {{-- Slug --}}
        <div>
            <label class="label">Page Slug <span class="text-red-400">*</span></label>
            <input type="text" name="slug" x-model="slug" placeholder="my-page"
                   class="input" />
            <p class="mt-1 text-xs text-black/35">
                Full path: <code x-text="path || '—'"></code>
            </p>
        </div>

        {{-- Path (auto-filled or manual override) --}}
        <div>
            <label class="label">Path <span class="text-black/30 font-normal">(auto-filled, or override manually)</span></label>
            <input type="text" name="path"
                   :value="path"
                   @input="parent = ''; slug = ''; $event.target.removeAttribute('x-bind:value')"
                   required pattern="\/.+" title="Path must start with /" class="input" placeholder="/my-page" />
            @error('path') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Page Title <span class="text-red-400">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required minlength="3" maxlength="90" class="input" placeholder="My Page" />
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Nav Label <span class="text-black/30 font-normal">(leave blank to hide from nav)</span></label>
            <input type="text" name="navLabel" value="{{ old('navLabel') }}" class="input" placeholder="My Page" minlength="2" maxlength="40" />
        </div>
        <div>
            <label class="label">Meta Description</label>
            <textarea name="description" rows="2" class="input" maxlength="180">{{ old('description') }}</textarea>
        </div>
    </div>
    <div class="mt-4 flex gap-3">
        <button type="submit" class="btn-primary">Create Page</button>
        <a href="{{ route('admin.pages.index') }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-medium text-secondary hover:bg-gray-50">Cancel</a>
    </div>
</form>

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
.btn-primary { @apply rounded-xl bg-primary px-6 py-3 font-semibold text-secondary transition hover:bg-yellow-400; }
</style>
@endsection
