<?php

namespace Database\Factories;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use App\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_code' => 'SC-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
            'user_id' => User::factory(),
            'total_price' => 55000,
            'payment_method' => 'bank_transfer',
            'payment_status' => PaymentStatus::Unpaid,
            'booking_status' => BookingStatus::Pending,
            'payment_proof' => null,
            'payment_notes' => null,
            'paid_at' => null,
            'notes' => null,
        ];
    }

    /**
     * Mark the booking as paid and completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::Paid,
            'booking_status' => BookingStatus::Completed,
            'paid_at' => now(),
        ]);
    }
}
