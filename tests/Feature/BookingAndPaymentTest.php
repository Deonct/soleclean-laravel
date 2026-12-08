<?php

namespace Tests\Feature;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Service;
use App\Models\Technician;
use App\Models\User;
use App\PaymentStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_service_to_cart_and_checkout_with_payment_proof(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create();
        $service = Service::factory()->create(['price' => 65000]);
        $technician = Technician::factory()->create();
        $date = now()->addDay()->toDateString();

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'service_id' => $service->id,
                'technician_id' => $technician->id,
                'booking_date' => $date,
                'booking_time' => '13:00',
                'shoe_brand' => 'Adidas Samba',
                'notes' => 'Noda lumpur di tumit',
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
            'booking_time' => '13:00',
        ]);

        $proof = UploadedFile::fake()->image('transfer-bca.jpg');

        $response = $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'payment_proof' => $proof,
                'notes' => 'Diantar jam 12.45',
            ]);

        $booking = Booking::first();
        $this->assertNotNull($booking);
        $response->assertRedirect(route('bookings.show', $booking));

        $this->assertSame(65000, $booking->total_price);
        $this->assertSame(PaymentStatus::PendingVerification, $booking->payment_status);
        $this->assertSame(BookingStatus::Pending, $booking->booking_status);
        $this->assertNotNull($booking->payment_proof);

        Storage::disk('public')->assertExists($booking->payment_proof);
        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseHas('booking_items', [
            'booking_id' => $booking->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
            'booking_time' => '13:00',
            'price' => 65000,
        ]);
    }

    public function test_double_booking_same_technician_date_and_time_is_rejected(): void
    {
        $customer = User::factory()->create();
        $service = Service::factory()->create();
        $technician = Technician::factory()->create();
        $date = now()->addDays(3)->toDateString();

        $existingBooking = Booking::factory()->create([
            'booking_status' => BookingStatus::Confirmed,
        ]);

        BookingItem::factory()->create([
            'booking_id' => $existingBooking->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
            'booking_date' => $date,
            'booking_time' => '15:00',
        ]);

        $response = $this->actingAs($customer)
            ->post(route('cart.store'), [
                'service_id' => $service->id,
                'technician_id' => $technician->id,
                'booking_date' => $date,
                'booking_time' => '15:00',
            ]);

        $response->assertSessionHasErrors('booking_time');
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_customer_cannot_view_another_customers_booking(): void
    {
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherCustomer)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();
    }
}
