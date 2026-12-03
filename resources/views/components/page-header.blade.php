{{--
    Judul halaman + deskripsi + slot aksi di kanan.
    <x-page-header title="Users" description="...">
        <a href="..." class="btn-primary">Tambah</a>
    </x-page-header>
--}}
@props(['title', 'description' => null, 'back' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex min-w-0 items-start gap-3">
        @if ($back)
            <a href="{{ $back }}" class="btn-icon mt-0.5 border border-gray-200 dark:border-gray-700" title="Kembali">
                <x-icon name="chevron-left" class="h-4 w-4" />
            </a>
        @endif
        <div class="min-w-0">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $title }}</h2>
            @if ($description)
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
            @endif
        </div>
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
