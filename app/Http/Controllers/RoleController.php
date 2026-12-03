<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccessControl;
use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:role.view', only: ['index']),
            new Middleware('permission:role.create', only: ['create', 'store']),
            new Middleware('permission:role.edit', only: ['edit', 'update']),
            new Middleware('permission:role.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $roles = Role::query()
            ->where('guard_name', PermissionCatalog::GUARD)
            ->withCount(['users', 'permissions'])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderByRaw('case when name = ? then 0 else 1 end', [AccessControl::superAdminRole()])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.roles.index', [
            'roles' => $roles,
            'search' => $search,
            'superAdminRole' => AccessControl::superAdminRole(),
            'totalPermissions' => PermissionCatalog::grouped()->flatten()->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.roles.create', $this->formData($request->user()));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request->user()), $this->messages());

        $role = Role::create(['name' => $data['name'], 'guard_name' => PermissionCatalog::GUARD]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('admin.roles.index')
            ->with('success', "Role {$role->name} berhasil dibuat.");
    }

    public function edit(Request $request, Role $role): View
    {
        $this->protectSuperAdminRole($role);

        $role->load('permissions')->loadCount('users');

        return view('admin.roles.edit', [...$this->formData($request->user()), 'role' => $role]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->protectSuperAdminRole($role);

        $actor = $request->user();
        $data = $request->validate($this->rules($actor, $role), $this->messages());

        $role->update(['name' => $data['name']]);
        $role->syncPermissions(AccessControl::merge(
            $data['permissions'] ?? [],
            $role->permissions->pluck('name')->all(),
            AccessControl::assignablePermissionNames($actor)->all(),
        ));

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('admin.roles.index')
            ->with('success', "Role {$role->name} berhasil diperbarui.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->protectSuperAdminRole($role);

        $name = $role->name;
        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('admin.roles.index')
            ->with('success', "Role {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(User $actor, ?Role $role = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('roles', 'name')->where('guard_name', PermissionCatalog::GUARD)->ignore($role?->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(AccessControl::assignablePermissionNames($actor))],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Role dengan nama ini sudah ada.',
            'permissions.*.in' => 'Kamu tidak bisa memberi permission yang tidak kamu miliki.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(User $actor): array
    {
        return [
            'permissionGroups' => PermissionCatalog::grouped(),
            'assignable' => AccessControl::assignablePermissionNames($actor)->all(),
        ];
    }

    private function protectSuperAdminRole(Role $role): void
    {
        abort_if(
            $role->name === AccessControl::superAdminRole(),
            403,
            'Role Super Admin otomatis memiliki semua akses dan tidak bisa diubah atau dihapus.'
        );
    }
}
