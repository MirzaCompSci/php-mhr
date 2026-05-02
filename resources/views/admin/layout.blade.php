<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin – HMR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-ui .label,
        .admin-ui label:not([class='']) {
            display: block;
            margin-bottom: 0.55rem;
            line-height: 1.35;
        }

        .admin-ui .label-sm {
            display: block;
            margin-bottom: 0.45rem;
            line-height: 1.35;
        }

        .admin-ui .input {
            width: 100%;
            margin-top: 0;
            padding: 0.85rem 1rem;
        }

        .admin-ui input[type='text'],
        .admin-ui input[type='password'],
        .admin-ui input[type='email'],
        .admin-ui input[type='number'],
        .admin-ui input[type='file'],
        .admin-ui textarea,
        .admin-ui select {
            border-radius: 0.5rem;
            border: 1px solid #d1d5db;
            padding: 0.85rem 1rem;
            margin-top: 0;
            line-height: 1.5;
        }

        .admin-ui textarea {
            min-height: 7rem;
            resize: vertical;
        }

        .admin-ui input[type='file'] {
            padding: 0.55rem 0.7rem;
        }

        .admin-ui form .grid > div,
        .admin-ui form .space-y-3 > div,
        .admin-ui form .space-y-4 > div,
        .admin-ui form .space-y-5 > div {
            margin-top: 0;
        }

        .admin-ui input::placeholder,
        .admin-ui textarea::placeholder {
            color: #9ca3af;
            opacity: 1;
        }
    </style>
</head>
<body class="admin-ui bg-gray-50 text-[#222]">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="hidden w-64 shrink-0 flex-col bg-secondary text-white lg:flex">
            <div class="border-b border-white/10 px-6 py-5">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-primary leading-tight">HMR Admin</a>
                <p class="mt-0.5 text-xs text-white/50">Site Content Manager</p>
            </div>
            <nav class="flex flex-col gap-1 p-4 flex-1">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard',        'label' => 'Dashboard',     'icon' => '⊞'],
                        ['route' => 'admin.hero-images.edit', 'label' => 'Hero Images',   'icon' => '🖼'],
                        ['route' => 'admin.core-programs.edit','label' => 'Core Programs','icon' => '▣'],
                        ['route' => 'admin.navigation.edit',  'label' => 'Navigation',    'icon' => '☰'],
                        ['route' => 'admin.pages.index',      'label' => 'Pages',         'icon' => '⊟'],
                        ['route' => 'admin.footer.edit',      'label' => 'Footer',        'icon' => '⊡'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 {{ request()->routeIs($item['route']) ? 'bg-white/15 text-primary' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <span class="text-base">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-white/10 p-4">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/60 transition-colors hover:bg-white/10 hover:text-white">
                        <span>⎋</span> Sign Out
                    </button>
                </form>
                <a href="{{ url('/') }}" target="_blank" class="mt-1 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/60 transition-colors hover:bg-white/10 hover:text-white">
                    <span>↗</span> View Site
                </a>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top bar --}}
            <header class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4 lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="text-base font-bold text-secondary">HMR Admin</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="text-sm text-secondary underline">Sign Out</button>
                </form>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-8">
                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-800">
                        ✓ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-medium text-red-800">
                        ✗ {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
