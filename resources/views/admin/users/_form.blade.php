@php
    $isEdit = isset($user) && $user?->exists;

    $selectedRoles = session()->hasOldInput()
        ? old('roles', [])
        : ($isEdit ? $user->roles->pluck('name')->all() : []);

    $selectedPermissions = session()->hasOldInput()
        ? old('permissions', [])
        : ($isEdit ? $user->getDirectPermissions()->pluck('name')->all() : []);

    $accessErrors = $errors->has('roles.*') || $errors->has('permissions.*');
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card lg:col-span-2">
        <div class="card-body">
            <x-tabs :active="$accessErrors ? 'akses' : null" :tabs="[
                'akun' => ['label' => 'Data Akun', 'icon' => 'user'],
                'akses' => ['label' => 'Role & Akses', 'icon' => 'shield'],
            ]">
                <x-tab name="akun">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">Nama</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" required autofocus class="form-input">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user?->email) }}" required class="form-input">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="form-label">Password</label>
                            <div class="relative">
                                <input id="password" :type="show ? 'text' : 'password'" name="password" autocomplete="new-password" @required(! $isEdit) class="form-input pr-16">
                                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100" x-text="show ? 'Sembunyi' : 'Lihat'"></button>
                            </div>
                            @if ($isEdit)
                                <p class="form-hint">Kosongkan jika tidak ingin mengganti password.</p>
                            @endif
                            @error('password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" @required(! $isEdit) class="form-input">
                        </div>
                    </div>
                </x-tab>

                <x-tab name="akses">
                    <!-- Role -->
                    <div>
                        <p class="form-label">Role</p>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @forelse ($roles as $role)
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 p-3.5 transition hover:border-primary-300 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50/60 dark:border-gray-700 dark:hover:border-primary-500/50 dark:has-[:checked]:bg-primary-500/10">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked(in_array($role->name, $selectedRoles)) class="form-checkbox mt-0.5">
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $role->name }}</span>
                                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                                            @if ($role->name === config('admin.super_admin_role'))
                                                Semua akses
                                            @else
                                                {{ $role->permissions->count() }} permission
                                            @endif
                                        </span>
                                    </span>
                                </label>
                            @empty
                                <p class="text-xs text-gray-400">Belum ada role yang bisa kamu berikan.</p>
                            @endforelse
                        </div>
                        @error('roles.*') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Permission langsung -->
                    <div class="mt-8">
                        <p class="form-label">Permission Langsung <span class="font-normal text-gray-400">(tambahan di luar role, opsional)</span></p>
                        @include('admin.partials.permission-matrix', [
                            'permissionGroups' => $permissionGroups,
                            'selected' => $selectedPermissions,
                        ])
                        @error('permissions.*') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </x-tab>
            </x-tabs>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-5 py-4 sm:px-6 dark:border-gray-700/70">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </div>

    <!-- Panel info -->
    <div class="space-y-6">
        @if ($isEdit)
            <div class="card card-body">
                <div class="flex items-center gap-3">
                    <span class="avatar h-12 w-12 text-sm">{{ $user->initials }}</span>
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>
                <dl class="mt-5 space-y-3 text-xs">
                    <div class="flex justify-between gap-3">
                        <dt class="text-gray-500 dark:text-gray-400">Dibuat</dt>
                        <dd class="text-right font-medium text-gray-700 dark:text-gray-200">{{ $user->created_at?->format('d M Y H:i') }}@if ($user->creator)<br><span class="text-gray-400">oleh {{ $user->creator->name }}</span>@endif</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-gray-500 dark:text-gray-400">Diperbarui</dt>
                        <dd class="text-right font-medium text-gray-700 dark:text-gray-200">{{ $user->updated_at?->format('d M Y H:i') }}@if ($user->updater)<br><span class="text-gray-400">oleh {{ $user->updater->name }}</span>@endif</dd>
                    </div>
                </dl>
            </div>

            <div class="card card-body">
                <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">Akses Efektif</h3>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Gabungan permission dari role dan permission langsung (sebelum disimpan).</p>
                @if ($user->isSuperAdmin())
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">Super Admin memiliki semua akses.</p>
                @else
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @forelse ($effectivePermissions as $permission)
                            <span class="badge-gray font-mono">{{ $permission }}</span>
                        @empty
                            <span class="text-xs text-gray-400">Belum ada permission.</span>
                        @endforelse
                    </div>
                @endif
            </div>
        @else
            <div class="card card-body">
                <div class="flex gap-3">
                    <x-icon name="info" class="h-5 w-5 shrink-0 text-primary-500" />
                    <div class="space-y-2 text-xs text-gray-500 dark:text-gray-400">
                        <p>Akun yang dibuat admin langsung terverifikasi dan bisa login.</p>
                        <p>Atur akses lewat <span class="font-semibold text-gray-700 dark:text-gray-200">Role</span>. Gunakan permission langsung hanya untuk pengecualian per orang.</p>
                        <p>Kamu hanya bisa memberikan role dan permission yang kamu miliki sendiri.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
