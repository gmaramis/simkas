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
            RolePermissionSeeder::class,
            PosSeeder::class,
            IncomeSourceSeeder::class,
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Gembala Sidang',
            'email' => 'gembala@simkas.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('gembala-sidang');

        // Create bendahara user
        $bendahara = User::create([
            'name' => 'Bendahara Gereja',
            'email' => 'bendahara@simkas.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
        ]);
        $bendahara->assignRole('bendahara');
    }
}
