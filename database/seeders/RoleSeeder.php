<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Hanya jabatan admin. Jabatan lain dibuat oleh admin lewat /admin/rbac.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        foreach (['bendahara', 'gembala-sidang', 'youth-pastor', 'koordinator-sosial', 'staff-kantor'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $permissions = [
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

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin->syncPermissions($permissions);

        $youthPastor = Role::firstOrCreate(['name' => 'youth-pastor', 'guard_name' => 'web']);
        $youthPastor->syncPermissions([
            'view-youth-fund',
            'manage-youth-fund-transactions',
        ]);

        $koordinatorSosial = Role::firstOrCreate(['name' => 'koordinator-sosial', 'guard_name' => 'web']);
        $koordinatorSosial->syncPermissions([
            'view-social-fund',
            'manage-social-fund-transactions',
        ]);

        $staffKantor = Role::firstOrCreate(['name' => 'staff-kantor', 'guard_name' => 'web']);
        $staffKantor->syncPermissions([
            'access-kas-kecil',
            'manage-kas-kecil-categories',
        ]);
    }
}
