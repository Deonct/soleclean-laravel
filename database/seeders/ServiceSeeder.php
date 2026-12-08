<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $services = [
            [
                'category_id' => $categories['fast-clean'],
                'name' => 'Fast Clean Express',
                'slug' => 'fast-clean-express',
                'description' => 'Pembersihan bagian upper, midsole, dan outsole secara menyeluruh dalam waktu singkat. Cocok untuk sepatu sneakers harian.',
                'price' => 35000,
                'duration_minutes' => 45,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['deep-clean'],
                'name' => 'Deep Clean Signature',
                'slug' => 'deep-clean-signature',
                'description' => 'Cuci total luar-dalam termasuk tali sepatu, insole, tongue, serta anti-bacterial spray dan parfum sepatu premium.',
                'price' => 55000,
                'duration_minutes' => 90,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['deep-clean'],
                'name' => 'Deep Clean Kids & Slip-On',
                'slug' => 'deep-clean-kids-slip-on',
                'description' => 'Perawatan deep clean lembut khusus sepatu anak dan slip-on dengan cairan pembersih aman dan bebas iritasi.',
                'price' => 40000,
                'duration_minutes' => 60,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['special-treatment'],
                'name' => 'Suede & Nubuck Care',
                'slug' => 'suede-nubuck-care',
                'description' => 'Teknik dry-brushing dan cairan khusus suede agar tekstur tetap halus tanpa merusak warna asli sepatu.',
                'price' => 75000,
                'duration_minutes' => 120,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['special-treatment'],
                'name' => 'Leather & Boots Conditioning',
                'slug' => 'leather-boots-conditioning',
                'description' => 'Pembersihan dan pemberian leather balm agar sepatu kulit atau boots kembali mengilap, lentur, dan tidak mudah retak.',
                'price' => 85000,
                'duration_minutes' => 120,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['restore-repaint'],
                'name' => 'Unyellowing Midsole',
                'slug' => 'unyellowing-midsole',
                'description' => 'Menghilangkan oksidasi kuning pada midsole karet/boost agar kembali cerah seperti baru.',
                'price' => 95000,
                'duration_minutes' => 150,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['restore-repaint'],
                'name' => 'Repaint Upper & Midsole',
                'slug' => 'repaint-upper-midsole',
                'description' => 'Pewarnaan ulang menggunakan cat khusus sepatu tahan air agar warna pudar kembali tajam.',
                'price' => 150000,
                'duration_minutes' => 180,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
