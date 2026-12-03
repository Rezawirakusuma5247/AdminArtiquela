@php
    $brand = config('admin.brand');
    $pageTitle = trim($__env->yieldContent('title')) ?: (isset($title) ? trim(strip_tags((string) $title)) : 'Dashboard');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          darkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              try { localStorage.setItem('theme', this.darkMode ? 'dark' : 'light'); } catch (e) {}
          }
      }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset($brand['logo']) }}">

    <title>{{ $pageTitle }} - {{ $brand['name'] }}</title>

    {{-- Pasang tema sebelum render supaya tidak berkedip putih saat dark mode. --}}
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
    @stack('styles')
</head>
<body class="h-screen overflow-hidden bg-gray-50 font-sans text-gray-800 antialiased transition-colors duration-200 dark:bg-gray-900 dark:text-gray-100"
      x-data="{
          sidebarOpen: window.innerWidth >= 1024 && (function () { try { return localStorage.getItem('sidebar') !== 'closed'; } catch (e) { return true; } })(),
          loading: false,
      }"
      x-init="$watch('sidebarOpen', value => { if (window.innerWidth >= 1024) { try { localStorage.setItem('sidebar', value ? 'open' : 'closed'); } catch (e) {} } })"
      @beforeunload.window="loading = true"
      @pageshow.window="loading = false">

    {{-- Indikator loading tipis di atas saat pindah halaman --}}
    <div x-show="loading" x-cloak class="fixed inset-x-0 top-0 z-[60] h-0.5 overflow-hidden bg-primary-100 dark:bg-primary-900/40">
        <div class="h-full w-1/3 animate-loading-bar bg-primary-500"></div>
    </div>

    <div class="flex h-screen overflow-hidden">
        @include('layouts.partials.sidebar')

        <div class="flex h-screen min-w-0 flex-1 flex-col overflow-hidden">
            @include('layouts.partials.header')

            @if (config('admin.tabs.enabled'))
                @include('layouts.partials.tabs', ['pageTitle' => $pageTitle])
            @endif

            <main class="flex-1 overflow-y-auto">
                <div class="mx-auto w-full max-w-7xl space-y-6 p-4 sm:p-6">
                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
                </div>
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

    <x-flash />

    @stack('scripts')
</body>
</html>
