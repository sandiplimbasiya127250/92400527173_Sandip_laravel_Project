@extends('layouts.app')

@section('title', 'Book Catering Event - User Side')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Book a Catering Service</h1>
            <p class="page-subtitle">Submit a new catering order or look up an existing booking using your code, email, or phone.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Go to Admin Side &rarr;</a>
    </div>

    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">Find / Manage Your Booking</h2>
            <span class="muted">View, update, or delete an existing booking</span>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('user.index') }}" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: end;">
                <div class="form-group" style="flex: 1; min-width: 240px;">
                    <label for="lookup">Booking Code, Email, or Phone</label>
                    <input type="text" id="lookup" name="lookup" value="{{ $lookup }}"
                           placeholder="e.g., CAT-261127-XXXX or priya.nair@example.com">
                </div>
                <div style="display: flex; gap: 0.45rem;">
                    <button type="submit" class="btn btn-primary btn-sm">Find Booking</button>
                    @if ($lookup !== '')
                        <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                    @endif
                </div>
            </form>

            @if ($lookup !== '')
                @if ($foundBookings->isEmpty())
                    <p class="muted" style="margin: 1rem 0 0; color: var(--danger);">
                        No booking found matching "{{ $lookup }}".
                    </p>
                @else
                    <div class="table-wrap" style="margin-top: 1rem; border: 1px solid var(--border); border-radius: var(--radius-sm);">
                        <table>
                            <thead>
                            <tr>
                                <th>Code</th>
                                <th>Event &amp; Venue</th>
                                <th>Date</th>
                                <th>Guests &amp; Package</th>
                                <th style="text-align: right;">Cost</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($foundBookings as $item)
                                <tr>
                                    <td class="mono">{{ $item->booking_code }}</td>
                                    <td>
                                        <div style="font-weight: 650;">{{ $item->event_type }}</div>
                                        <div class="muted">{{ $item->venue }}</div>
                                    </td>
                                    <td class="tnum">{{ $item->event_date->format('M d, Y') }}</td>
                                    <td>
                                        <div class="tnum">{{ number_format($item->guest_count) }} guests</div>
                                        <div class="muted">{{ $item->menu_package }}</div>
                                    </td>
                                    <td class="tnum" style="text-align: right; font-weight: 700;">
                                        ${{ number_format((float) $item->estimated_cost, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; gap: 0.3rem;">
                                            <a href="{{ route('user.bookings.show', $item) }}" class="btn btn-secondary btn-icon">View</a>
                                            <a href="{{ route('user.bookings.edit', $item) }}" class="btn btn-secondary btn-icon">Edit</a>
                                            <button type="button"
                                                    class="btn btn-ghost-danger btn-icon"
                                                    onclick="openDeleteModal('{{ route('user.bookings.destroy', $item) }}', '{{ addslashes($item->booking_code) }}')">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </section>

    <form method="POST" action="{{ route('user.bookings.store') }}">
        @csrf
        @include('user._form')

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">Submit Catering Booking</button>
        </div>
    </form>
@endsection
