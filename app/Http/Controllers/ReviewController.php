<?php

namespace App\Http\Controllers;

use App\BookingStatus;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store or update a customer review for a completed booking item.
     */
    public function store(StoreReviewRequest $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->booking_status !== BookingStatus::Completed) {
            return back()->withErrors(['review' => 'Ulasan hanya dapat diberikan setelah layanan selesai dikerjakan.']);
        }

        $validated = $request->validated();

        $serviceInBooking = $booking->items()
            ->where('service_id', $validated['service_id'])
            ->exists();

        if (! $serviceInBooking) {
            return back()->withErrors(['review' => 'Layanan tidak ditemukan pada pesanan ini.']);
        }

        Review::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'user_id' => $request->user()->id,
                'service_id' => $validated['service_id'],
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}
