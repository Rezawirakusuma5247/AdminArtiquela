@php
    $isEdit = isset($role) && $role?->exists;

    $selectedPermissions = session()->hasOldInput()
        ? old('permissions', [])
        : ($isEdit ? $role->permissions->pluck('name')->all() : []);
@endphp

<div class="card">
    <div class="card-body space-y-8">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="form-label">Nama Role</label>
                <input id="name" type="text" name="name" value="{{ old('name', $role?->name) }}" required autofocus
                       placeholder="contoh: Operator, Kasir, Panitia SPMB" class="form-input">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            @if ($isEdit)
                <div class="flex items-end">
                    <p class="flex items-center gap-2 rounded-xl bg-gray-50 px-3.5 py-2.5 text-xs text-gray-600 dark:bg-gray-900/50 dark:text-gray-300">
                        <x-icon name="users" class="h-4 w-4" />
                        Dipakai oleh <span class="font-semibold">{{ $role->users_count }} user</span>. Perubahan langsung berlaku untuk mereka.
                    </p>
                </div>
            @endif
        </div>

        <div>
            <p class="form-label">Permission</p>
            <p class="mb-3 text-xs text-gray-500 dark:text-gray-400">
                Centang aksi yang boleh dilakukan role ini di setiap modul.
                Permission yang tidak kamu miliki terkunci <x-icon name="lock" class="inline h-3 w-3" />.
            </p>
            @include('admin.partials.permission-matrix', [
                'permissionGroups' => $permissionGroups,
                'selected' => $selectedPermissions,
                'assignable' => $assignable,
            ])
            @error('permissions.*') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-5 py-4 sm:px-6 dark:border-gray-700/70">
        <a href="{{ route('admin.roles.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <x-icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
    </div>
</div>
