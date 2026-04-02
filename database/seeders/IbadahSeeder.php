<?php

namespace Database\Seeders;

use App\Models\Ibadah;
use Illuminate\Database\Seeder;

class IbadahSeeder extends Seeder
{
    public function run(): void
    {
        $ibadah = [
            ['name' => 'Pagi', 'sort_order' => 1],
            ['name' => 'Sore', 'sort_order' => 2],
        ];

        foreach ($ibadah as $item) {
            Ibadah::updateOrCreate(
                ['name' => $item['name']],
                ['sort_order' => $item['sort_order'], 'is_active' => true]
            );
        }
    }
}
