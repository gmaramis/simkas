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
        ]);

        // Seed user default (idempotent)
        $gembala = User::updateOrCreate(
            ['email' => 'gembala@simkas.com'],
            [
                'name' => 'Gembala Sidang',
                'phone' => '081234567890',
                'password' => 'password',
            ]
        );
        // Jadikan gembala juga admin (superuser) agar tidak terkunci dari akses pengelolaan
        $gembala->syncRoles(['gembala-sidang', 'admin']);

        $bendahara = User::updateOrCreate(
            ['email' => 'bendahara@simkas.com'],
            [
                'name' => 'Bendahara Gereja',
                'phone' => '081234567891',
                'password' => 'password',
            ]
        );
        $bendahara->syncRoles(['bendahara']);
    }
}
