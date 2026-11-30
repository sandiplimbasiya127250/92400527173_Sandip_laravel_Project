@extends('layouts.app')

@section('title', 'Booking ' . $booking->booking_code . ' - User Side')

@section('content')
    <div class="page-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h1 class="page-title">{{ $booking->customer_name }}</h1>
                <span class="badge {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
            </div>
            <p class="page-subtitle">
                <span class="mono code-chip">{{ $booking->booking_code }}</span>
                &nbsp;&middot;&nbsp; {{ $booking->event_type }} on {{ $booking->event_date->format('M d, Y') }}
            </p>
        </div>

        <div style="display: flex; gap: 0.55rem; flex-wrap: wrap;">
            <a href="{{ route('user.index') }}" class="btn btn-secondary">&larr; Back</a>
            <a href="{{ route('user.bookings.edit', $booking) }}" class="btn btn-primary">Edit Booking</a>
            <button type="button"
                    class="btn btn-ghost-danger"
                    onclick="openDeleteModal('{{ route('user.bookings.destroy', $booking) }}', '{{ addslashes($booking->booking_code . ' (' . $booking->customer_name . ')') }}')">
                Delete
            </button>
        </div>
    </div>

    <div class="detail-layout">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Event &amp; Menu Summary</h2>
                <span class="tnum" style="font-weight: 750; color: var(--accent);">
                    ${{ number_format((float) $booking->estimated_cost, 2) }}
                </span>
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
                <div class="dl-row">
                    <span class="dl-label">Selected Package</span>
                    <span class="dl-value">{{ $booking->menu_package }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-label">Notes</span>
                    <span class="dl-value" style="max-width: 380px; font-weight: 500; color: var(--text-secondary);">
                        {{ $booking->notes ?: 'None' }}
                    </span>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Customer Contact</h2>
            </div>
            <div class="card-body">
                <div class="dl-row">
                    <span class="dl-label">Booking Code</span>
                    <span class="dl-value mono">{{ $booking->booking_code }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-label">Name</span>
                    <span class="dl-value">{{ $booking->customer_name }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-label">Email</span>
                    <span class="dl-value">{{ $booking->customer_email }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-label">Phone</span>
                    <span class="dl-value">{{ $booking->customer_phone }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-label">Status</span>
                    <span class="dl-value">
                        <span class="badge {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                    </span>
                </div>
            </div>
        </section>
    </div>
@endsection
