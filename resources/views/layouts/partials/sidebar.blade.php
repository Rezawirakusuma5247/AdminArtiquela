{{-- Menu dirender dari config('admin.menu'). Tambah menu baru di config/admin.php. --}}
@php
    $brand = config('admin.brand');
    $user = auth()->user();

    $menu = collect(config('admin.menu', []))
        ->map(function (array $group) use ($user) {
            $group['items'] = collect($group['items'] ?? [])
                ->filter(fn (array $item) => Route::has($item['route']) && (empty($item['permission']) || $user->can($item['permission'])))
                ->values();

            return $group;
        })
        ->filter(fn (array $group) => $group['items']->isNotEmpty());
@endphp

<!-- Backdrop mobile -->
<div x-show="sidebarOpen" x-cloak
     x-transition.opacity
     @click="sidebarOpen = false"
     class="fixed inset-0 z-30 bg-gray-900/50 backdrop-blur-sm lg:hidden"></div>

<aside :class="sidebarOpen ? 'w-64 translate-x-0' : '-translate-x-full lg:translate-x-0 w-64 lg:w-20'"
       class="fixed inset-y-0 left-0 z-40 flex h-screen shrink-0 flex-col overflow-hidden border-r border-gray-200 bg-white transition-all duration-300 ease-in-out lg:static dark:border-gray-700/70 dark:bg-gray-800">

    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="flex h-[73px] shrink-0 items-center gap-3 border-b border-gray-100 px-5 dark:border-gray-700/70">
        <img src="{{ asset($brand['logo']) }}" alt="{{ $brand['name'] }}" class="h-10 w-10 shrink-0 object-contain">
        <div x-show="sidebarOpen" x-transition.opacity class="min-w-0 whitespace-nowrap">
            <p class="truncate text-sm font-bold leading-tight text-gray-800 dark:text-gray-100">{{ $brand['name'] }}</p>
            <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $brand['tagline'] }}</p>
        </div>
    </a>

    <!-- Navigasi -->
    <nav class="no-scrollbar flex-1 space-y-6 overflow-y-auto overflow-x-hidden p-4 text-sm">
        @foreach ($menu as $group)
            <div>
                <p x-show="sidebarOpen" class="mb-2 whitespace-nowrap px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                    {{ $group['title'] }}
                </p>
                <div x-show="!sidebarOpen" class="mx-auto mb-2 hidden h-px w-8 bg-gray-200 lg:block dark:bg-gray-700"></div>

                <ul class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php($active = request()->routeIs($item['active'] ?? $item['route']))
                        <li>
                            <a href="{{ route($item['route']) }}"
                               title="{{ $item['label'] }}"
                               @class([
                                   'flex items-center gap-3 whitespace-nowrap rounded-xl px-3 py-2.5 font-medium transition-all duration-150',
                                   'bg-primary-500 text-white shadow-md shadow-primary-500/25' => $active,
                                   'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/60 dark:hover:text-white' => ! $active,
                               ])
                               :class="!sidebarOpen && 'lg:justify-center'">
                                <x-icon :name="$item['icon'] ?? 'squares'" class="h-5 w-5 shrink-0" />
                                <span x-show="sidebarOpen" class="truncate">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <!-- Kartu user di bawah -->
    <div class="shrink-0 border-t border-gray-100 p-4 dark:border-gray-700/70">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-gray-100 dark:hover:bg-gray-700/60" title="Profil Saya">
            <span class="avatar">{{ $user->initials }}</span>
            <div x-show="sidebarOpen" class="min-w-0">
                <p class="truncate text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->getRoleNames()->first() ?? 'Tanpa role' }}</p>
            </div>
        </a>
    </div>
</aside>
