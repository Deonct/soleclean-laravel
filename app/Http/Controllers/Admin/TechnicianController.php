<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    /**
     * Display a listing of technicians.
     */
    public function index(): View
    {
        $technicians = Technician::query()
            ->withCount('bookingItems')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.technicians.index', compact('technicians'));
    }

    /**
     * Show the form for creating a new technician.
     */
    public function create(): View
    {
        return view('admin.technicians.create');
    }

    /**
     * Store a newly created technician.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'specialty' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('technicians', 'public')
            : null;

        Technician::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'phone' => $validated['phone'] ?? null,
            'photo' => $photoPath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.technicians.index')
            ->with('success', 'Teknisi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified technician.
     */
    public function edit(Technician $technician): View
    {
        return view('admin.technicians.edit', compact('technician'));
    }

    /**
     * Update the specified technician.
     */
    public function update(Request $request, Technician $technician): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'specialty' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $photoPath = $technician->photo;
        if ($request->hasFile('photo')) {
            if ($technician->photo) {
                Storage::disk('public')->delete($technician->photo);
            }
            $photoPath = $request->file('photo')->store('technicians', 'public');
        }

        $technician->update([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'phone' => $validated['phone'] ?? null,
            'photo' => $photoPath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.technicians.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    /**
     * Remove or deactivate the specified technician.
     */
    public function destroy(Technician $technician): RedirectResponse
    {
        if ($technician->bookingItems()->exists()) {
            $technician->update(['is_available' => false]);

            return redirect()
                ->route('admin.technicians.index')
                ->with('info', 'Teknisi memiliki riwayat pengerjaan sehingga statusnya diubah menjadi tidak tersedia.');
        }

        if ($technician->photo) {
            Storage::disk('public')->delete($technician->photo);
        }

        $technician->delete();

        return redirect()
            ->route('admin.technicians.index')
            ->with('success', 'Teknisi berhasil dihapus.');
    }
}
