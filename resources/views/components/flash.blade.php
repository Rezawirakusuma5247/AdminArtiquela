{{--
    Notifikasi toast di pojok kanan atas. Sudah dipasang di layout, jadi cukup
    redirect dengan ->with('success', '...') atau ->with('error', '...').
--}}
@php
    $messages = collect([
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
    ])->filter();

    $styles = [
        'success' => ['icon' => 'check-circle', 'class' => 'border-emerald-200 text-emerald-700 dark:border-emerald-500/30 dark:text-emerald-300', 'iconClass' => 'text-emerald-500'],
        'error' => ['icon' => 'alert', 'class' => 'border-red-200 text-red-700 dark:border-red-500/30 dark:text-red-300', 'iconClass' => 'text-red-500'],
        'warning' => ['icon' => 'info', 'class' => 'border-amber-200 text-amber-700 dark:border-amber-500/30 dark:text-amber-300', 'iconClass' => 'text-amber-500'],
    ];
@endphp

@if ($messages->isNotEmpty())
    <div class="pointer-events-none fixed right-4 top-4 z-[70] flex w-full max-w-sm flex-col gap-3">
        @foreach ($messages as $type => $message)
            <div x-data="{ show: false }"
                 x-init="$nextTick(() => show = true); setTimeout(() => show = false, {{ $type === 'success' ? 4000 : 7000 }})"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-x-4 opacity-0"
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 role="status"
                 class="pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-4 text-sm shadow-lg dark:bg-gray-800 {{ $styles[$type]['class'] }}">
                <x-icon :name="$styles[$type]['icon']" class="mt-0.5 h-5 w-5 shrink-0 {{ $styles[$type]['iconClass'] }}" />
                <p class="flex-1 font-medium">{{ $message }}</p>
                <button type="button" @click="show = false" class="shrink-0 opacity-60 hover:opacity-100" title="Tutup">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endforeach
    </div>
@endif
