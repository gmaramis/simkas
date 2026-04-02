<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Idempotent: permission inti + hanya jabatan admin (selaras RoleSeeder).
     */
    public function run(): void
    {
        $permissions = [
            'manage-users',
            'manage-pos',
            'manage-income-sources',
            'view-all-transactions',
            'create-transactions',
            'approve-expenses',
            'approve-expense-request',
            'realize-expenses',
            'manage-reimbursements',
            'view-reports',
            'export-reports',
            'manage-kas-kecil',
            'transfer-kas-kecil-from-offering',
            'manage-book-periods',
            'manage-setup',
            'view-setup',
            'setup-initial-balance',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        foreach (['bendahara', 'gembala-sidang'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $admin->givePermissionTo($permissions);
    }
}
