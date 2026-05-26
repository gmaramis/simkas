<?php

namespace Database\Seeders;

use App\Models\IncomeSource;
use App\Models\Pos;
use App\Services\OfferingPosService;
use App\Services\SocialFundService;
use App\Services\YouthFundService;
use Illuminate\Database\Seeder;

class IncomeSourceSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus jenis lama yang digantikan
        IncomeSource::whereIn('name', ['Persembahan Mingguan', 'Persembahan Khusus'])->delete();

        $persembahanPos = OfferingPosService::offeringPos();
        $perpuluhanPos = Pos::where('name', 'Perpuluhan')->first();
        $youthPos = Pos::where('name', YouthFundService::POS_NAME)->first();
        $socialPos = Pos::where('name', SocialFundService::POS_NAME)->first();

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
            [
                'name' => 'Dana Youth',
                'description' => 'Persembahan / kolekte khusus kegiatan pemuda & remaja (POS Youth)',
                'is_active' => true,
                'default_pos_id' => $youthPos?->id,
            ],
            [
                'name' => SocialFundService::INCOME_SOURCE_NAME,
                'description' => 'Kolekte / bantuan khusus departemen sosial (POS Dana Sosial)',
                'is_active' => true,
                'default_pos_id' => $socialPos?->id,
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
