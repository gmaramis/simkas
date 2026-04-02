<?php

namespace Database\Seeders;

use App\Models\IncomeSource;
use App\Models\Pos;
use Illuminate\Database\Seeder;

class IncomeSourceSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus jenis lama yang digantikan
        IncomeSource::whereIn('name', ['Persembahan Mingguan', 'Persembahan Khusus'])->delete();

        $persembahanPos = Pos::where('name', 'Persembahan')->first();
        $perpuluhanPos = Pos::where('name', 'Perpuluhan')->first();

        $sources = [
            [
                'name' => 'Persembahan Umum',
                'description' => 'Persembahan ibadah mingguan (pagi/sore)',
                'is_active' => true,
                'default_pos_id' => $persembahanPos?->id,
            ],
            [
                'name' => 'Perpuluhan',
                'description' => 'Perpuluhan jemaat',
                'is_active' => true,
                'default_pos_id' => $perpuluhanPos?->id,
            ],
            [
                'name' => 'Persembahan ke-2',
                'description' => 'Persembahan ke-2 dengan tujuan berubah tiap minggu (Pembangunan, Misi, Dana Sosial, dll.)',
                'is_active' => true,
                'default_pos_id' => null,
            ],
        ];

        foreach ($sources as $source) {
            IncomeSource::updateOrCreate(
                ['name' => $source['name']],
                $source
            );
        }
    }
}
