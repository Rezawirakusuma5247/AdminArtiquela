<?php

namespace Tests;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    protected function createSuperAdmin(array $attributes = []): User
    {
        PermissionCatalog::sync();

        $role = Role::findOrCreate(config('admin.super_admin_role'), PermissionCatalog::GUARD);

        return User::factory()->create($attributes)->assignRole($role);
    }

    /**
     * @param  list<string>  $permissions
     */
    protected function createUserWithPermissions(array $permissions, array $attributes = []): User
    {
        PermissionCatalog::sync();

        return User::factory()->create($attributes)->givePermissionTo($permissions);
    }
}
