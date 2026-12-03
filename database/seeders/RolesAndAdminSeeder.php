<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Buat role default dan akun Super Admin awal. Aman dijalankan berulang.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdminRole = Role::firstOrCreate([
            'name' => config('admin.super_admin_role'),
            'guard_name' => PermissionCatalog::GUARD,
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => PermissionCatalog::GUARD,
        ]);

        if ($adminRole->wasRecentlyCreated) {
            $adminRole->syncPermissions(['user.view', 'user.create', 'user.edit', 'role.view', 'permission.view']);
        }

        $admin = config('admin.seed_admin');

        $user = User::firstOrCreate(
            ['email' => $admin['email']],
            [
                'name' => $admin['name'],
                'password' => $admin['password'],
                'email_verified_at' => now(),
            ],
        );

        $user->assignRole($superAdminRole);
    }
}
