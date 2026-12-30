<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ProductCategory::select('id', 'name')
            ->get()
            ->pluck('id', 'name');

        if ($categories->isEmpty()) {
            return;
        }

        $products = [
            ['category' => 'Elektronik', 'sku' => 'ELK-0001', 'name' => 'Laptop Kerja 14 Inch', 'price' => 8500000, 'stock' => 12, 'status' => 1, 'description' => 'Laptop ringan untuk produktivitas harian dengan SSD 512GB.'],
            ['category' => 'Elektronik', 'sku' => 'ELK-0002', 'name' => 'Mouse Wireless Ergonomis', 'price' => 185000, 'stock' => 45, 'status' => 1, 'description' => 'Mouse nirkabel 2.4GHz dengan baterai tahan lama.'],
            ['category' => 'Elektronik', 'sku' => 'ELK-0003', 'name' => 'Keyboard Mechanical TKL', 'price' => 650000, 'stock' => 6, 'status' => 1, 'description' => 'Keyboard mechanical switch brown dengan lampu latar putih.'],
            ['category' => 'Fashion', 'sku' => 'FSH-0001', 'name' => 'Kemeja Oxford Slim Fit', 'price' => 245000, 'stock' => 30, 'status' => 1, 'description' => 'Kemeja katun oxford nyaman untuk kantor maupun santai.'],
            ['category' => 'Fashion', 'sku' => 'FSH-0002', 'name' => 'Sepatu Sneakers Kanvas', 'price' => 320000, 'stock' => 8, 'status' => 1, 'description' => 'Sneakers kanvas klasik dengan sol karet anti selip.'],
            ['category' => 'Fashion', 'sku' => 'FSH-0003', 'name' => 'Tas Ransel Waterproof', 'price' => 295000, 'stock' => 19, 'status' => 1, 'description' => 'Ransel laptop hingga 15.6 inch dengan bahan tahan air.'],
            ['category' => 'Makanan & Minuman', 'sku' => 'FNB-0001', 'name' => 'Kopi Arabika Gayo 250g', 'price' => 85000, 'stock' => 60, 'status' => 1, 'description' => 'Biji kopi sangrai medium dari dataran tinggi Gayo.'],
            ['category' => 'Makanan & Minuman', 'sku' => 'FNB-0002', 'name' => 'Teh Hijau Premium 100g', 'price' => 55000, 'stock' => 5, 'status' => 1, 'description' => 'Daun teh hijau pilihan dengan aroma segar alami.'],
            ['category' => 'Makanan & Minuman', 'sku' => 'FNB-0003', 'name' => 'Madu Hutan Murni 500ml', 'price' => 125000, 'stock' => 0, 'status' => 0, 'description' => 'Madu hutan alami tanpa tambahan gula.'],
            ['category' => 'Peralatan Rumah Tangga', 'sku' => 'PRT-0001', 'name' => 'Tumbler Stainless 750ml', 'price' => 145000, 'stock' => 35, 'status' => 1, 'description' => 'Botol minum insulasi vakum tahan panas dan dingin.'],
            ['category' => 'Peralatan Rumah Tangga', 'sku' => 'PRT-0002', 'name' => 'Set Wadah Makanan 5 Pcs', 'price' => 98000, 'stock' => 24, 'status' => 1, 'description' => 'Wadah kedap udara bebas BPA aman untuk kulkas.'],
            ['category' => 'Alat Tulis Kantor', 'sku' => 'ATK-0001', 'name' => 'Kertas HVS A4 80gsm (1 Rim)', 'price' => 58000, 'stock' => 80, 'status' => 1, 'description' => 'Kertas putih cerah untuk kebutuhan cetak dan fotokopi.'],
            ['category' => 'Alat Tulis Kantor', 'sku' => 'ATK-0002', 'name' => 'Pulpen Gel Hitam (1 Box)', 'price' => 42000, 'stock' => 9, 'status' => 1, 'description' => 'Isi 12 batang pulpen gel ujung 0.5mm tinta cepat kering.'],
            ['category' => 'Alat Tulis Kantor', 'sku' => 'ATK-0003', 'name' => 'Buku Catatan Hardcover A5', 'price' => 65000, 'stock' => 28, 'status' => 1, 'description' => 'Notebook 200 halaman kertas ivory bergaris.'],
        ];

        foreach ($products as $item) {
            $categoryId = $categories->get($item['category']) ?? $categories->first();

            Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'description' => $item['description'],
                    'status' => $item['status'],
                ]
            );
        }

        // Tambahan data dummy menggunakan Faker jika tabel masih berisi data awal saja
        if (Product::count() < 20) {
            $activeCategoryIds = ProductCategory::select('id')
                ->active()
                ->pluck('id');

            if ($activeCategoryIds->isNotEmpty()) {
                Product::factory(6)
                    ->state(fn () => ['category_id' => $activeCategoryIds->random()])
                    ->create();
            }
        }
    }
}
