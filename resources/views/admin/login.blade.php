<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login – HMR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-secondary px-4 py-12 sm:px-6">
    <div class="w-full max-w-sm">
        <div class="mb-6 text-center sm:mb-7">
            <h1 class="text-3xl font-extrabold tracking-tight text-primary drop-shadow-[0_4px_10px_rgba(245,173,47,0.35)] sm:text-4xl" style="font-family: 'Sora', sans-serif;">HMR Admin</h1>
            <p class="mt-2.5 text-base font-bold tracking-wide text-white/85 sm:text-lg" style="font-family: 'Manrope', sans-serif;">Sign in to manage site content</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl sm:p-7">
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert" aria-live="polite">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div class="mb-5 rounded-xl bg-gray-50 p-4 sm:p-5">
                    <label class="mb-2 block text-base font-semibold text-secondary">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        autofocus
                        class="w-full rounded-xl border bg-white px-4 py-4 text-base transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }}"
                        placeholder="Enter admin password"
                    />
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mt-1 flex justify-center">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-4 py-4 text-base font-semibold text-secondary transition hover:bg-yellow-400">
                        Sign In
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
