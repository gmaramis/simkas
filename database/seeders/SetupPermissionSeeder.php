<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create setup permissions
        $permissions = [
            'manage-setup',
            'view-setup',
            'setup-initial-balance'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo($permissions);

        // Assign permissions to head pastor role
        $headPastorRole = Role::firstOrCreate(['name' => 'head-pastor']);
        $headPastorRole->givePermissionTo(['view-setup', 'setup-initial-balance']);
    }
}