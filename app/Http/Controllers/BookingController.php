<?php

namespace App\Http\Controllers;

use App\BookingStatus;
use App\Models\Booking;
use App\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of the authenticated customer's bookings.
     */
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['items.service', 'items.technician'])
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Display booking details, payment proof upload, and review form.
     */
    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load(['items.service', 'items.technician', 'reviews']);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Upload or replace payment transfer proof for a booking.
     */
    public function uploadPaymentProof(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! $booking->canUploadPaymentProof()) {
            return back()->withErrors(['payment_proof' => 'Bukti pembayaran tidak dapat diunggah untuk status pesanan ini.']);
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'payment_proof.required' => 'Silakan pilih file bukti transfer.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format bukti transfer harus JPG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran maksimal bukti transfer 2 MB.',
        ]);

        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $path = $validated['payment_proof']->store('payment_proofs', 'public');

        $booking->update([
            'payment_proof' => $path,
            'payment_status' => PaymentStatus::PendingVerification,
            'payment_notes' => null,
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti transfer berhasil diunggah dan sedang menunggu verifikasi admin.');
    }

    /**
     * Allow customer to cancel a pending unpaid booking.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->booking_status !== BookingStatus::Pending || $booking->payment_status === PaymentStatus::Paid) {
            return back()->withErrors(['booking' => 'Pesanan yang sudah dibayar atau sedang diproses tidak dapat dibatalkan.']);
        }

        $booking->update([
            'booking_status' => BookingStatus::Cancelled,
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
