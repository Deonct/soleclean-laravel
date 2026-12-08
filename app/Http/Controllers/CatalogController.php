<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\Technician;
use App\Services\ScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the homepage and searchable shoe cleaning catalog.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount(['services' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $services = Service::query()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true)
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')->toString()));
            })
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $technicians = Technician::query()
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $latestReviews = Review::query()
            ->with(['user', 'service'])
            ->latest()
            ->take(6)
            ->get();

        return view('catalog.index', compact('categories', 'services', 'technicians', 'latestReviews'));
    }

    /**
     * Display the service detail page with schedule picker and customer reviews.
     */
    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        $service->load(['category', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $technicians = Technician::query()
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $timeSlots = Booking::TIME_SLOTS;

        return view('catalog.show', compact('service', 'technicians', 'timeSlots'));
    }

    /**
     * Return already-booked time slots for a technician on a given date.
     */
    public function availability(Request $request, ScheduleService $scheduleService): JsonResponse
    {
        $validated = $request->validate([
            'technician_id' => ['required', 'integer', 'exists:technicians,id'],
            'date' => ['required', 'date'],
        ]);

        return response()->json([
            'booked_slots' => $scheduleService->bookedTimeSlots(
                (int) $validated['technician_id'],
                $validated['date']
            ),
        ]);
    }
}
