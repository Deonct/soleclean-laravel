<?php

namespace App\Http\Controllers\Admin;

use App\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\PaymentStatus;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin revenue analytics dashboard.
     */
    public function index(): View
    {
        $totalRevenue = (int) Booking::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->sum('total_price');

        $monthlyRevenue = (int) Booking::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');

        $pendingVerifications = Booking::query()
            ->where('payment_status', PaymentStatus::PendingVerification)
            ->count();

        $activeBookings = Booking::query()
            ->whereIn('booking_status', [
                BookingStatus::Pending->value,
                BookingStatus::Confirmed->value,
                BookingStatus::InProgress->value,
            ])
            ->count();

        $paidBookings = Booking::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['total_price', 'created_at']);

        $monthlyBuckets = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyBuckets[$month->format('Y-m')] = [
                'label' => $month->translatedFormat('M Y'),
                'total' => 0,
            ];
        }

        foreach ($paidBookings as $paidBooking) {
            $key = $paidBooking->created_at->format('Y-m');
            if (isset($monthlyBuckets[$key])) {
                $monthlyBuckets[$key]['total'] += $paidBooking->total_price;
            }
        }

        $chartLabels = array_column($monthlyBuckets, 'label');
        $chartRevenues = array_column($monthlyBuckets, 'total');

        $statusCounts = [];
        foreach (BookingStatus::cases() as $status) {
            $statusCounts[] = [
                'label' => $status->label(),
                'count' => Booking::query()->where('booking_status', $status)->count(),
            ];
        }

        $topServices = Service::query()
            ->withCount('bookingItems')
            ->orderByDesc('booking_items_count')
            ->take(5)
            ->get();

        $recentBookings = Booking::query()
            ->with(['user', 'items.service'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'monthlyRevenue',
            'pendingVerifications',
            'activeBookings',
            'chartLabels',
            'chartRevenues',
            'statusCounts',
            'topServices',
            'recentBookings'
        ));
    }
}
