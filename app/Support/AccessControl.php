<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Aturan "tidak boleh memberi akses yang tidak kamu miliki".
 *
 * Super Admin boleh memberi semua role dan permission. User lain hanya boleh
 * memberi permission yang dia miliki sendiri, dan role yang seluruh
 * permission-nya dia miliki. Ini mencegah eskalasi hak akses, misalnya user
 * dengan user.edit memberi dirinya sendiri permission.delete.
 */
class AccessControl
{
    public static function superAdminRole(): string
    {
        return config('admin.super_admin_role');
    }

    /**
     * Permission yang boleh diberikan oleh $actor.
     *
     * @return Collection<int, string>
     */
    public static function assignablePermissionNames(User $actor): Collection
    {
        if ($actor->isSuperAdmin()) {
            return Permission::query()->where('guard_name', PermissionCatalog::GUARD)->pluck('name');
        }

        return $actor->getAllPermissions()->pluck('name')->values();
    }

    /**
     * Role yang boleh diberikan oleh $actor.
     *
     * @return Collection<int, Role>
     */
    public static function assignableRoles(User $actor): Collection
    {
        $roles = Role::query()
            ->where('guard_name', PermissionCatalog::GUARD)
            ->with('permissions')
            ->orderBy('name')
            ->get();

        if ($actor->isSuperAdmin()) {
            return $roles;
        }

        $owned = self::assignablePermissionNames($actor);

        return $roles
            ->reject(fn (Role $role) => $role->name === self::superAdminRole())
            ->filter(fn (Role $role) => $role->permissions->pluck('name')->diff($owned)->isEmpty())
            ->values();
    }

    /**
     * Gabungkan pilihan dari form dengan nilai lama yang tidak boleh disentuh
     * oleh $actor, supaya menyimpan form tidak diam-diam mencabut akses yang
     * memang di luar wewenangnya.
     *
     * @param  list<string>  $submitted
     * @param  list<string>  $current
     * @param  list<string>  $assignable
     * @return list<string>
     */
    public static function merge(array $submitted, array $current, array $assignable): array
    {
        $allowed = array_intersect($submitted, $assignable);
        $untouchable = array_diff($current, $assignable);

        return array_values(array_unique([...$allowed, ...$untouchable]));
    }
}
