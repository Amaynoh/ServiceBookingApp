<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Affiche la liste des réservations
     */
    public function index()
    {
        $bookings = Booking::with('service')->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $services = Service::all();
        return view('bookings.create', compact('services'));
    }

    /**
     * Enregistre une nouvelle réservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'nullable|string|in:pending,confirmed',
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Réservation créée avec succès.');
    }

    /**
     * Affiche les détails d'une réservation
     */
    public function show(Booking $booking)
    {
        // Charge le service associé (sécurité)
        $booking->load('service');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit(Booking $booking)
    {
        $services = Service::all();
        return view('bookings.edit', compact('booking', 'services'));
    }

    /**
     * Mise à jour d'une réservation
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'nullable|string|in:pending,confirmed',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Réservation mise à jour avec succès.');
    }

    /**
     * Suppression d'une réservation
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Réservation supprimée avec succès.');
    }
}
