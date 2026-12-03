@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="space-y-6" x-data="{ deleteOpen: false, deleteUrl: '', deleteName: '' }">
        <x-page-header title="Users" description="Kelola akun pengguna beserta role dan hak aksesnya.">
            @can('user.create')
                <a href="{{ route('admin.users.create') }}" class="btn-primary">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah User
                </a>
            @endcan
        </x-page-header>

        <div class="card overflow-hidden">
            <!-- Filter -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="card-header">
                <div class="flex flex-1 flex-col gap-3 sm:flex-row">
                    <div class="relative w-full sm:max-w-xs">
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau email..." autocomplete="off"
                               x-init="if ($el.value) { $el.focus(); $el.setSelectionRange($el.value.length, $el.value.length) }"
                               @input.debounce.500ms="$el.form.requestSubmit()"
                               class="form-input pl-9">
                    </div>
                    <select name="role" onchange="this.form.requestSubmit()" class="form-input sm:w-48">
                        <option value="">Semua role</option>
                        @foreach ($roles as $roleName)
                            <option value="{{ $roleName }}" @selected($role === $roleName)>{{ $roleName }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($search !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100">Reset filter</a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="avatar">{{ $user->initials }}</span>
                                        <div class="min-w-0">
                                            <p class="flex items-center gap-2 truncate font-semibold text-gray-800 dark:text-gray-100">
                                                {{ $user->name }}
                                                @if ($user->is(auth()->user()))
                                                    <span class="badge-success">Kamu</span>
                                                @endif
                                            </p>
                                            <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($user->roles as $userRole)
                                            <span class="{{ $userRole->name === config('admin.super_admin_role') ? 'badge-violet' : 'badge-primary' }}">{{ $userRole->name }}</span>
                                        @empty
                                            <span class="text-xs text-gray-400">-</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    <p>{{ $user->created_at?->format('d M Y') }}</p>
                                    @if ($user->creator)
                                        <p class="text-xs text-gray-400">oleh {{ $user->creator->name }}</p>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        @can('user.edit')
                                            @if (! $user->isSuperAdmin() || auth()->user()->isSuperAdmin())
                                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-soft-warning">
                                                    <x-icon name="pencil" class="h-3.5 w-3.5" /> Edit
                                                </a>
                                            @endif
                                        @endcan
                                        @can('user.delete')
                                            @if (! $user->is(auth()->user()) && (! $user->isSuperAdmin() || auth()->user()->isSuperAdmin()))
                                                <button type="button" class="btn-soft-danger"
                                                        @click="deleteOpen = true; deleteUrl = @js(route('admin.users.destroy', $user)); deleteName = @js($user->name)">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" /> Hapus
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state icon="users"
                                                   :title="$search !== '' || $role !== '' ? 'Tidak ada user yang cocok' : 'Belum ada user'"
                                                   :description="$search !== '' || $role !== '' ? 'Coba ubah kata kunci atau filter role.' : null" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-gray-100 px-5 py-3 dark:border-gray-700/70">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <x-delete-modal />
    </div>
@endsection
