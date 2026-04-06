<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate(
            ['name' => 'access-kas-kecil', 'guard_name' => 'web']
        );

        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin !== null) {
            $admin->givePermissionTo($permission);
        }

        $staffKantor = Role::firstOrCreate(
            ['name' => 'staff-kantor', 'guard_name' => 'web']
        );
        $staffKantor->syncPermissions([$permission->name]);
    }

    public function down(): void
    {
        $staffKantor = Role::query()
            ->where('name', 'staff-kantor')
            ->where('guard_name', 'web')
            ->first();

        if ($staffKantor !== null) {
            $staffKantor->syncPermissions([]);
        }

        Permission::query()
            ->where('name', 'access-kas-kecil')
            ->where('guard_name', 'web')
            ->delete();
    }
};
