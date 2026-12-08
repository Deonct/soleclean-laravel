<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Service;
use App\Models\Technician;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingItem>
 */
class BookingItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'service_id' => Service::factory(),
            'technician_id' => Technician::factory(),
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => fake()->randomElement(Booking::TIME_SLOTS),
            'shoe_brand' => fake()->randomElement(['Nike Dunk Low', 'Converse 70s', 'Compass Gazelle']),
            'price' => 55000,
            'notes' => null,
        ];
    }
}
