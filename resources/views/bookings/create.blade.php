@extends('layouts.app')

@section('title', 'New Catering Booking - Saffron & Sage')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Create Catering Booking</h1>
            <p class="page-subtitle">Record customer contact details, event logistics, menu selection, and cost estimate.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">&larr; Back to Bookings</a>
    </div>

    <form method="POST" action="{{ route('admin.bookings.store') }}">
        @csrf
        @include('bookings._form')

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Catering Booking</button>
        </div>
    </form>
@endsection
