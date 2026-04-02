<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Hapus semua jabatan kecuali admin: lepas dari pengguna, hapus izin jabatan, lalu hapus baris roles.
     */
    public function up(): void
    {
        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin === null) {
            $admin = new Role;
            $admin->name = 'admin';
            $admin->guard_name = 'web';
            $admin->save();
        }

        $ids = Role::query()
            ->where('id', '!=', $admin->id)
            ->pluck('id');

        if ($ids->isEmpty()) {
            return;
        }

        DB::table(config('permission.table_names.model_has_roles', 'model_has_roles'))
            ->whereIn('role_id', $ids)
            ->delete();

        DB::table(config('permission.table_names.role_has_permissions', 'role_has_permissions'))
            ->whereIn('role_id', $ids)
            ->delete();

        Role::query()->whereIn('id', $ids)->delete();
    }

    public function down(): void
    {
        // Pemulihan jabatan yang dihapus tidak dilakukan.
    }
};
