<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Perangkat elektronik seperti laptop, smartphone, dan aksesoris.',
                'status' => 1,
            ],
            [
                'name' => 'Fashion',
                'description' => 'Pakaian pria, wanita, sepatu, dan tas.',
                'status' => 1,
            ],
            [
                'name' => 'Makanan & Minuman',
                'description' => 'Produk makanan kemasan, kopi, teh, dan minuman ringan.',
                'status' => 1,
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'description' => 'Kebutuhan dapur, kebersihan, dan dekorasi rumah.',
                'status' => 1,
            ],
            [
                'name' => 'Alat Tulis Kantor',
                'description' => 'Kertas, pulpen, map, dan perlengkapan kerja harian.',
                'status' => 1,
            ],
            [
                'name' => 'Arsip Musiman',
                'description' => 'Kategori produk musiman yang sedang tidak aktif.',
                'status' => 0,
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
