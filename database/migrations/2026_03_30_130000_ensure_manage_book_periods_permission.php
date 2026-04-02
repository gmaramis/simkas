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

        $roleNames = ['admin', 'gembala-sidang', 'bendahara'];

        foreach ($roleNames as $roleName) {
            $role = Role::query()
                ->where('name', $roleName)
                ->where('guard_name', 'web')
                ->first();

            if ($role === null) {
                $role = Role::query()->where('name', $roleName)->first();
            }

            if ($role !== null) {
                $role->givePermissionTo($permission);
            }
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
