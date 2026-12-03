<?php

namespace Tests\Feature;

use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_without_permission_cannot_create_permissions(): void
    {
        $user = $this->createUserWithPermissions(['permission.view']);

        $this->actingAs($user)->post(route('admin.permissions.store'), ['name' => 'product.view'])->assertForbidden();
    }

    public function test_index_can_be_filtered_by_module(): void
    {
        $admin = $this->createSuperAdmin();
        Permission::create(['name' => 'product.view', 'guard_name' => PermissionCatalog::GUARD]);

        $this->actingAs($admin)->get(route('admin.permissions.index', ['module' => 'product']))
            ->assertOk()
            ->assertSee('product.view')
            ->assertDontSee('user.delete');
    }

    public function test_permission_can_be_created(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.permissions.store'), ['name' => 'product.view'])
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertDatabaseHas('permissions', ['name' => 'product.view', 'guard_name' => 'web']);
    }

    public function test_permission_name_must_follow_the_module_action_format(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.permissions.store'), ['name' => 'Product View'])
            ->assertSessionHasErrors(['name' => 'Gunakan huruf kecil, angka, dan pemisah titik/strip/underscore. Contoh: product.view']);
    }

    public function test_crud_module_creates_one_permission_per_selected_action(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.permissions.module'), [
            'module' => 'pendaftar',
            'actions' => ['view', 'create', 'view'],
        ])->assertRedirect(route('admin.permissions.index', ['module' => 'pendaftar']))->assertSessionHas('success');

        $this->assertEqualsCanonicalizing(
            ['pendaftar.view', 'pendaftar.create'],
            Permission::where('name', 'like', 'pendaftar.%')->pluck('name')->all(),
        );
    }

    public function test_crud_module_reports_when_everything_already_exists(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.permissions.module'), [
            'module' => 'user',
            'actions' => ['view'],
        ])->assertSessionHas('error', 'Semua permission modul user sudah ada.');
    }

    public function test_crud_module_name_is_validated(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->post(route('admin.permissions.module'), ['module' => 'Produk Baru', 'actions' => ['view']])
            ->assertSessionHasErrors(['module' => 'Gunakan huruf kecil, angka, strip, atau underscore. Contoh: product']);
    }

    public function test_system_permissions_cannot_be_renamed_or_deleted(): void
    {
        $admin = $this->createSuperAdmin();
        $permission = Permission::findByName('user.view', PermissionCatalog::GUARD);

        $this->actingAs($admin)->put(route('admin.permissions.update', $permission), ['name' => 'user.lihat'])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.permissions.destroy', $permission))->assertForbidden();

        $this->assertDatabaseHas('permissions', ['name' => 'user.view']);
    }

    public function test_custom_permission_can_be_renamed_and_deleted(): void
    {
        $admin = $this->createSuperAdmin();
        $permission = Permission::create(['name' => 'product.view', 'guard_name' => PermissionCatalog::GUARD]);

        $this->actingAs($admin)->put(route('admin.permissions.update', $permission), ['name' => 'product.list'])
            ->assertRedirect(route('admin.permissions.index'));
        $this->assertSame('product.list', $permission->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.permissions.destroy', $permission))
            ->assertRedirect(route('admin.permissions.index'));
        $this->assertModelMissing($permission);
    }

    public function test_sync_command_creates_missing_config_permissions(): void
    {
        config(['admin.permission_modules.product' => ['view', 'export']]);

        $this->artisan('admin:sync-permissions')->assertSuccessful();

        $this->assertDatabaseHas('permissions', ['name' => 'product.view']);
        $this->assertDatabaseHas('permissions', ['name' => 'product.export']);
        $this->assertDatabaseHas('permissions', ['name' => 'user.view']);
    }
}
