<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pos;

class PosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posData = [
            [
                'name' => 'Persembahan',
                'description' => 'Pos untuk mencatat persembahan jemaat',
                'current_balance' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Misi',
                'description' => 'Pos untuk dana misi dan penginjilan',
                'current_balance' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Dana Sosial',
                'description' => 'Pos untuk dana sosial dan bantuan',
                'current_balance' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Perpuluhan',
                'description' => 'Pos untuk perpuluhan jemaat',
                'current_balance' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Youth',
                'description' => 'Pos untuk kegiatan pemuda dan remaja',
                'current_balance' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Pembangunan',
                'description' => 'Pos untuk dana pembangunan gereja',
                'current_balance' => 0,
                'is_active' => true
            ]
        ];

        foreach ($posData as $pos) {
            Pos::updateOrCreate(
                ['name' => $pos['name']],
                $pos
            );
        }
    }
}
