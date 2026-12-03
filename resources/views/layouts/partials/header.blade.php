@php($user = auth()->user())

<header class="sticky top-0 z-20 shrink-0 border-b border-gray-200 bg-white transition-colors duration-200 dark:border-gray-700/70 dark:bg-gray-800"
        x-data="{ logoutModalOpen: false, profileOpen: false }">
    <div class="flex h-[72px] items-center justify-between gap-4 px-4 sm:px-6">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button" @click="sidebarOpen = !sidebarOpen" class="btn-icon" title="Buka/tutup sidebar">
                <x-icon name="menu" class="h-6 w-6" />
            </button>
            <div class="min-w-0">
                <h1 class="truncate text-base font-bold text-gray-800 dark:text-gray-100">{{ $pageTitle ?? 'Dashboard' }}</h1>
                <p class="hidden truncate text-xs text-gray-500 sm:block dark:text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="toggleTheme()" class="btn-icon" :title="darkMode ? 'Mode terang' : 'Mode gelap'">
                <x-icon name="sun" class="h-5 w-5 text-amber-400" x-show="darkMode" x-cloak />
                <x-icon name="moon" class="h-5 w-5" x-show="!darkMode" />
            </button>

            <!-- Dropdown profil -->
            <div class="relative" @click.outside="profileOpen = false" @keydown.escape.window="profileOpen = false">
                <button type="button" @click="profileOpen = !profileOpen"
                        class="flex items-center gap-2 rounded-xl p-1 pr-2 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 dark:hover:bg-gray-700"
                        :aria-expanded="profileOpen" aria-haspopup="true">
                    <span class="avatar">{{ $user->initials }}</span>
                    <span class="hidden text-left sm:block">
                        <span class="block max-w-[10rem] truncate text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $user->name }}</span>
                        <span class="block max-w-[10rem] truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->getRoleNames()->first() ?? 'Tanpa role' }}</span>
                    </span>
                    <x-icon name="chevron-down" class="hidden h-4 w-4 text-gray-400 sm:block" />
                </button>

                <div x-show="profileOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-60 origin-top-right overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="border-b border-gray-100 px-4 py-3 dark:border-gray-700">
                        <p class="truncate text-sm font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                    </div>
                    <div class="p-1.5">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <x-icon name="user" class="h-4 w-4" /> Profil Saya
                        </a>
                        <button type="button" @click="profileOpen = false; logoutModalOpen = true" class="dropdown-item text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                            <x-icon name="logout" class="h-4 w-4" /> Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal konfirmasi logout -->
    <x-confirm-modal show="logoutModalOpen" title="Konfirmasi Logout" icon="logout">
        Apakah kamu yakin ingin keluar dari <span class="font-semibold text-gray-700 dark:text-gray-200">{{ config('admin.brand.name') }}</span>?

        <x-slot:actions>
            <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                @csrf
                <button type="submit" class="btn-danger w-full">Ya, Logout</button>
            </form>
        </x-slot:actions>
    </x-confirm-modal>
</header>
