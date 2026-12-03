@extends('layouts.app')

@section('title', 'Roles')

@section('content')
    <div class="space-y-6" x-data="{ deleteOpen: false, deleteUrl: '', deleteName: '', deleteUsers: 0 }">
        <x-page-header title="Roles" description="Kelompokkan permission menjadi role, lalu berikan role ke user.">
            @can('role.create')
                <a href="{{ route('admin.roles.create') }}" class="btn-primary">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah Role
                </a>
            @endcan
        </x-page-header>

        <div class="card overflow-hidden">
            <form method="GET" action="{{ route('admin.roles.index') }}" class="card-header">
                <div class="relative w-full sm:max-w-xs">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari role..." autocomplete="off"
                           x-init="if ($el.value) { $el.focus(); $el.setSelectionRange($el.value.length, $el.value.length) }"
                           @input.debounce.500ms="$el.form.requestSubmit()"
                           class="form-input pl-9">
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Permission</th>
                            <th>User</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            @php($isSuperAdmin = $role->name === $superAdminRole)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div @class([
                                            'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl',
                                            'bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300' => $isSuperAdmin,
                                            'bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300' => ! $isSuperAdmin,
                                        ])>
                                            <x-icon :name="$isSuperAdmin ? 'key' : 'badge'" class="h-5 w-5" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $role->name }}</p>
                                            @if ($isSuperAdmin)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Role sistem, otomatis punya semua akses</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($isSuperAdmin)
                                        <span class="badge-violet">Semua akses</span>
                                    @else
                                        <div class="flex items-center gap-3">
                                            <div class="h-1.5 w-24 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
                                                <div class="h-full rounded-full bg-primary-500" style="width: {{ $totalPermissions > 0 ? round($role->permissions_count / $totalPermissions * 100) : 0 }}%"></div>
                                            </div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $role->permissions_count }} / {{ $totalPermissions }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @can('user.view')
                                        <a href="{{ route('admin.users.index', ['role' => $role->name]) }}" class="badge-gray hover:bg-gray-200 dark:hover:bg-gray-600">
                                            <x-icon name="users" class="h-3.5 w-3.5" /> {{ $role->users_count }} user
                                        </a>
                                    @else
                                        <span class="badge-gray">{{ $role->users_count }} user</span>
                                    @endcan
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($isSuperAdmin)
                                            <span class="inline-flex items-center gap-1 text-xs text-gray-400"><x-icon name="lock" class="h-3.5 w-3.5" /> Terkunci</span>
                                        @else
                                            @can('role.edit')
                                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn-soft-warning">
                                                    <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                                </a>
                                            @endcan
                                            @can('role.delete')
                                                <button type="button" class="btn-soft-danger"
                                                        @click="deleteOpen = true; deleteUrl = @js(route('admin.roles.destroy', $role)); deleteName = @js($role->name); deleteUsers = {{ $role->users_count }}">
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
                                    <x-empty-state icon="badge" :title="$search !== '' ? 'Tidak ada role yang cocok' : 'Belum ada role'" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($roles->hasPages())
                <div class="border-t border-gray-100 px-5 py-3 dark:border-gray-700/70">
                    {{ $roles->links() }}
                </div>
            @endif
        </div>

        <x-delete-modal>
            <p x-show="deleteUsers > 0" class="mt-2 text-xs font-medium text-amber-600 dark:text-amber-400">
                Role ini sedang dipakai <span x-text="deleteUsers"></span> user. Mereka akan kehilangan akses dari role ini.
            </p>
        </x-delete-modal>
    </div>
@endsection
