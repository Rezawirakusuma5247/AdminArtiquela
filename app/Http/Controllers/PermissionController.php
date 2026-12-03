<?php

namespace App\Http\Controllers;

use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller implements HasMiddleware
{
    private const NAME_PATTERN = '/^[a-z0-9]+([._-][a-z0-9]+)*$/';

    private const MODULE_PATTERN = '/^[a-z0-9]+([_-][a-z0-9]+)*$/';

    public static function middleware(): array
    {
        return [
            new Middleware('permission:permission.view', only: ['index']),
            new Middleware('permission:permission.create', only: ['store', 'storeModule']),
            new Middleware('permission:permission.edit', only: ['update']),
            new Middleware('permission:permission.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $modules = PermissionCatalog::grouped()->keys();
        $module = $modules->contains($request->query('module')) ? (string) $request->query('module') : '';

        $permissions = Permission::query()
            ->where('guard_name', PermissionCatalog::GUARD)
            ->withCount(['roles', 'users'])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($module !== '', fn ($query) => $module === 'lainnya'
                ? $query->where('name', 'not like', '%.%')
                : $query->where('name', 'like', "{$module}.%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.permissions.index', [
            'permissions' => $permissions,
            'search' => $search,
            'module' => $module,
            'modules' => $modules,
            'systemPermissions' => PermissionCatalog::systemNames(),
            'crudActions' => PermissionCatalog::CRUD_ACTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                'regex:'.self::NAME_PATTERN,
                Rule::unique('permissions', 'name')->where('guard_name', PermissionCatalog::GUARD),
            ],
        ], $this->messages());

        $permission = Permission::create(['name' => $data['name'], 'guard_name' => PermissionCatalog::GUARD]);

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permission {$permission->name} berhasil dibuat.");
    }

    /**
     * Buat sekaligus permission CRUD untuk satu modul, misalnya product.view,
     * product.create, product.edit, product.delete.
     */
    public function storeModule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'module' => ['required', 'string', 'max:60', 'regex:'.self::MODULE_PATTERN],
            'actions' => ['required', 'array', 'min:1'],
            'actions.*' => ['string', 'max:30', 'regex:'.self::MODULE_PATTERN],
        ], [
            'module.required' => 'Nama modul wajib diisi.',
            'module.regex' => 'Gunakan huruf kecil, angka, strip, atau underscore. Contoh: product',
            'actions.required' => 'Pilih minimal satu aksi.',
            'actions.*.regex' => 'Nama aksi hanya boleh huruf kecil, angka, strip, atau underscore.',
        ]);

        $created = PermissionCatalog::sync(
            collect($data['actions'])->unique()->map(fn (string $action) => "{$data['module']}.{$action}")->all()
        );

        if ($created === []) {
            return redirect()->route('admin.permissions.index', ['module' => $data['module']])
                ->with('error', "Semua permission modul {$data['module']} sudah ada.");
        }

        return redirect()->route('admin.permissions.index', ['module' => $data['module']])
            ->with('success', count($created)." permission modul {$data['module']} berhasil dibuat.");
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $this->protectSystemPermission($permission);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                'regex:'.self::NAME_PATTERN,
                Rule::unique('permissions', 'name')
                    ->where('guard_name', PermissionCatalog::GUARD)
                    ->ignore($permission->id),
            ],
        ], $this->messages());

        $permission->update(['name' => $data['name']]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permission {$permission->name} berhasil diperbarui.");
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $this->protectSystemPermission($permission);

        $name = $permission->name;
        $permission->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permission {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama permission wajib diisi.',
            'name.regex' => 'Gunakan huruf kecil, angka, dan pemisah titik/strip/underscore. Contoh: product.view',
            'name.unique' => 'Permission dengan nama ini sudah ada.',
        ];
    }

    private function protectSystemPermission(Permission $permission): void
    {
        abort_if(
            PermissionCatalog::isSystem($permission->name),
            403,
            'Permission sistem dipakai di kode aplikasi dan tidak bisa diubah atau dihapus dari panel.'
        );
    }
}
