<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerBookingRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserBookingController extends Controller
{
    /**
     * User Side home: Book an event + look up an existing booking.
     */
    public function index(Request $request): View
    {
        $lookup = trim((string) $request->query('lookup', ''));
        $foundBookings = collect();

        if ($lookup !== '') {
            $foundBookings = Booking::query()
                ->whereRaw('UPPER(booking_code) = ?', [strtoupper($lookup)])
                ->orWhereRaw('LOWER(customer_email) = ?', [strtolower($lookup)])
                ->orWhere('customer_phone', $lookup)
                ->orderByDesc('id')
                ->get();
        }

        return view('user.index', [
            'booking' => new Booking(['guest_count' => 50]),
            'eventTypes' => Booking::EVENT_TYPES,
            'menuPackages' => Booking::MENU_PACKAGES,
            'lookup' => $lookup,
            'foundBookings' => $foundBookings,
        ]);
    }

    /**
     * Store a new booking submitted from the User Side.
     */
    public function store(CustomerBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $perGuest = Booking::MENU_PACKAGES[$data['menu_package']]['per_guest'];

        $booking = Booking::create([
            ...$data,
            'estimated_cost' => round($perGuest * (int) $data['guest_count'], 2),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} submitted successfully!");
    }

    /**
     * View a booking on the User Side.
     */
    public function show(Booking $booking): View
    {
        return view('user.show', [
            'booking' => $booking,
            'menuPackages' => Booking::MENU_PACKAGES,
        ]);
    }

    /**
     * Edit form for a booking on the User Side.
     */
    public function edit(Booking $booking): View
    {
        return view('user.edit', [
            'booking' => $booking,
            'eventTypes' => Booking::EVENT_TYPES,
            'menuPackages' => Booking::MENU_PACKAGES,
        ]);
    }

    /**
     * Update a booking from the User Side.
     */
    public function update(CustomerBookingRequest $request, Booking $booking): RedirectResponse
    {
        $data = $request->validated();
        $perGuest = Booking::MENU_PACKAGES[$data['menu_package']]['per_guest'];

        $booking->update([
            ...$data,
            'estimated_cost' => round($perGuest * (int) $data['guest_count'], 2),
        ]);

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} updated successfully.");
    }

    /**
     * Delete a booking from the User Side.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $code = $booking->booking_code;
        $booking->delete();

        return redirect()
            ->route('user.index')
            ->with('success', "Booking {$code} has been deleted.");
    }
}
