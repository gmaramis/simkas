<?php

namespace Database\Seeders;

use App\Models\KasKecilCategory;
use App\Models\KasKecilSubcategory;
use Illuminate\Database\Seeder;

class KasKecilCategorySeeder extends Seeder
{
    /**
     * Kategori & sub kategori kas kecil (kode KK-xx) — idempotent via nama unik.
     */
    public function run(): void
    {
        $tree = [
            [
                'name' => 'KK-01 Operasional Ibadah',
                'sort_order' => 1,
                'subcategories' => [
                    ['name' => 'KK-01.01 Air minum pelayan', 'sort_order' => 1],
                    ['name' => 'KK-01.02 Baterai mic', 'sort_order' => 2],
                    ['name' => 'KK-01.03 Print liturgi', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'KK-02 Administrasi',
                'sort_order' => 2,
                'subcategories' => [
                    ['name' => 'KK-02.01 Kertas', 'sort_order' => 1],
                    ['name' => 'KK-02.02 Fotokopi', 'sort_order' => 2],
                    ['name' => 'KK-02.03 Materai', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'KK-03 Kebersihan',
                'sort_order' => 3,
                'subcategories' => [
                    ['name' => 'KK-03.01 Tisu', 'sort_order' => 1],
                    ['name' => 'KK-03.02 Cairan pembersih', 'sort_order' => 2],
                    ['name' => 'KK-03.03 Kantong sampah', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'KK-04 Perawatan Ringan',
                'sort_order' => 4,
                'subcategories' => [
                    ['name' => 'KK-04.01 Lampu', 'sort_order' => 1],
                    ['name' => 'KK-04.02 Kunci/gembok', 'sort_order' => 2],
                    ['name' => 'KK-04.03 Jasa perbaikan ringan', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'KK-05 Pastoral/Kunjungan',
                'sort_order' => 5,
                'subcategories' => [
                    ['name' => 'KK-05.01 Transport kunjungan', 'sort_order' => 1],
                    ['name' => 'KK-05.02 Buah/bingkisan', 'sort_order' => 2],
                    ['name' => 'KK-05.03 Kartu ucapan', 'sort_order' => 3],
                ],
            ],
        ];

        foreach ($tree as $catData) {
            $subs = $catData['subcategories'];
            unset($catData['subcategories']);

            $category = KasKecilCategory::query()->updateOrCreate(
                ['name' => $catData['name']],
                [
                    'sort_order' => $catData['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($subs as $sub) {
                KasKecilSubcategory::query()->updateOrCreate(
                    [
                        'kas_kecil_category_id' => $category->id,
                        'name' => $sub['name'],
                    ],
                    [
                        'sort_order' => $sub['sort_order'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
