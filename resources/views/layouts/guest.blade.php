@php($brand = config('admin.brand'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset($brand['logo']) }}">

    <title>{{ isset($title) ? $title.' - ' : '' }}{{ $brand['name'] }}</title>

    <script>
        (function () {
            try {
                var theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased dark:bg-gray-900 dark:text-gray-100">
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden p-4">
        <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-primary-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-primary-500/10 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <a href="{{ url('/') }}" class="mb-8 flex flex-col items-center gap-3">
                <img src="{{ asset($brand['logo']) }}" alt="{{ $brand['name'] }}" class="h-16 w-16 object-contain">
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-800 dark:text-gray-100">{{ $brand['name'] }}</p>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $brand['tagline'] }}</p>
                </div>
            </a>

            <div class="card p-6 shadow-xl sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} {{ $brand['company'] }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
