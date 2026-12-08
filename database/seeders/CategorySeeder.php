<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fast Clean',
                'slug' => 'fast-clean',
                'description' => 'Pembersihan cepat bagian luar (upper dan midsole) untuk pemakaian harian.',
            ],
            [
                'name' => 'Deep Clean',
                'slug' => 'deep-clean',
                'description' => 'Pembersihan menyeluruh luar dalam termasuk insole, tali sepatu, dan deodorizing.',
            ],
            [
                'name' => 'Special Treatment',
                'slug' => 'special-treatment',
                'description' => 'Perawatan khusus bahan sensitif seperti suede, nubuck, kulit asli, dan kanvas putih.',
            ],
            [
                'name' => 'Restore & Repaint',
                'slug' => 'restore-repaint',
                'description' => 'Perbaikan sol menguning (unyellowing), lem ulang, dan pewarnaan ulang.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
