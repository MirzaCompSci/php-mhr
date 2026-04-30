@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.pages.index') }}" class="text-sm text-black/40 hover:text-secondary">← Pages</a>
    <span class="text-black/20">/</span>
    <h1 class="text-2xl font-bold text-secondary">New Page</h1>
</div>

<form method="POST" action="{{ route('admin.pages.store') }}" class="max-w-xl">
    @csrf
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
        <div>
            <label class="label">Path <span class="text-red-400">*</span></label>
            <input type="text" name="path" value="{{ old('path') }}" required pattern="\/.+" title="Path must start with /" class="input" placeholder="/my-page" />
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
