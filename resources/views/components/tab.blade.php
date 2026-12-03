{{-- Panel isi untuk satu tab. Dipakai di dalam <x-tabs>. --}}
@props(['name'])

<div x-show="active === @js($name)" x-cloak role="tabpanel" {{ $attributes }}>
    {{ $slot }}
</div>
