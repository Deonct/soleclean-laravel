<?php

namespace App\Http\Controllers\Admin;

use App\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display all customer bookings with status and search filters.
     */
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['user', 'items.service', 'items.technician'])
            ->when($request->filled('payment_status'), function ($query) use ($request): void {
                $query->where('payment_status', $request->string('payment_status')->toString());
            })
            ->when($request->filled('booking_status'), function ($query) use ($request): void {
                $query->where('booking_status', $request->string('booking_status')->toString());
            })
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search): void {
                            $u->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $paymentStatuses = PaymentStatus::cases();
        $bookingStatuses = BookingStatus::cases();

        return view('admin.bookings.index', compact('bookings', 'paymentStatuses', 'bookingStatuses'));
    }

    /**
     * Display detailed booking view for admin review and actions.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['user', 'items.service', 'items.technician', 'reviews.user']);
        $bookingStatuses = BookingStatus::cases();

        return view('admin.bookings.show', compact('booking', 'bookingStatuses'));
    }

    /**
     * Verify manual bank transfer proof and mark booking as paid.
     */
    public function verifyPayment(Booking $booking): RedirectResponse
    {
        if (! $booking->payment_proof) {
            return back()->withErrors(['payment' => 'Belum ada bukti transfer yang diunggah oleh pelanggan.']);
        }

        $booking->update([
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
            'payment_notes' => null,
            'booking_status' => $booking->booking_status === BookingStatus::Pending
                ? BookingStatus::Confirmed
                : $booking->booking_status,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran berhasil diverifikasi sebagai Lunas.');
    }

    /**
     * Reject manual bank transfer proof with an admin reason.
     */
    public function rejectPayment(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'payment_notes' => ['required', 'string', 'max:500'],
        ], [
            'payment_notes.required' => 'Mohon isi alasan penolakan bukti transfer.',
        ]);

        $booking->update([
            'payment_status' => PaymentStatus::Rejected,
            'payment_notes' => $validated['payment_notes'],
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Bukti transfer ditolak. Pelanggan dapat mengunggah ulang bukti yang valid.');
    }

    /**
     * Update the shoe cleaning progress status.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'booking_status' => ['required', Rule::enum(BookingStatus::class)],
        ]);

        $booking->update([
            'booking_status' => BookingStatus::from($validated['booking_status']),
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Status pengerjaan booking berhasil diperbarui.');
    }
}
