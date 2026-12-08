<?php

namespace Database\Seeders;

use App\Models\Technician;
use Illuminate\Database\Seeder;

class TechnicianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technicians = [
            [
                'name' => 'Rizky Pratama',
                'specialty' => 'Deep Clean & White Canvas Expert',
                'phone' => '081234567801',
                'is_available' => true,
            ],
            [
                'name' => 'Dimas Saputra',
                'specialty' => 'Suede, Nubuck & Delicate Materials',
                'phone' => '081234567802',
                'is_available' => true,
            ],
            [
                'name' => 'Bagas Kurniawan',
                'specialty' => 'Unyellowing & Midsole Restoration',
                'phone' => '081234567803',
                'is_available' => true,
            ],
            [
                'name' => 'Nadia Putri',
                'specialty' => 'Leather Conditioning & Custom Repaint',
                'phone' => '081234567804',
                'is_available' => true,
            ],
        ];

        foreach ($technicians as $technician) {
            Technician::updateOrCreate(['name' => $technician['name']], $technician);
        }
    }
}
