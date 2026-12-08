<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Cart;
use App\Models\Service;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cart>
 */
class CartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'service_id' => Service::factory(),
            'technician_id' => Technician::factory(),
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => fake()->randomElement(Booking::TIME_SLOTS),
            'shoe_brand' => fake()->randomElement(['Nike Air Force 1', 'Adidas Samba', 'New Balance 550', 'Vans Old Skool']),
            'notes' => null,
        ];
    }
}
