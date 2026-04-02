<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SetupPermissionSeeder::class,
            PosSeeder::class,
            IbadahSeeder::class,
            IncomeSourceSeeder::class,
            KasKecilSeeder::class,
            KasKecilCategorySeeder::class,
        ]);

        // Akun admin utama (GSJA Kairos Manado)
        $adminUtama = User::updateOrCreate(
            ['email' => 'gmaramis@kairosmanado.id'],
            [
                'name' => 'Administrator',
                'phone' => null,
                'password' => 'password123',
            ]
        );
        $adminUtama->syncRoles(['admin']);

        // Pengguna contoh: semua jabatan admin (jabatan lain ditambah admin lewat /admin/rbac)
        $gembala = User::updateOrCreate(
            ['email' => 'gembala@simkas.com'],
            [
                'name' => 'Gembala Sidang',
                'phone' => '081234567890',
                'password' => 'password',
            ]
        );
        $gembala->syncRoles(['admin']);

        $bendahara = User::updateOrCreate(
            ['email' => 'bendahara@simkas.com'],
            [
                'name' => 'Bendahara Gereja',
                'phone' => '081234567891',
                'password' => 'password',
            ]
        );
        $bendahara->syncRoles(['admin']);
    }
}
