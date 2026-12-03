<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            ['label' => 'Total User', 'value' => User::count(), 'icon' => 'users', 'color' => 'blue', 'route' => 'admin.users.index', 'permission' => 'user.view'],
            ['label' => 'User Baru Bulan Ini', 'value' => User::where('created_at', '>=', now()->startOfMonth())->count(), 'icon' => 'user-plus', 'color' => 'emerald', 'route' => 'admin.users.index', 'permission' => 'user.view'],
            ['label' => 'Role', 'value' => Role::where('guard_name', PermissionCatalog::GUARD)->count(), 'icon' => 'badge', 'color' => 'violet', 'route' => 'admin.roles.index', 'permission' => 'role.view'],
            ['label' => 'Permission', 'value' => Permission::where('guard_name', PermissionCatalog::GUARD)->count(), 'icon' => 'shield', 'color' => 'amber', 'route' => 'admin.permissions.index', 'permission' => 'permission.view'],
        ];

        $recentUsers = $user->can('user.view')
            ? User::with('roles')->latest()->limit(5)->get()
            : collect();

        return view('dashboard', [
            'user' => $user,
            'stats' => collect($stats)->filter(fn (array $stat) => $user->can($stat['permission']))->values(),
            'recentUsers' => $recentUsers,
            'myPermissions' => $user->isSuperAdmin() ? null : $user->getAllPermissions()->pluck('name')->sort()->values(),
        ]);
    }
}
