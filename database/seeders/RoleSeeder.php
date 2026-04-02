<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles (or get existing)
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $gembalaSidang = Role::firstOrCreate(['name' => 'gembala-sidang']);
        $bendahara = Role::firstOrCreate(['name' => 'bendahara']);
        $staffGereja = Role::firstOrCreate(['name' => 'staff-gereja']);

        // Create permissions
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
            'view-setup',
            'setup-initial-balance'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $admin->givePermissionTo($permissions); // Admin gets all permissions

        $gembalaSidang->givePermissionTo([
            'view-all-transactions',
            'approve-expenses',
            'manage-reimbursements',
            'manage-book-periods',
            'view-reports',
            'export-reports',
            'view-setup',
            'setup-initial-balance'
        ]);

        $bendahara->givePermissionTo([
            'view-all-transactions',
            'create-transactions',
            'realize-expenses',
            'manage-book-periods',
            'view-reports',
            'export-reports'
        ]);

        $staffGereja->givePermissionTo([
            'view-all-transactions',
            'create-transactions',
            'manage-kas-kecil',
            'view-reports'
        ]);
    }
}
