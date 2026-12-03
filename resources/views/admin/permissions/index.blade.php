@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
    @php
        $failedMode = old('_mode');
    @endphp

    <div class="space-y-6"
         x-data="{
             formOpen: {{ $errors->any() && in_array($failedMode, ['create', 'edit']) ? 'true' : 'false' }},
             moduleOpen: {{ $errors->any() && $failedMode === 'module' ? 'true' : 'false' }},
             mode: @js(in_array($failedMode, ['create', 'edit']) ? $failedMode : 'create'),
             editId: @js(old('_id', '')),
             name: @js($failedMode === 'module' ? '' : old('name', '')),
             moduleName: @js(old('module', '')),
             updateUrl: @js(route('admin.permissions.update', '__ID__')),
             storeUrl: @js(route('admin.permissions.store')),
             deleteOpen: false,
             deleteUrl: '',
             deleteName: '',
             openCreate() { this.mode = 'create'; this.editId = ''; this.name = ''; this.formOpen = true; this.$nextTick(() => this.$refs.nameInput.focus()); },
             openEdit(id, name) { this.mode = 'edit'; this.editId = id; this.name = name; this.formOpen = true; this.$nextTick(() => this.$refs.nameInput.focus()); },
             openModule() { this.moduleOpen = true; this.$nextTick(() => this.$refs.moduleInput.focus()); },
         }">

        <x-page-header title="Permissions" description="Hak akses granular dengan format modul.aksi, contoh product.view.">
            @can('permission.create')
                <button type="button" @click="openModule()" class="btn-secondary">
                    <x-icon name="squares" class="h-4 w-4" /> Buat Modul CRUD
                </button>
                <button type="button" @click="openCreate()" class="btn-primary">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah Permission
                </button>
            @endcan
        </x-page-header>

        <div class="card overflow-hidden">
            <form method="GET" action="{{ route('admin.permissions.index') }}" class="card-header">
                <div class="flex flex-1 flex-col gap-3 sm:flex-row">
                    <div class="relative w-full sm:max-w-xs">
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input type="search" name="search" value="{{ $search }}" placeholder="Cari permission..." autocomplete="off"
                               x-init="if ($el.value) { $el.focus(); $el.setSelectionRange($el.value.length, $el.value.length) }"
                               @input.debounce.500ms="$el.form.requestSubmit()"
                               class="form-input pl-9">
                    </div>
                    <select name="module" onchange="this.form.requestSubmit()" class="form-input sm:w-48">
                        <option value="">Semua modul</option>
                        @foreach ($modules as $moduleOption)
                            <option value="{{ $moduleOption }}" @selected($module === $moduleOption)>{{ $moduleOption }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($search !== '' || $module !== '')
                    <a href="{{ route('admin.permissions.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100">Reset filter</a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Modul</th>
                            <th>Dipakai</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                            @php($isSystem = in_array($permission->name, $systemPermissions, true))
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $permission->name }}</span>
                                        @if ($isSystem)
                                            <span class="badge-gray" title="Dipakai di kode aplikasi (config/admin.php)"><x-icon name="lock" class="h-3 w-3" /> Sistem</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.permissions.index', ['module' => \App\Support\PermissionCatalog::moduleOf($permission->name)]) }}" class="badge-primary hover:underline">
                                        {{ \App\Support\PermissionCatalog::moduleOf($permission->name) }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                                    {{ $permission->roles_count }} role · {{ $permission->users_count }} user
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($isSystem)
                                            <span class="inline-flex items-center gap-1 text-xs text-gray-400"><x-icon name="lock" class="h-3.5 w-3.5" /> Terkunci</span>
                                        @else
                                            @can('permission.edit')
                                                <button type="button" class="btn-soft-warning" @click="openEdit({{ $permission->id }}, @js($permission->name))">
                                                    <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                                </button>
                                            @endcan
                                            @can('permission.delete')
                                                <button type="button" class="btn-soft-danger"
                                                        @click="deleteOpen = true; deleteUrl = @js(route('admin.permissions.destroy', $permission)); deleteName = @js($permission->name)">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" /> Hapus
                                                </button>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state icon="shield" :title="$search !== '' || $module !== '' ? 'Tidak ada permission yang cocok' : 'Belum ada permission'" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($permissions->hasPages())
                <div class="border-t border-gray-100 px-5 py-3 dark:border-gray-700/70">
                    {{ $permissions->links() }}
                </div>
            @endif
        </div>

        <!-- Modal tambah / edit permission -->
        <template x-teleport="body">
            <div x-show="formOpen" x-cloak @keydown.escape.window="formOpen = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div x-show="formOpen" x-transition.opacity @click="formOpen = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

                <div x-show="formOpen" x-transition
                     class="relative w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100" x-text="mode === 'edit' ? 'Edit Permission' : 'Tambah Permission'"></h3>

                    <form method="POST" :action="mode === 'edit' ? updateUrl.replace('__ID__', editId) : storeUrl" class="mt-4">
                        @csrf
                        <input type="hidden" name="_method" value="PUT" :disabled="mode !== 'edit'">
                        <input type="hidden" name="_mode" :value="mode">
                        <input type="hidden" name="_id" :value="editId">

                        <label for="permission_name" class="form-label">Nama Permission</label>
                        <input id="permission_name" x-ref="nameInput" type="text" name="name" x-model="name" required
                               placeholder="contoh: product.view" class="form-input font-mono">
                        @if (in_array($failedMode, ['create', 'edit']))
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        @endif

                        <p class="mt-3 text-xs text-amber-600 dark:text-amber-400" x-show="mode === 'edit'">
                            Jika nama ini dipakai di kode (<span class="font-mono">permission:...</span> atau <span class="font-mono">@@can</span>), ubah juga di kodenya.
                        </p>

                        <div class="mt-6 flex items-center gap-3">
                            <button type="button" @click="formOpen = false" class="btn-secondary w-1/2">Batal</button>
                            <button type="submit" class="btn-primary w-1/2">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Modal buat modul CRUD -->
        <template x-teleport="body">
            <div x-show="moduleOpen" x-cloak @keydown.escape.window="moduleOpen = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div x-show="moduleOpen" x-transition.opacity @click="moduleOpen = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

                <div x-show="moduleOpen" x-transition
                     class="relative w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Buat Modul CRUD</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Buat beberapa permission sekaligus untuk modul baru.</p>

                    <form method="POST" action="{{ route('admin.permissions.module') }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="_mode" value="module">

                        <div>
                            <label for="module_name" class="form-label">Nama Modul</label>
                            <input id="module_name" x-ref="moduleInput" type="text" name="module" x-model="moduleName" required
                                   placeholder="contoh: product, pendaftar, berita" class="form-input font-mono">
                            @error('module') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <p class="form-label">Aksi</p>
                            <div class="flex flex-wrap gap-x-5 gap-y-2">
                                @foreach ($crudActions as $action)
                                    <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
                                        <input type="checkbox" name="actions[]" value="{{ $action }}" class="form-checkbox"
                                               @checked($failedMode !== 'module' || in_array($action, old('actions', []), true))>
                                        {{ $action }}
                                    </label>
                                @endforeach
                            </div>
                            @error('actions') <p class="form-error">{{ $message }}</p> @enderror
                            @error('actions.*') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="rounded-xl bg-gray-50 p-3 text-xs text-gray-500 dark:bg-gray-900/50 dark:text-gray-400">
                            Hasil: <span class="font-mono text-gray-700 dark:text-gray-200" x-text="(moduleName || 'modul') + '.view, ' + (moduleName || 'modul') + '.create, ...'"></span>
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <button type="button" @click="moduleOpen = false" class="btn-secondary w-1/2">Batal</button>
                            <button type="submit" class="btn-primary w-1/2">Buat Permission</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <x-delete-modal>
            <p class="mt-2 text-xs font-medium text-amber-600 dark:text-amber-400">Permission ini juga akan dicabut dari semua role dan user.</p>
        </x-delete-modal>
    </div>
@endsection
