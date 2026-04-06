<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $names = ['view-youth-fund', 'manage-youth-fund-transactions'];

        foreach ($names as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin !== null) {
            $admin->givePermissionTo($names);
        }
    }

    public function down(): void
    {
        Permission::query()
            ->whereIn('name', ['view-youth-fund', 'manage-youth-fund-transactions'])
            ->where('guard_name', 'web')
            ->delete();
    }
};
