@extends('layouts.app')

@section('title', 'Booking ' . $booking->booking_code . ' - Saffron & Sage')

@section('content')
    <div class="page-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h1 class="page-title">{{ $booking->customer_name }}</h1>
                <span class="badge {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
            </div>
            <p class="page-subtitle">
                <span class="mono code-chip">{{ $booking->booking_code }}</span>
                &nbsp;&middot;&nbsp; {{ $booking->event_type }} on {{ $booking->event_date->format('l, M d, Y') }}
            </p>
        </div>

        <div class="no-print" style="display: flex; gap: 0.55rem; flex-wrap: wrap;">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">&larr; All Bookings</a>
            <button type="button" class="btn btn-secondary" onclick="window.print()">Print Order</button>
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-primary">Edit Booking</a>
            <button type="button"
                    class="btn btn-ghost-danger"
                    onclick="openDeleteModal('{{ route('admin.bookings.destroy', $booking) }}', '{{ addslashes($booking->booking_code . ' (' . $booking->customer_name . ')') }}')">
                Delete
            </button>
        </div>
    </div>

    <div class="detail-layout">
        <div style="display: flex; flex-direction: column; gap: 1.15rem;">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Event Logistics</h2>
                    <span class="muted">{{ $booking->event_date->format('M d, Y') }}</span>
                </div>
                <div class="card-body">
                    <div class="dl-row">
                        <span class="dl-label">Event Type</span>
                        <span class="dl-value">{{ $booking->event_type }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Event Date</span>
                        <span class="dl-value tnum">{{ $booking->event_date->format('M d, Y') }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Venue</span>
                        <span class="dl-value">{{ $booking->venue }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Expected Guests</span>
                        <span class="dl-value tnum">{{ number_format($booking->guest_count) }} guests</span>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Menu Package &amp; Estimate</h2>
                    <span class="tnum" style="font-size: 1.05rem; font-weight: 750; color: var(--accent);">
                        ${{ number_format((float) $booking->estimated_cost, 2) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="dl-row">
                        <span class="dl-label">Selected Package</span>
                        <span class="dl-value">{{ $booking->menu_package }}</span>
                    </div>
                    @if (isset($menuPackages[$booking->menu_package]))
                        <div class="dl-row">
                            <span class="dl-label">Package Includes</span>
                            <span class="dl-value" style="max-width: 420px; font-weight: 500; color: var(--text-secondary);">
                                {{ $menuPackages[$booking->menu_package]['description'] }}
                            </span>
                        </div>
                    @endif
                    <div class="dl-row">
                        <span class="dl-label">Rate per Guest</span>
                        <span class="dl-value tnum">${{ number_format((float) ($booking->per_guest_rate ?? 0), 2) }} / guest</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Special Notes</span>
                        <span class="dl-value" style="max-width: 420px; font-weight: 500; color: var(--text-secondary);">
                            {{ $booking->notes ?: 'No special dietary or setup notes recorded.' }}
                        </span>
                    </div>
                </div>
            </section>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.15rem;">
            <section class="card no-print">
                <div class="card-header">
                    <h2 class="card-title">Booking Status</h2>
                    <span class="badge {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="display: flex; gap: 0.6rem; align-items: center;">
                        @csrf
                        @method('PATCH')
                        <select name="status" aria-label="Booking status" style="flex: 1;">
                            @foreach ($statuses as $key => $meta)
                                <option value="{{ $key }}" @selected($booking->status === $key)>{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Customer &amp; Contact</h2>
                </div>
                <div class="card-body">
                    <div class="dl-row">
                        <span class="dl-label">Booking Code</span>
                        <span class="dl-value mono">{{ $booking->booking_code }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Customer Name</span>
                        <span class="dl-value">{{ $booking->customer_name }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Email</span>
                        <span class="dl-value">
                            <a href="mailto:{{ $booking->customer_email }}" style="color: var(--accent);">{{ $booking->customer_email }}</a>
                        </span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Phone</span>
                        <span class="dl-value">{{ $booking->customer_phone }}</span>
                    </div>
                    <div class="dl-row">
                        <span class="dl-label">Recorded On</span>
                        <span class="dl-value tnum">{{ $booking->created_at->format('M d, Y g:i A') }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
