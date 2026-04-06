<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacController extends Controller
{
    public function index(Request $request)
    {
        $this->ensurePinnedPermissionsExist();

        $roles = Role::query()
            ->withCount('users')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()
            ->orderBy('name')
            ->get();

        $selectedRole = null;
        if ($roles->isNotEmpty()) {
            $wantedId = (int) $request->query('role', 0);
            $selectedRole = $wantedId > 0 ? $roles->firstWhere('id', $wantedId) : null;
            if (! $selectedRole) {
                $selectedRole = $roles->first();
            }
        }

        return view('admin.rbac.index', compact('roles', 'permissions', 'selectedRole'));
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        return redirect()
            ->route('admin.rbac.index', ['role' => $role->id])
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function updateRole(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
        ]);

        $role->update(['name' => $validated['name']]);

        return redirect()
            ->route('admin.rbac.index', ['role' => $role->id])
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function syncRolePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $permissionNames = Permission::query()
            ->whereIn('id', $validated['permissions'] ?? [])
            ->pluck('name')
            ->all();

        $role->syncPermissions($permissionNames);

        return redirect()
            ->route('admin.rbac.index', ['role' => $role->id])
            ->with('success', 'Hak akses untuk jabatan berhasil diperbarui.');
    }

    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        return redirect()
            ->route('admin.rbac.index')
            ->with('success', 'Hak akses berhasil ditambahkan.');
    }

    public function updatePermission(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'name')->ignore($permission->id),
            ],
        ]);

        $permission->update(['name' => $validated['name']]);

        return redirect()
            ->route('admin.rbac.index')
            ->with('success', 'Hak akses berhasil diperbarui.');
    }

    /**
     * Izin yang punya blok khusus di UI RBAC harus ada di basis data (meski migrasi/seeder belum dijalankan).
     */
    private function ensurePinnedPermissionsExist(): void
    {
        $names = [
            'access-kas-kecil',
            'manage-users',
            'manage-pos',
            'manage-income-sources',
            'view-all-transactions',
            'create-transactions',
            'view-youth-fund',
            'manage-youth-fund-transactions',
            'view-social-fund',
            'manage-social-fund-transactions',
            'approve-expenses',
            'approve-expense-request',
            'realize-expenses',
            'manage-reimbursements',
            'view-reports',
            'export-reports',
            'manage-kas-kecil',
            'manage-kas-kecil-categories',
            'transfer-kas-kecil-from-offering',
            'manage-book-periods',
            'manage-setup',
            'view-setup',
            'setup-initial-balance',
        ];

        foreach ($names as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }
    }
}
