<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartRequest;
use App\Models\Cart;
use App\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the authenticated customer's booking cart.
     */
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->carts()
            ->with(['service.category', 'technician'])
            ->latest()
            ->get();

        $totalPrice = $cartItems->sum(fn (Cart $item): int => $item->service->price);

        return view('cart.index', compact('cartItems', 'totalPrice'));
    }

    /**
     * Add a scheduled shoe cleaning service to the customer's cart.
     */
    public function store(StoreCartRequest $request, ScheduleService $scheduleService): RedirectResponse
    {
        $validated = $request->validated();

        if (! $scheduleService->isSlotAvailable(
            (int) $validated['technician_id'],
            $validated['booking_date'],
            $validated['booking_time']
        )) {
            return back()
                ->withInput()
                ->withErrors(['booking_time' => 'Maaf, jadwal teknisi pada tanggal dan jam tersebut sudah terisi. Silakan pilih jam atau teknisi lain.']);
        }

        $alreadyInCart = $request->user()
            ->carts()
            ->where('technician_id', $validated['technician_id'])
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->exists();

        if ($alreadyInCart) {
            return back()
                ->withInput()
                ->withErrors(['booking_time' => 'Slot teknisi dan jam tersebut sudah ada di keranjang Anda.']);
        }

        $request->user()->carts()->create($validated);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Layanan berhasil ditambahkan ke keranjang booking.');
    }

    /**
     * Remove an item from the customer's cart.
     */
    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item dihapus dari keranjang.');
    }
}
