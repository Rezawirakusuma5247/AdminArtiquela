<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_without_permission_cannot_view_roles(): void
    {
        $user = $this->createUserWithPermissions([]);

        $this->actingAs($user)->get(route('admin.roles.index'))->assertForbidden();
    }

    public function test_roles_are_listed_with_user_counts(): void
    {
        $admin = $this->createSuperAdmin();
        Role::findOrCreate('Panitia', PermissionCatalog::GUARD);
        User::factory()->count(2)->create()->each->assignRole('Panitia');

        $this->actingAs($admin)->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Panitia')
            ->assertSee('2 user');
    }

    public function test_create_and_edit_forms_lock_permissions_the_editor_does_not_have(): void
    {
        $actor = $this->createUserWithPermissions(['role.view', 'role.create', 'role.edit']);
        $role = Role::findOrCreate('Operator', PermissionCatalog::GUARD);

        $this->actingAs($actor)->get(route('admin.roles.create'))->assertOk()->assertSee('Kamu tidak memiliki permission ini');
        $this->actingAs($actor)->get(route('admin.roles.edit', $role))->assertOk()->assertSee('Operator');
    }

    public function test_role_can_be_created_with_permissions(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.roles.store'), [
            'name' => 'Operator',
            'permissions' => ['user.view', 'user.create'],
        ])->assertRedirect(route('admin.roles.index'))->assertSessionHas('success');

        $role = Role::findByName('Operator', PermissionCatalog::GUARD);
        $this->assertEqualsCanonicalizing(['user.view', 'user.create'], $role->permissions->pluck('name')->all());
    }

    public function test_role_name_must_be_unique(): void
    {
        $admin = $this->createSuperAdmin();
        Role::findOrCreate('Operator', PermissionCatalog::GUARD);

        $this->actingAs($admin)->post(route('admin.roles.store'), ['name' => 'Operator'])
            ->assertSessionHasErrors(['name' => 'Role dengan nama ini sudah ada.']);
    }

    public function test_role_cannot_receive_a_permission_the_editor_does_not_have(): void
    {
        $actor = $this->createUserWithPermissions(['role.view', 'role.create', 'user.view']);

        $this->actingAs($actor)->post(route('admin.roles.store'), [
            'name' => 'Hacker',
            'permissions' => ['user.view', 'permission.delete'],
        ])->assertSessionHasErrors(['permissions.1' => 'Kamu tidak bisa memberi permission yang tidak kamu miliki.']);

        $this->assertDatabaseMissing('roles', ['name' => 'Hacker']);
    }

    public function test_updating_a_role_keeps_permissions_the_editor_cannot_manage(): void
    {
        $actor = $this->createUserWithPermissions(['role.view', 'role.edit', 'user.view']);
        $role = Role::findOrCreate('Operator', PermissionCatalog::GUARD);
        $role->givePermissionTo(['user.view', 'permission.delete']);

        $this->actingAs($actor)->put(route('admin.roles.update', $role), [
            'name' => 'Operator Senior',
            'permissions' => [],
        ])->assertRedirect(route('admin.roles.index'));

        $role->refresh();
        $this->assertSame('Operator Senior', $role->name);
        $this->assertEquals(['permission.delete'], $role->permissions->pluck('name')->all());
    }

    public function test_super_admin_role_cannot_be_edited_or_deleted(): void
    {
        $admin = $this->createSuperAdmin();
        $role = Role::findByName(config('admin.super_admin_role'), PermissionCatalog::GUARD);

        $this->actingAs($admin)->get(route('admin.roles.edit', $role))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.roles.update', $role), ['name' => 'Bukan Super'])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.roles.destroy', $role))->assertForbidden();

        $this->assertModelExists($role);
    }

    public function test_role_can_be_deleted(): void
    {
        $admin = $this->createSuperAdmin();
        $role = Role::findOrCreate('Sementara', PermissionCatalog::GUARD);

        $this->actingAs($admin)->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles.index'));

        $this->assertModelMissing($role);
    }
}
