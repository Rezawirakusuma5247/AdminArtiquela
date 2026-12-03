<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

/**
 * Sumber tunggal untuk daftar permission bawaan aplikasi (config/admin.php)
 * dan helper untuk mengelompokkan permission per modul.
 */
class PermissionCatalog
{
    public const GUARD = 'web';

    /**
     * Aksi default saat membuat modul CRUD baru dari panel.
     *
     * @var list<string>
     */
    public const CRUD_ACTIONS = ['view', 'create', 'edit', 'delete'];

    /**
     * Nama permission yang didefinisikan di config dan dipakai di kode.
     *
     * @return list<string>
     */
    public static function systemNames(): array
    {
        $names = [];

        foreach (config('admin.permission_modules', []) as $module => $actions) {
            foreach ($actions as $action) {
                $names[] = "{$module}.{$action}";
            }
        }

        return $names;
    }

    public static function isSystem(string $name): bool
    {
        return in_array($name, self::systemNames(), true);
    }

    /**
     * Buat permission yang belum ada di database.
     *
     * @param  list<string>|null  $names  Default: semua permission sistem.
     * @return list<string> Nama permission yang baru dibuat.
     */
    public static function sync(?array $names = null): array
    {
        $created = [];

        foreach ($names ?? self::systemNames() as $name) {
            $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => self::GUARD]);

            if ($permission->wasRecentlyCreated) {
                $created[] = $name;
            }
        }

        if ($created !== []) {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }

        return $created;
    }

    /**
     * Nama modul dari sebuah permission, misalnya "user.view" -> "user".
     */
    public static function moduleOf(string $name): string
    {
        return Str::contains($name, '.') ? Str::before($name, '.') : 'lainnya';
    }

    /**
     * Nama aksi dari sebuah permission, misalnya "user.view" -> "view".
     */
    public static function actionOf(string $name): string
    {
        return Str::contains($name, '.') ? Str::after($name, '.') : $name;
    }

    /**
     * Semua permission guard web, dikelompokkan per modul.
     *
     * @return Collection<string, Collection<int, Permission>>
     */
    public static function grouped(): Collection
    {
        return Permission::query()
            ->where('guard_name', self::GUARD)
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission) => self::moduleOf($permission->name))
            ->sortKeys();
    }
}
