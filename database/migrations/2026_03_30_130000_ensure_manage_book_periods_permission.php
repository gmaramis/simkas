<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate(
            ['name' => 'manage-book-periods', 'guard_name' => 'web']
        );

        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin === null) {
            $admin = Role::query()->where('name', 'admin')->first();
        }

        if ($admin !== null) {
            $admin->givePermissionTo($permission);
        }
    }

    public function down(): void
    {
        Permission::query()
            ->where('name', 'manage-book-periods')
            ->where('guard_name', 'web')
            ->delete();
    }
};
