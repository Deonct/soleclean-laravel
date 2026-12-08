<?php

namespace App\Services;

use App\BookingStatus;
use App\Models\BookingItem;

class ScheduleService
{
    /**
     * Get booked time slots for a technician on a specific date.
     *
     * @return array<int, string>
     */
    public function bookedTimeSlots(int $technicianId, string $date): array
    {
        return BookingItem::query()
            ->where('technician_id', $technicianId)
            ->whereDate('booking_date', $date)
            ->whereHas('booking', function ($query): void {
                $query->where('booking_status', '!=', BookingStatus::Cancelled->value);
            })
            ->pluck('booking_time')
            ->values()
            ->all();
    }

    /**
     * Check whether a technician slot is available on the given date and time.
     */
    public function isSlotAvailable(int $technicianId, string $date, string $time): bool
    {
        return ! in_array($time, $this->bookedTimeSlots($technicianId, $date), true);
    }
}
