{{--
    Tab di dalam halaman. Tab aktif disimpan di hash URL (#nama-tab) sehingga
    bisa di-bookmark dan tetap terpilih setelah reload.

    <x-tabs :tabs="['profil' => 'Profil', 'keamanan' => 'Keamanan']">
        <x-tab name="profil">...</x-tab>
        <x-tab name="keamanan">...</x-tab>
    </x-tabs>

    Nilai tabs boleh berupa string label, atau array ['label' => ..., 'icon' => ...].
    Atribut active="nama" memaksa tab tertentu terbuka (misalnya saat ada error validasi).
--}}
@props(['tabs', 'active' => null])

@php
    $tabs = collect($tabs)->map(fn ($tab) => is_array($tab) ? $tab : ['label' => $tab]);
    $keys = $tabs->keys()->values();
    $initial = $active && $keys->contains($active) ? $active : $keys->first();
@endphp

<div x-data="{
        keys: @js($keys),
        active: @js($initial),
        init() {
            if (! @js((bool) $active)) this.syncFromHash();
        },
        syncFromHash() {
            const fromHash = window.location.hash.slice(1);
            if (this.keys.includes(fromHash)) this.active = fromHash;
        },
        select(key) {
            this.active = key;
            history.replaceState(null, '', '#' + key);
        },
        move(step) {
            const index = (this.keys.indexOf(this.active) + step + this.keys.length) % this.keys.length;
            this.select(this.keys[index]);
            this.$nextTick(() => this.$refs['tab-' + this.active]?.focus());
        },
     }"
     @hashchange.window="syncFromHash()"
     {{ $attributes }}>

    <div class="no-scrollbar -mb-px flex gap-1 overflow-x-auto border-b border-gray-200 dark:border-gray-700" role="tablist"
         @keydown.arrow-right.prevent="move(1)" @keydown.arrow-left.prevent="move(-1)">
        @foreach ($tabs as $key => $tab)
            <button type="button" role="tab"
                    x-ref="tab-{{ $key }}"
                    @click="select(@js($key))"
                    :aria-selected="active === @js($key)"
                    :tabindex="active === @js($key) ? 0 : -1"
                    class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition-colors focus:outline-none focus-visible:bg-gray-100 dark:focus-visible:bg-gray-700"
                    :class="active === @js($key)
                        ? 'border-primary-500 text-primary-600 dark:text-primary-400'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'">
                @isset($tab['icon'])
                    <x-icon :name="$tab['icon']" class="h-4 w-4" />
                @endisset
                {{ $tab['label'] }}
                @isset($tab['badge'])
                    <span class="badge-gray">{{ $tab['badge'] }}</span>
                @endisset
            </button>
        @endforeach
    </div>

    <div class="pt-6">
        {{ $slot }}
    </div>
</div>
