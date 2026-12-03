{{--
    Daftar checkbox permission per modul, lengkap dengan "pilih semua".
    Variabel:
      $permissionGroups  Collection<modul, Collection<Permission>>
      $selected          list<string> permission yang tercentang
      $assignable        (opsional) list<string> yang boleh diubah user; sisanya dikunci
      $name              (opsional) nama input, default "permissions"
--}}
@php
    $inputName = $name ?? 'permissions';
    $assignable ??= null;
@endphp

@if ($permissionGroups->isEmpty())
    <p class="text-xs text-gray-400">Belum ada permission.</p>
@else
    <div x-data="{
            filter: '',
            toggleGroup(group, checked) {
                group.querySelectorAll('input[type=checkbox][data-permission]:not(:disabled)').forEach(el => el.checked = checked);
            },
            toggleAll(checked) {
                $root.querySelectorAll('input[type=checkbox][data-permission]:not(:disabled)').forEach(el => el.checked = checked);
            },
         }" class="space-y-3">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative sm:w-64">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                <input type="search" x-model="filter" placeholder="Saring modul..." class="form-input py-2 pl-9 text-xs" @keydown.enter.prevent>
            </div>
            <div class="flex gap-2">
                <button type="button" @click="toggleAll(true)" class="btn-secondary btn-sm">Pilih semua</button>
                <button type="button" @click="toggleAll(false)" class="btn-secondary btn-sm">Kosongkan</button>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            @foreach ($permissionGroups as $module => $permissions)
                <div x-ref="group-{{ $loop->index }}"
                     x-show="filter === '' || @js($module).includes(filter.toLowerCase())"
                     class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ $module }}</p>
                        <div class="flex gap-2 text-[11px] font-semibold">
                            <button type="button" @click="toggleGroup($refs['group-{{ $loop->index }}'], true)" class="text-primary-600 hover:underline dark:text-primary-400">Semua</button>
                            <span class="text-gray-300 dark:text-gray-600">|</span>
                            <button type="button" @click="toggleGroup($refs['group-{{ $loop->index }}'], false)" class="text-gray-500 hover:underline dark:text-gray-400">Tidak</button>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-x-5 gap-y-2.5">
                        @foreach ($permissions as $permission)
                            @php
                                $locked = $assignable !== null && ! in_array($permission->name, $assignable, true);
                                $checked = in_array($permission->name, $selected, true);
                            @endphp
                            <label @class(['inline-flex items-center gap-2 text-sm', 'cursor-pointer text-gray-700 dark:text-gray-200' => ! $locked, 'cursor-not-allowed text-gray-400 dark:text-gray-500' => $locked])
                                   @if ($locked) title="Kamu tidak memiliki permission ini, jadi tidak bisa mengubahnya" @endif>
                                <input type="checkbox" name="{{ $inputName }}[]" value="{{ $permission->name }}" data-permission
                                       @checked($checked) @disabled($locked) class="form-checkbox">
                                <span>{{ \App\Support\PermissionCatalog::actionOf($permission->name) }}</span>
                                @if ($locked)
                                    <x-icon name="lock" class="h-3 w-3" />
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
