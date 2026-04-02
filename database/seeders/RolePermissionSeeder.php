<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Catatan: Seeder lama ini dibuat idempotent, tapi disarankan memakai RoleSeeder.
        // Supaya tidak bentrok, kita hanya memastikan role/permission inti ada, tanpa membuat duplikat.

        $permissions = [
            'manage-users',
            'manage-pos',
            'manage-income-sources',
            'view-all-transactions',
            'create-transactions',
            'approve-expenses',
            'realize-expenses',
            'manage-reimbursements',
            'view-reports',
            'export-reports',
            'manage-kas-kecil',
            'manage-book-periods',
            'manage-setup',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $gembalaSidang = Role::firstOrCreate(['name' => 'gembala-sidang', 'guard_name' => 'web']);
        $bendahara = Role::firstOrCreate(['name' => 'bendahara', 'guard_name' => 'web']);
        $staffKasKecil = Role::firstOrCreate(['name' => 'staff-kas-kecil', 'guard_name' => 'web']);

        $admin->givePermissionTo($permissions);
        $gembalaSidang->givePermissionTo(['view-all-transactions', 'approve-expenses', 'manage-book-periods', 'view-reports', 'export-reports', 'manage-users']);
        $bendahara->givePermissionTo(['view-all-transactions', 'create-transactions', 'realize-expenses', 'manage-book-periods', 'view-reports', 'export-reports']);
        $staffKasKecil->givePermissionTo(['manage-kas-kecil', 'view-all-transactions', 'view-reports']);
    }
}
