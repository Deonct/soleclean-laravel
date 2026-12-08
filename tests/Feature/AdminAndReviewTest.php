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
use Tests\TestCase;

class AdminAndReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_verify_payment_and_update_booking_status(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create([
            'payment_status' => PaymentStatus::PendingVerification,
            'booking_status' => BookingStatus::Pending,
            'payment_proof' => 'payment_proofs/sample.jpg',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.verify-payment', $booking))
            ->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame(PaymentStatus::Paid, $booking->payment_status);
        $this->assertSame(BookingStatus::Confirmed, $booking->booking_status);
        $this->assertNotNull($booking->paid_at);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking), [
                'booking_status' => BookingStatus::Completed->value,
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $this->assertSame(BookingStatus::Completed, $booking->fresh()->booking_status);
    }

    public function test_customer_can_only_submit_review_after_booking_is_completed(): void
    {
        $customer = User::factory()->create();
        $service = Service::factory()->create();
        $technician = Technician::factory()->create();

        $pendingBooking = Booking::factory()->create([
            'user_id' => $customer->id,
            'booking_status' => BookingStatus::InProgress,
        ]);

        BookingItem::factory()->create([
            'booking_id' => $pendingBooking->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
        ]);

        $this->actingAs($customer)
            ->post(route('reviews.store', $pendingBooking), [
                'service_id' => $service->id,
                'rating' => 5,
                'comment' => 'Belum selesai tapi coba review',
            ])
            ->assertSessionHasErrors('review');

        $pendingBooking->update(['booking_status' => BookingStatus::Completed]);

        $this->actingAs($customer)
            ->post(route('reviews.store', $pendingBooking), [
                'service_id' => $service->id,
                'rating' => 5,
                'comment' => 'Bersih maksimal!',
            ])
            ->assertRedirect(route('bookings.show', $pendingBooking));

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $pendingBooking->id,
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'rating' => 5,
            'comment' => 'Bersih maksimal!',
        ]);
    }

    public function test_admin_dashboard_renders_revenue_summary(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->completed()->create(['total_price' => 125000]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('125.000');
    }
}
