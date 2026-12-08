<?php

namespace Database\Factories;

use App\Models\Technician;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Technician>
 */
class TechnicianFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'specialty' => fake()->randomElement([
                'Deep Clean & Suede Care',
                'Unyellowing & Midsole Restore',
                'Leather & Boots Treatment',
                'Repaint & Custom Detailing',
            ]),
            'phone' => fake()->numerify('08##########'),
            'photo' => null,
            'is_available' => true,
        ];
    }
}
