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
        // Create permissions
        $permissions = [
            'view-dashboard',
            'manage-pos',
            'create-expense-request',
            'approve-expense-request',
            'view-reports',
            'manage-kas-kecil',
            'transfer-pos',
            'view-expense-requests',
            'manage-users'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $gembalaSidang = Role::create(['name' => 'gembala-sidang']);
        $bendahara = Role::create(['name' => 'bendahara']);
        $koordinatorYouth = Role::create(['name' => 'koordinator-youth']);
        $koordinatorMisi = Role::create(['name' => 'koordinator-misi']);
        $koordinatorDanaSosial = Role::create(['name' => 'koordinator-dana-sosial']);
        $staffKasKecil = Role::create(['name' => 'staff-kas-kecil']);

        // Assign permissions to roles
        $gembalaSidang->givePermissionTo([
            'view-dashboard',
            'approve-expense-request',
            'view-reports',
            'view-expense-requests',
            'manage-users'
        ]);

        $bendahara->givePermissionTo([
            'view-dashboard',
            'manage-pos',
            'create-expense-request',
            'view-reports',
            'transfer-pos',
            'view-expense-requests'
        ]);

        $koordinatorYouth->givePermissionTo([
            'view-dashboard',
            'create-expense-request',
            'view-expense-requests'
        ]);

        $koordinatorMisi->givePermissionTo([
            'view-dashboard',
            'create-expense-request',
            'view-expense-requests'
        ]);

        $koordinatorDanaSosial->givePermissionTo([
            'view-dashboard',
            'create-expense-request',
            'view-expense-requests'
        ]);

        $staffKasKecil->givePermissionTo([
            'view-dashboard',
            'manage-kas-kecil',
            'create-expense-request',
            'view-expense-requests'
        ]);
    }
}
