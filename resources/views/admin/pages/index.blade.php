@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-secondary">Pages</h1>
        <p class="mt-1 text-sm text-black/50">Manage all site pages and their sections</p>
    </div>
    <a href="{{ route('admin.pages.create') }}" class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-secondary transition hover:bg-yellow-400">+ New Page</a>
</div>

<div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-black/40">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Path</th>
                <th class="px-6 py-3">Title</th>
                <th class="px-6 py-3">Nav Label</th>
                <th class="px-6 py-3 text-center">Sections</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($pages as $index => $page)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-6 py-4 text-black/30">{{ $index }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-black/60">{{ $page['path'] }}</td>
                    <td class="px-6 py-4 font-semibold text-secondary">{{ $page['title'] }}</td>
                    <td class="px-6 py-4 text-black/60">{{ $page['navLabel'] ?: '—' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="rounded-full bg-accent px-2.5 py-0.5 text-xs font-semibold text-secondary">{{ count($page['sections']) }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.pages.edit', $index) }}" class="font-medium text-primary hover:underline">Edit</a>
                            <a href="{{ $page['path'] }}" target="_blank" class="text-black/40 hover:text-secondary">↗</a>
                            @if($page['path'] !== '/')
                                <form method="POST" action="{{ route('admin.pages.destroy', $index) }}" onsubmit="return confirm('Delete this page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600">✕</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
