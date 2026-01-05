<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KasKecilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\KasKecil::create([
            'name' => 'Kas Kecil Gereja',
            'description' => 'Kas kecil untuk biaya operasional gereja dan perkantoran',
            'current_balance' => 0,
            'monthly_budget' => 5000000, // 5 juta per bulan
            'month_year' => now()->format('Y-m'),
            'is_active' => true
        ]);
    }
}
