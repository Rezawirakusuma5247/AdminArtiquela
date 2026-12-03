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
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:user.view', only: ['index']),
            new Middleware('permission:user.create', only: ['create', 'store']),
            new Middleware('permission:user.edit', only: ['edit', 'update']),
            new Middleware('permission:user.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $roles = Role::query()->where('guard_name', PermissionCatalog::GUARD)->orderBy('name')->pluck('name');
        $role = $roles->contains($request->query('role')) ? (string) $request->query('role') : '';

        $users = User::query()
            ->with(['roles', 'creator'])
            ->search($search)
            ->when($role !== '', fn ($query) => $query->role($role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role', 'roles'));
    }

    public function create(Request $request): View
    {
        return view('admin.users.create', $this->formData($request->user()));
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();
        $data = $request->validate($this->rules($actor));

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'email_verified_at' => now(),
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ]);

        $user->syncRoles($data['roles'] ?? []);
        $user->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil dibuat.");
    }

    public function edit(Request $request, User $user): View
    {
        $this->protectSuperAdmin($request->user(), $user);

        $user->load(['roles', 'permissions', 'creator', 'updater']);

        return view('admin.users.edit', [
            ...$this->formData($request->user()),
            'user' => $user,
            'effectivePermissions' => $user->getAllPermissions()->pluck('name')->sort()->values(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $this->protectSuperAdmin($actor, $user);

        $data = $request->validate($this->rules($actor, $user));

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'updated_by' => $actor->id,
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        $roles = AccessControl::merge(
            $data['roles'] ?? [],
            $user->getRoleNames()->all(),
            AccessControl::assignableRoles($actor)->pluck('name')->all(),
        );

        if ($user->is($actor) && $actor->isSuperAdmin()) {
            $roles[] = AccessControl::superAdminRole();
        }

        $permissions = AccessControl::merge(
            $data['permissions'] ?? [],
            $user->getDirectPermissions()->pluck('name')->all(),
            AccessControl::assignablePermissionNames($actor)->all(),
        );

        $user->syncRoles(array_values(array_unique($roles)));
        $user->syncPermissions($permissions);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $this->protectSuperAdmin($request->user(), $user);

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(User $actor, ?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in(AccessControl::assignableRoles($actor)->pluck('name'))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(AccessControl::assignablePermissionNames($actor))],
        ];
    }

    /**
     * Data untuk form create/edit.
     *
     * @return array<string, mixed>
     */
    private function formData(User $actor): array
    {
        $assignable = AccessControl::assignablePermissionNames($actor)->all();

        return [
            'roles' => AccessControl::assignableRoles($actor),
            'permissionGroups' => PermissionCatalog::grouped()
                ->map(fn ($permissions) => $permissions->filter(fn ($permission) => in_array($permission->name, $assignable, true))->values())
                ->filter(fn ($permissions) => $permissions->isNotEmpty()),
        ];
    }

    private function protectSuperAdmin(User $actor, User $target): void
    {
        abort_if(
            $target->isSuperAdmin() && ! $actor->isSuperAdmin(),
            403,
            'Hanya Super Admin yang boleh mengelola akun Super Admin.'
        );
    }
}
