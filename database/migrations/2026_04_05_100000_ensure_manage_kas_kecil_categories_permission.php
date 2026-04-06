<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate(
            ['name' => 'manage-kas-kecil-categories', 'guard_name' => 'web']
        );

        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin !== null) {
            $admin->givePermissionTo($permission);
        }

        $staffKantor = Role::query()
            ->where('name', 'staff-kantor')
            ->where('guard_name', 'web')
            ->first();

        if ($staffKantor !== null) {
            $staffKantor->givePermissionTo($permission);
            $access = Permission::query()
                ->where('name', 'access-kas-kecil')
                ->where('guard_name', 'web')
                ->first();
            if ($access !== null) {
                $staffKantor->givePermissionTo($access);
            }
        }
    }

    public function down(): void
    {
        Permission::query()
            ->where('name', 'manage-kas-kecil-categories')
            ->where('guard_name', 'web')
            ->delete();
    }
};
