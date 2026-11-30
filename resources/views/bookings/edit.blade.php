@extends('layouts.app')

@section('title', 'Edit Booking ' . $booking->booking_code . ' - Saffron & Sage')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Booking <span class="mono" style="color: var(--accent);">{{ $booking->booking_code }}</span></h1>
            <p class="page-subtitle">Update event details, guest count, package selection, cost, or booking status.</p>
        </div>
        <div style="display: flex; gap: 0.6rem;">
            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-secondary">View Details</a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">&larr; All Bookings</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf
        @method('PUT')
        @include('bookings._form')

        <div style="display: flex; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
            <button type="button"
                    class="btn btn-ghost-danger"
                    onclick="openDeleteModal('{{ route('admin.bookings.destroy', $booking) }}', '{{ addslashes($booking->booking_code . ' (' . $booking->customer_name . ')') }}')">
                Delete Booking
            </button>

            <div style="display: flex; gap: 0.75rem;">
                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Booking</button>
            </div>
        </div>
    </form>
@endsection
