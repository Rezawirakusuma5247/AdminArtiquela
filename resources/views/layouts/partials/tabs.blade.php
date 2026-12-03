{{--
    Bar tab halaman. Logika ada di resources/js/page-tabs.js.
    Klik kanan tab untuk menu (refresh / tutup lainnya / tutup semua),
    klik tengah (scroll-click) untuk menutup tab.
--}}
@php
    $homeUrl = route('dashboard');
    $tabsConfig = [
        'storageKey' => 'page-tabs:'.auth()->id(),
        'max' => (int) config('admin.tabs.max', 12),
        'home' => ['key' => parse_url($homeUrl, PHP_URL_PATH) ?: '/', 'url' => $homeUrl, 'title' => 'Dashboard'],
        'current' => ['key' => parse_url(request()->url(), PHP_URL_PATH) ?: '/', 'url' => request()->fullUrl(), 'title' => $pageTitle],
    ];
@endphp

<div x-data="pageTabs(@js($tabsConfig))"
     @keydown.escape.window="menu.open = false"
     @scroll.window="menu.open = false"
     class="relative flex items-center gap-1 border-b border-gray-200 bg-white px-2 dark:border-gray-700 dark:bg-gray-800">

    <button type="button" @click="scroll(-1)" title="Geser kiri"
            class="hidden shrink-0 rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700 sm:block dark:hover:bg-gray-700 dark:hover:text-gray-200">
        <x-icon name="chevron-left" class="h-4 w-4" />
    </button>

    <nav x-ref="strip" class="no-scrollbar flex min-w-0 flex-1 items-end gap-1 overflow-x-auto pt-2" aria-label="Tab halaman">
        <template x-for="tab in tabs" :key="tab.key">
            <div :data-active="isActive(tab)"
                 @contextmenu.prevent="openMenu($event, tab.key)"
                 @auxclick.prevent="if ($event.button === 1) close(tab.key)"
                 class="group relative flex max-w-[14rem] shrink-0 items-center rounded-t-lg border border-b-0 text-xs font-medium transition-colors"
                 :class="isActive(tab)
                    ? 'border-gray-200 bg-gray-50 text-primary-600 dark:border-gray-700 dark:bg-gray-900 dark:text-primary-400'
                    : 'border-transparent text-gray-500 hover:bg-gray-100 hover:text-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-100'">

                <span x-show="isActive(tab)" class="absolute inset-x-2 top-0 h-0.5 rounded-full bg-primary-500"></span>

                <a :href="tab.url" :title="tab.title" class="flex min-w-0 items-center gap-1.5 py-2 pl-3" :class="isPinned(tab) ? 'pr-3' : 'pr-1'">
                    <template x-if="isPinned(tab)">
                        <x-icon name="home" class="h-3.5 w-3.5 shrink-0" />
                    </template>
                    <span class="truncate" x-text="tab.title"></span>
                </a>

                <button type="button" x-show="!isPinned(tab)" @click="close(tab.key)" title="Tutup tab"
                        class="mr-1.5 rounded p-0.5 text-gray-400 opacity-60 hover:bg-gray-200 hover:text-gray-700 group-hover:opacity-100 dark:hover:bg-gray-600 dark:hover:text-gray-100"
                        :class="isActive(tab) && 'opacity-100'">
                    <x-icon name="x" class="h-3 w-3" stroke-width="2.5" />
                </button>
            </div>
        </template>
    </nav>

    <button type="button" @click="scroll(1)" title="Geser kanan"
            class="hidden shrink-0 rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700 sm:block dark:hover:bg-gray-700 dark:hover:text-gray-200">
        <x-icon name="chevron-right" class="h-4 w-4" />
    </button>

    <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
        <button type="button" @click="open = !open" title="Kelola tab"
                class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-700 dark:hover:text-gray-200">
            <x-icon name="chevron-down" class="h-4 w-4" />
        </button>
        <div x-show="open" x-cloak x-transition.origin.top.right
             class="absolute right-0 z-50 mt-1 w-48 overflow-hidden rounded-xl border border-gray-200 bg-white p-1 text-sm shadow-lg dark:border-gray-700 dark:bg-gray-800">
            <button type="button" @click="refresh(current.key)" class="dropdown-item"><x-icon name="refresh" class="h-4 w-4" /> Muat ulang tab</button>
            <button type="button" @click="close(current.key)" class="dropdown-item" x-show="!isPinned(current)"><x-icon name="x" class="h-4 w-4" /> Tutup tab ini</button>
            <button type="button" @click="closeOthers(current.key)" class="dropdown-item"><x-icon name="squares" class="h-4 w-4" /> Tutup tab lain</button>
            <button type="button" @click="closeAll()" class="dropdown-item text-red-600 dark:text-red-400"><x-icon name="trash" class="h-4 w-4" /> Tutup semua</button>
        </div>
    </div>

    {{-- Menu klik kanan --}}
    <div x-show="menu.open" x-cloak
         @click.outside="menu.open = false"
         @click="menu.open = false"
         :style="`left: ${menu.x}px; top: ${menu.y}px`"
         class="fixed z-50 w-[200px] overflow-hidden rounded-xl border border-gray-200 bg-white p-1 text-sm shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <button type="button" @click="refresh(menu.key)" class="dropdown-item"><x-icon name="refresh" class="h-4 w-4" /> Muat ulang</button>
        <button type="button" @click="close(menu.key)" class="dropdown-item" x-show="menu.key !== home.key"><x-icon name="x" class="h-4 w-4" /> Tutup</button>
        <button type="button" @click="closeOthers(menu.key)" class="dropdown-item"><x-icon name="squares" class="h-4 w-4" /> Tutup tab lain</button>
        <button type="button" @click="closeRight(menu.key)" class="dropdown-item"><x-icon name="chevron-right" class="h-4 w-4" /> Tutup tab di kanan</button>
        <button type="button" @click="closeAll()" class="dropdown-item text-red-600 dark:text-red-400"><x-icon name="trash" class="h-4 w-4" /> Tutup semua</button>
    </div>
</div>
