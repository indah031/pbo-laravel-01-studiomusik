<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'studio', 'equipments'])->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $studios = Studio::where('status', 'available')->get();
        $equipments = Equipment::where('stock', '>', 0)->get();
        return view('bookings.create', compact('studios', 'equipments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studio_id' => 'required|exists:studios,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'duration_hours' => 'required|integer|min:1|max:12',
            'notes' => 'nullable|string',
            'equipments' => 'nullable|array',
            'equipments.*' => 'exists:equipment,id',
        ]);

        $studio = Studio::findOrFail($validated['studio_id']);
        $totalPrice = $studio->calculateBaseCost($validated['duration_hours']);

        $booking = Booking::create([
            'user_id' => Auth::id() ?? 1,
            'studio_id' => $studio->id,
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'duration_hours' => $validated['duration_hours'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        if (!empty($validated['equipments'])) {
            $equipmentTotal = 0;
            foreach ($validated['equipments'] as $equipmentId) {
                $equipment = Equipment::find($equipmentId);
                if ($equipment && $equipment->isAvailable(1)) {
                    $subtotal = $equipment->rental_price;
                    $booking->equipments()->attach($equipment->id, [
                        'quantity' => 1,
                        'subtotal' => $subtotal,
                    ]);
                    $equipmentTotal += $subtotal;
                }
            }
            $booking->update(['total_price' => $totalPrice + $equipmentTotal]);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking studio musik berhasil dibuat!');
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'studio', 'equipments']);
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Status booking berhasil diperbarui!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Data booking berhasil dihapus!');
    }
}
