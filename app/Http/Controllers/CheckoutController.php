<?php

namespace App\Http\Controllers;

use App\BookingStatus;
use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Booking;
use App\Models\Cart;
use App\PaymentStatus;
use App\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the checkout summary and manual bank transfer instructions.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()
            ->carts()
            ->with(['service', 'technician'])
            ->latest()
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('catalog.index')
                ->with('info', 'Keranjang Anda masih kosong. Silakan pilih layanan cuci sepatu terlebih dahulu.');
        }

        $totalPrice = $cartItems->sum(fn (Cart $item): int => $item->service->price);

        return view('checkout.index', compact('cartItems', 'totalPrice'));
    }

    /**
     * Convert cart items into a booking and optionally store uploaded payment proof.
     */
    public function store(StoreCheckoutRequest $request, ScheduleService $scheduleService): RedirectResponse
    {
        $user = $request->user();
        $cartItems = $user->carts()->with(['service', 'technician'])->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('catalog.index')
                ->with('info', 'Keranjang Anda kosong.');
        }

        $seenSlots = [];
        foreach ($cartItems as $item) {
            $slotKey = "{$item->technician_id}-{$item->booking_date->toDateString()}-{$item->booking_time}";
            if (in_array($slotKey, $seenSlots, true)) {
                return redirect()
                    ->route('cart.index')
                    ->withErrors(['cart' => "Terdapat jadwal ganda untuk teknisi {$item->technician->name} pada {$item->booking_date->format('d M Y')} jam {$item->booking_time}."]);
            }
            $seenSlots[] = $slotKey;

            if (! $scheduleService->isSlotAvailable(
                $item->technician_id,
                $item->booking_date->toDateString(),
                $item->booking_time
            )) {
                return redirect()
                    ->route('cart.index')
                    ->withErrors(['cart' => "Jadwal teknisi {$item->technician->name} pada {$item->booking_date->format('d M Y')} jam {$item->booking_time} baru saja dipesan pelanggan lain. Silakan ubah jadwal."]);
            }
        }

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $booking = DB::transaction(function () use ($user, $cartItems, $proofPath, $request): Booking {
            $totalPrice = $cartItems->sum(fn (Cart $item): int => $item->service->price);

            $booking = Booking::create([
                'booking_code' => 'SC-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'payment_method' => 'bank_transfer',
                'payment_status' => $proofPath ? PaymentStatus::PendingVerification : PaymentStatus::Unpaid,
                'booking_status' => BookingStatus::Pending,
                'payment_proof' => $proofPath,
                'notes' => $request->validated('notes'),
            ]);

            foreach ($cartItems as $item) {
                $booking->items()->create([
                    'service_id' => $item->service_id,
                    'technician_id' => $item->technician_id,
                    'booking_date' => $item->booking_date->toDateString(),
                    'booking_time' => $item->booking_time,
                    'shoe_brand' => $item->shoe_brand,
                    'price' => $item->service->price,
                    'notes' => $item->notes,
                ]);
            }

            $user->carts()->delete();

            return $booking;
        });

        $message = $proofPath
            ? 'Booking berhasil dibuat! Bukti transfer Anda sedang menunggu verifikasi admin.'
            : 'Booking berhasil dibuat! Silakan lakukan transfer dan unggah bukti pembayaran Anda.';

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', $message);
    }
}
