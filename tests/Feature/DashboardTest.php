<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_sees_statistics_and_menu(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total User')
            ->assertSee(route('admin.roles.index'))
            ->assertSee(route('admin.permissions.index'));
    }

    public function test_menu_and_statistics_follow_permissions(): void
    {
        $user = $this->createUserWithPermissions(['user.view']);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.users.index'))
            ->assertDontSee(route('admin.roles.index'))
            ->assertDontSee(route('admin.permissions.index'));
    }

    public function test_seeder_is_idempotent_and_creates_a_working_super_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', config('admin.seed_admin.email'))->sole();

        $this->assertTrue($admin->isSuperAdmin());
        $this->assertDatabaseHas('permissions', ['name' => 'user.view']);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }
}
