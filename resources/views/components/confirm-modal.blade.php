{{--
    Modal konfirmasi generik berbasis Alpine.
    show   : nama variabel Alpine (boolean) yang mengontrol modal
    tone   : danger | primary
    actions: slot tombol aksi utama (tombol Batal sudah disediakan)
--}}
@props(['show', 'title', 'icon' => 'alert', 'tone' => 'danger'])

@php
    $iconWrap = $tone === 'danger'
        ? 'bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-400'
        : 'bg-primary-100 text-primary-600 dark:bg-primary-500/15 dark:text-primary-400';
@endphp

<template x-teleport="body">
    <div x-show="{{ $show }}" x-cloak
         @keydown.escape.window="{{ $show }} = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog" aria-modal="true">

        <div x-show="{{ $show }}" x-transition.opacity @click="{{ $show }} = false"
             class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="{{ $show }}"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-sm rounded-2xl border border-gray-100 bg-white p-6 shadow-2xl dark:border-gray-700 dark:bg-gray-800">

            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full {{ $iconWrap }}">
                <x-icon :name="$icon" class="h-6 w-6" />
            </div>

            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $title }}</h3>
                <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $slot }}</div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="button" @click="{{ $show }} = false" class="btn-secondary w-1/2">Batal</button>
                {{ $actions ?? '' }}
            </div>
        </div>
    </div>
</template>
