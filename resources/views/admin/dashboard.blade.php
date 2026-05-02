@extends('admin.layout')

@section('content')
<div class="mb-8 sm:mb-10">
    <h1 class="text-2xl font-bold text-secondary sm:text-3xl">Dashboard</h1>
    <p class="mt-2 text-sm text-black/50">Overview of your site content</p>
</div>

<div class="mb-8 grid gap-4 sm:mb-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
    @foreach([
        ['label' => 'Pages',     'value' => $stats['pages'],    'href' => route('admin.pages.index'),     'color' => 'bg-secondary text-white'],
        ['label' => 'Sections',  'value' => $stats['sections'], 'href' => route('admin.pages.index'),     'color' => 'bg-primary text-secondary'],
        ['label' => 'Nav Links', 'value' => $stats['navLinks'], 'href' => route('admin.navigation.edit'), 'color' => 'bg-white text-secondary border border-gray-200'],
        ['label' => 'Programs',  'value' => $stats['projects'], 'href' => route('admin.core-programs.edit'), 'color' => 'bg-accent text-secondary'],
    ] as $card)
        <a href="{{ $card['href'] }}" class="rounded-2xl p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-6 {{ $card['color'] }}">
            <p class="text-3xl font-bold">{{ $card['value'] }}</p>
            <p class="mt-1 text-sm font-medium opacity-70">{{ $card['label'] }}</p>
        </a>
    @endforeach
</div>

<div class="grid gap-6 lg:grid-cols-3 lg:gap-7">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="mb-4 font-semibold text-secondary">Quick Actions</h2>
        <div class="flex flex-col gap-2.5">
            <a href="{{ route('admin.core-programs.edit') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>▣</span> Manage Core Programs
            </a>
            <a href="{{ route('admin.card-sections.edit', ['key' => 'media']) }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>▤</span> Manage Media Cards
            </a>
            <a href="{{ route('admin.card-sections.edit', ['key' => 'get-involved']) }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>▥</span> Manage Get Involved Cards
            </a>
            <a href="{{ route('admin.navigation.edit') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>☰</span> Edit Navigation
            </a>
            <a href="{{ route('admin.pages.create') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>+</span> Add New Page
            </a>
            <a href="{{ route('admin.footer.edit') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>⊡</span> Edit Footer
            </a>
            <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm text-secondary transition hover:border-primary/30 hover:bg-accent/40">
                <span>↗</span> View Live Site
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Pages</h2>
            <a href="{{ route('admin.pages.create') }}" class="rounded bg-primary px-5 py-2 text-sm font-bold uppercase tracking-wide text-secondary transition-colors duration-300 hover:bg-secondary hover:text-white">+ Add Page</a>
        </div>
        <div class="overflow-x-auto">
        <table class="w-full min-w-140 text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-left text-xs font-semibold uppercase tracking-wide text-black/40">
                    <th class="pb-2">Path</th>
                    <th class="pb-2">Title</th>
                    <th class="pb-2 text-center">Sections</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($content['pages'] as $index => $page)
                    <tr class="border-b border-gray-50">
                        <td class="py-2.5 font-mono text-xs text-black/60">{{ $page['path'] }}</td>
                        <td class="py-2.5 font-medium text-secondary">{{ $page['title'] }}</td>
                        <td class="py-2.5 text-center">
                            <span class="rounded-full bg-accent px-2 py-0.5 text-xs font-semibold text-secondary">{{ count($page['sections']) }}</span>
                        </td>
                        <td class="py-2.5 text-right">
                            <a href="{{ route('admin.pages.edit', $index) }}" class="text-xs font-medium text-primary hover:underline">Edit →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
