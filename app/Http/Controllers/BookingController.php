<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a filterable list of catering bookings and summary metrics.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'event_date' => ['nullable', 'date'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'status' => ['nullable', 'string', Rule::in(array_keys(Booking::STATUSES))],
            'search' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'string', Rule::in(['event_asc', 'event_desc', 'newest', 'cost_desc'])],
        ]);

        $query = Booking::query()
            ->filterStatus($filters['status'] ?? null)
            ->filterEventDate(
                $filters['event_date'] ?? null,
                $filters['date_from'] ?? null,
                $filters['date_to'] ?? null
            )
            ->search($filters['search'] ?? null);

        $sort = $filters['sort'] ?? 'event_asc';
        match ($sort) {
            'event_desc' => $query->orderByDesc('event_date')->orderByDesc('id'),
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'cost_desc' => $query->orderByDesc('estimated_cost')->orderBy('event_date'),
            default => $query->orderBy('event_date')->orderByDesc('id'),
        };

        $bookings = $query->paginate(10)->withQueryString();

        $summary = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'upcoming_guests' => (int) Booking::whereDate('event_date', '>=', now()->format('Y-m-d'))
                ->whereNotIn('status', ['cancelled'])
                ->sum('guest_count'),
            'pipeline_value' => (float) Booking::whereNotIn('status', ['cancelled'])
                ->sum('estimated_cost'),
        ];

        return view('bookings.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'sort' => $sort,
            'summary' => $summary,
            'statuses' => Booking::STATUSES,
        ]);
    }

    /**
     * Show the form for creating a new catering booking.
     */
    public function create(): View
    {
        return view('bookings.create', [
            'booking' => new Booking([
                'status' => 'pending',
                'guest_count' => 50,
            ]),
            'eventTypes' => Booking::EVENT_TYPES,
            'menuPackages' => Booking::MENU_PACKAGES,
            'statuses' => Booking::STATUSES,
        ]);
    }

    /**
     * Store a newly created catering booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = Booking::create($request->validated());

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} for {$booking->customer_name} created successfully.");
    }

    /**
     * Display the specified catering booking details.
     */
    public function show(Booking $booking): View
    {
        return view('bookings.show', [
            'booking' => $booking,
            'menuPackages' => Booking::MENU_PACKAGES,
            'statuses' => Booking::STATUSES,
        ]);
    }

    /**
     * Show the form for editing an existing catering booking.
     */
    public function edit(Booking $booking): View
    {
        return view('bookings.edit', [
            'booking' => $booking,
            'eventTypes' => Booking::EVENT_TYPES,
            'menuPackages' => Booking::MENU_PACKAGES,
            'statuses' => Booking::STATUSES,
        ]);
    }

    /**
     * Update the specified catering booking.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->validated());

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} updated successfully.");
    }

    /**
     * Quickly update just the status of an existing booking.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Booking::STATUSES))],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status for {$booking->booking_code} updated to {$booking->status_label}.");
    }

    /**
     * Remove the specified catering booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $code = $booking->booking_code;
        $customer = $booking->customer_name;
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Booking {$code} ({$customer}) has been deleted.");
    }
}
