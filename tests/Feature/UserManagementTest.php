<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_users_without_permission_cannot_view_the_list(): void
    {
        $user = $this->createUserWithPermissions([]);

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_list_can_be_filtered_by_search_and_role(): void
    {
        $admin = $this->createSuperAdmin(['name' => 'Zed Admin']);
        Role::findOrCreate('Kasir', PermissionCatalog::GUARD);
        User::factory()->create(['name' => 'Budi Kasir'])->assignRole('Kasir');
        User::factory()->create(['name' => 'Siti Operator']);

        $this->actingAs($admin)->get(route('admin.users.index', ['search' => 'siti']))
            ->assertOk()
            ->assertSee('Siti Operator')
            ->assertDontSee('Budi Kasir');

        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'Kasir']))
            ->assertOk()
            ->assertSee('Budi Kasir')
            ->assertDontSee('Siti Operator');
    }

    public function test_create_and_edit_forms_render(): void
    {
        $admin = $this->createSuperAdmin();
        $target = $this->createUserWithPermissions(['user.view']);

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()->assertSee('Role &amp; Akses', false);
        $this->actingAs($admin)->get(route('admin.users.edit', $target))->assertOk()->assertSee('Akses Efektif')->assertSee('user.view');
    }

    public function test_unknown_role_filter_is_ignored(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'tidak-ada']))->assertOk();
    }

    public function test_user_names_are_escaped_in_the_list(): void
    {
        $admin = $this->createSuperAdmin();
        User::factory()->create(['name' => '<script>alert(1)</script>']);

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_super_admin_can_create_a_user_with_roles_and_permissions(): void
    {
        $admin = $this->createSuperAdmin();
        Role::findOrCreate('Operator', PermissionCatalog::GUARD);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Operator Baru',
            'email' => 'operator@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['Operator'],
            'permissions' => ['user.view'],
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');

        $user = User::where('email', 'operator@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('Operator'));
        $this->assertTrue($user->hasDirectPermission('user.view'));
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->creator->is($admin));
    }

    public function test_creating_a_user_requires_name_email_and_password(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.users.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_user_cannot_grant_a_permission_they_do_not_have(): void
    {
        $actor = $this->createUserWithPermissions(['user.view', 'user.create']);

        $this->actingAs($actor)->post(route('admin.users.store'), [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'permissions' => ['permission.delete'],
        ])->assertSessionHasErrors('permissions.0');

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.com']);
    }

    public function test_user_cannot_assign_a_role_with_permissions_they_do_not_have(): void
    {
        $actor = $this->createUserWithPermissions(['user.view', 'user.edit']);
        Role::findOrCreate('Manager', PermissionCatalog::GUARD)->givePermissionTo('role.delete');
        $target = User::factory()->create();

        $this->actingAs($actor)->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'roles' => ['Manager'],
        ])->assertSessionHasErrors('roles.0');

        $this->assertFalse($target->fresh()->hasRole('Manager'));
    }

    public function test_user_cannot_escalate_their_own_access_by_editing_themselves(): void
    {
        $actor = $this->createUserWithPermissions(['user.view', 'user.edit']);

        $this->actingAs($actor)->put(route('admin.users.update', $actor), [
            'name' => $actor->name,
            'email' => $actor->email,
            'permissions' => ['user.view', 'user.edit', 'permission.delete'],
        ])->assertSessionHasErrors('permissions.2');

        $this->assertFalse($actor->fresh()->hasPermissionTo('permission.delete'));
    }

    public function test_saving_the_form_keeps_access_the_editor_cannot_manage(): void
    {
        $actor = $this->createUserWithPermissions(['user.view', 'user.edit']);
        $target = $this->createUserWithPermissions(['role.delete', 'user.view']);

        $this->actingAs($actor)->put(route('admin.users.update', $target), [
            'name' => 'Nama Baru',
            'email' => $target->email,
            'permissions' => [],
        ])->assertRedirect(route('admin.users.index'));

        $target->refresh();
        $this->assertSame('Nama Baru', $target->name);
        $this->assertTrue($target->hasDirectPermission('role.delete'));
        $this->assertFalse($target->hasDirectPermission('user.view'));
    }

    public function test_updating_without_password_keeps_the_old_password(): void
    {
        $admin = $this->createSuperAdmin();
        $target = User::factory()->create();
        $oldHash = $target->password;

        $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
        ])->assertSessionHasNoErrors();

        $this->assertSame($oldHash, $target->fresh()->password);
    }

    public function test_super_admin_keeps_their_role_when_editing_themselves(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'roles' => [],
        ])->assertSessionHasNoErrors();

        $this->assertTrue($admin->fresh()->isSuperAdmin());
    }

    public function test_non_super_admin_cannot_edit_or_delete_a_super_admin(): void
    {
        $actor = $this->createUserWithPermissions(['user.view', 'user.edit', 'user.delete']);
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($actor)->get(route('admin.users.edit', $superAdmin))->assertForbidden();
        $this->actingAs($actor)->delete(route('admin.users.destroy', $superAdmin))->assertForbidden();

        $this->assertModelExists($superAdmin);
    }

    public function test_users_cannot_delete_themselves(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }

    public function test_user_can_be_deleted(): void
    {
        $admin = $this->createSuperAdmin();
        $target = User::factory()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $target))
            ->assertRedirect(route('admin.users.index'));

        $this->assertModelMissing($target);
    }
}
