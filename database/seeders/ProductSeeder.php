<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // DATA MEREK
        $brands = [
            'Nusantara Wear' => 'Merek pakaian kasual lokal.',
            'Urban Style' => 'Merek fashion modern.',
            'TechPro' => 'Merek aksesoris dan perlengkapan teknologi.',
            'HomeLiving' => 'Merek perlengkapan rumah tangga.',
            'Sportiva' => 'Merek perlengkapan olahraga.',
        ];

        foreach ($brands as $name => $description) {
            Brand::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }

        // DATA PRODUK
        $products = [
            [
                'brand' => 'Nusantara Wear',
                'name' => 'Kaos Polos Premium',
                'category' => 'Pakaian',
                'description' => 'Kaos polos berbahan cotton combed yang nyaman digunakan sehari-hari.',
                'weight_gram' => 250,
                'length_cm' => 30,
                'width_cm' => 25,
                'height_cm' => 3,
                'variants' => [
                    ['sku' => 'NP-KP-HIT-M', 'color' => 'Hitam', 'size' => 'M', 'price' => 85000, 'stock' => 25],
                    ['sku' => 'NP-KP-PUT-L', 'color' => 'Putih', 'size' => 'L', 'price' => 85000, 'stock' => 20],
                ],
            ],
            [
                'brand' => 'Nusantara Wear',
                'name' => 'Kemeja Casual Pria',
                'category' => 'Pakaian',
                'description' => 'Kemeja casual dengan desain sederhana untuk kegiatan sehari-hari.',
                'weight_gram' => 350,
                'length_cm' => 35,
                'width_cm' => 28,
                'height_cm' => 4,
                'variants' => [
                    ['sku' => 'NP-KC-NAV-M', 'color' => 'Navy', 'size' => 'M', 'price' => 145000, 'stock' => 12],
                    ['sku' => 'NP-KC-KRE-L', 'color' => 'Krem', 'size' => 'L', 'price' => 145000, 'stock' => 15],
                ],
            ],
            [
                'brand' => 'Urban Style',
                'name' => 'Hoodie Basic',
                'category' => 'Pakaian',
                'description' => 'Hoodie basic berbahan fleece dengan desain minimalis.',
                'weight_gram' => 650,
                'length_cm' => 35,
                'width_cm' => 30,
                'height_cm' => 8,
                'variants' => [
                    ['sku' => 'US-HB-GRY-M', 'color' => 'Abu-abu', 'size' => 'M', 'price' => 185000, 'stock' => 10],
                    ['sku' => 'US-HB-BLK-L', 'color' => 'Hitam', 'size' => 'L', 'price' => 185000, 'stock' => 8],
                ],
            ],
            [
                'brand' => 'Urban Style',
                'name' => 'Celana Chino',
                'category' => 'Pakaian',
                'description' => 'Celana chino dengan potongan regular fit.',
                'weight_gram' => 500,
                'length_cm' => 32,
                'width_cm' => 25,
                'height_cm' => 5,
                'variants' => [
                    ['sku' => 'US-CC-KHA-30', 'color' => 'Khaki', 'size' => '30', 'price' => 175000, 'stock' => 14],
                    ['sku' => 'US-CC-BLK-32', 'color' => 'Hitam', 'size' => '32', 'price' => 175000, 'stock' => 11],
                ],
            ],
            [
                'brand' => 'TechPro',
                'name' => 'Wireless Mouse',
                'category' => 'Elektronik',
                'description' => 'Mouse wireless dengan koneksi USB receiver dan desain ergonomis.',
                'weight_gram' => 120,
                'length_cm' => 12,
                'width_cm' => 7,
                'height_cm' => 4,
                'variants' => [
                    ['sku' => 'TP-WM-BLK', 'color' => 'Hitam', 'size' => null, 'price' => 95000, 'stock' => 30],
                    ['sku' => 'TP-WM-WHT', 'color' => 'Putih', 'size' => null, 'price' => 95000, 'stock' => 22],
                ],
            ],
            [
                'brand' => 'TechPro',
                'name' => 'Keyboard Mechanical',
                'category' => 'Elektronik',
                'description' => 'Keyboard mechanical dengan desain compact untuk kebutuhan kerja dan gaming.',
                'weight_gram' => 750,
                'length_cm' => 36,
                'width_cm' => 13,
                'height_cm' => 4,
                'variants' => [
                    ['sku' => 'TP-KM-BLK', 'color' => 'Hitam', 'size' => '87 Keys', 'price' => 325000, 'stock' => 9],
                    ['sku' => 'TP-KM-WHT', 'color' => 'Putih', 'size' => '87 Keys', 'price' => 325000, 'stock' => 7],
                ],
            ],
            [
                'brand' => 'HomeLiving',
                'name' => 'Botol Minum Stainless',
                'category' => 'Perlengkapan Rumah',
                'description' => 'Botol minum stainless steel dengan kapasitas 500 ml.',
                'weight_gram' => 300,
                'length_cm' => 8,
                'width_cm' => 8,
                'height_cm' => 23,
                'variants' => [
                    ['sku' => 'HL-BS-BLK', 'color' => 'Hitam', 'size' => '500 ml', 'price' => 75000, 'stock' => 18],
                    ['sku' => 'HL-BS-SLV', 'color' => 'Silver', 'size' => '500 ml', 'price' => 75000, 'stock' => 20],
                ],
            ],
            [
                'brand' => 'HomeLiving',
                'name' => 'Lampu Meja Minimalis',
                'category' => 'Perlengkapan Rumah',
                'description' => 'Lampu meja minimalis untuk belajar dan bekerja.',
                'weight_gram' => 600,
                'length_cm' => 18,
                'width_cm' => 18,
                'height_cm' => 35,
                'variants' => [
                    ['sku' => 'HL-LM-WHT', 'color' => 'Putih', 'size' => null, 'price' => 120000, 'stock' => 13],
                    ['sku' => 'HL-LM-BLK', 'color' => 'Hitam', 'size' => null, 'price' => 120000, 'stock' => 10],
                ],
            ],
            [
                'brand' => 'Sportiva',
                'name' => 'Sepatu Running',
                'category' => 'Olahraga',
                'description' => 'Sepatu running ringan untuk aktivitas olahraga.',
                'weight_gram' => 700,
                'length_cm' => 32,
                'width_cm' => 22,
                'height_cm' => 12,
                'variants' => [
                    ['sku' => 'SP-SR-BLK-40', 'color' => 'Hitam', 'size' => '40', 'price' => 275000, 'stock' => 6],
                    ['sku' => 'SP-SR-BLU-42', 'color' => 'Biru', 'size' => '42', 'price' => 275000, 'stock' => 8],
                ],
            ],
            [
                'brand' => 'Sportiva',
                'name' => 'Tas Olahraga',
                'category' => 'Olahraga',
                'description' => 'Tas olahraga dengan kompartemen utama dan ruang penyimpanan tambahan.',
                'weight_gram' => 450,
                'length_cm' => 45,
                'width_cm' => 25,
                'height_cm' => 25,
                'variants' => [
                    ['sku' => 'SP-TO-BLK', 'color' => 'Hitam', 'size' => 'Medium', 'price' => 135000, 'stock' => 16],
                    ['sku' => 'SP-TO-NAV', 'color' => 'Navy', 'size' => 'Medium', 'price' => 135000, 'stock' => 12],
                ],
            ],
        ];

        foreach ($products as $data) {
            $brand = Brand::where('name', $data['brand'])->firstOrFail();

            $product = Product::updateOrCreate(
                ['name' => $data['name']],
                [
                    'brand_id' => $brand->id,
                    'category' => $data['category'],
                    'description' => $data['description'],
                    'weight_gram' => $data['weight_gram'],
                    'length_cm' => $data['length_cm'],
                    'width_cm' => $data['width_cm'],
                    'height_cm' => $data['height_cm'],
                    'is_active' => true,
                ]
            );

            foreach ($data['variants'] as $variant) {
                ProductVariant::updateOrCreate(
                    ['sku' => $variant['sku']],
                    [
                        'product_id' => $product->id,
                        'color' => $variant['color'],
                        'size' => $variant['size'],
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                    ]
                );
            }
        }
    }
}