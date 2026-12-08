<?php

namespace Tests\Feature;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Service;
use App\Models\Technician;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_homepage_displays_active_services_and_filters_by_category(): void
    {
        $deepClean = Category::factory()->create(['name' => 'Deep Clean', 'slug' => 'deep-clean']);
        $repaint = Category::factory()->create(['name' => 'Repaint', 'slug' => 'repaint']);

        Service::factory()->create([
            'category_id' => $deepClean->id,
            'name' => 'Deep Clean Signature',
            'is_active' => true,
        ]);

        Service::factory()->create([
            'category_id' => $repaint->id,
            'name' => 'Repaint Upper',
            'is_active' => true,
        ]);

        Service::factory()->create([
            'category_id' => $deepClean->id,
            'name' => 'Hidden Service',
            'is_active' => false,
        ]);

        $response = $this->get(route('catalog.index'));
        $response->assertOk()
            ->assertSee('Deep Clean Signature')
            ->assertSee('Repaint Upper')
            ->assertDontSee('Hidden Service');

        $filtered = $this->get(route('catalog.index', ['category' => 'deep-clean']));
        $filtered->assertOk()
            ->assertSee('Deep Clean Signature')
            ->assertDontSee('Repaint Upper');
    }

    public function test_availability_endpoint_returns_booked_slots_excluding_cancelled_bookings(): void
    {
        $technician = Technician::factory()->create();
        $service = Service::factory()->create();
        $date = now()->addDays(2)->toDateString();

        $activeBooking = Booking::factory()->create(['booking_status' => BookingStatus::Confirmed]);
        BookingItem::factory()->create([
            'booking_id' => $activeBooking->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
            'booking_date' => $date,
            'booking_time' => '09:00',
        ]);

        $cancelledBooking = Booking::factory()->create(['booking_status' => BookingStatus::Cancelled]);
        BookingItem::factory()->create([
            'booking_id' => $cancelledBooking->id,
            'service_id' => $service->id,
            'technician_id' => $technician->id,
            'booking_date' => $date,
            'booking_time' => '11:00',
        ]);

        $response = $this->getJson(route('catalog.availability', [
            'technician_id' => $technician->id,
            'date' => $date,
        ]));

        $response->assertOk()
            ->assertJson([
                'booked_slots' => ['09:00'],
            ]);
    }
}
