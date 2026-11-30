@extends('layouts.app')

@section('title', 'Edit Booking ' . $booking->booking_code . ' - User Side')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Update Booking <span class="mono" style="color: var(--accent);">{{ $booking->booking_code }}</span></h1>
            <p class="page-subtitle">Modify your catering event details.</p>
        </div>
        <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-secondary">&larr; Back</a>
    </div>

    <form method="POST" action="{{ route('user.bookings.update', $booking) }}">
        @csrf
        @method('PUT')
        @include('user._form')

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
            <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
@endsection
