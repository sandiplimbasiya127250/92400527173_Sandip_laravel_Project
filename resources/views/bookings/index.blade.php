@extends('layouts.app')

@section('title', 'Catering Bookings - Saffron & Sage')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Event Catering Bookings</h1>
            <p class="page-subtitle">Track client orders, event schedules, guest counts, menu packages, and service status.</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            New Event Booking
        </a>
    </div>

    <section class="kpi-grid" aria-label="Booking metrics">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Total Orders</span>
                <span class="kpi-icon" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                        <rect x="9" y="3" width="6" height="4" rx="1" />
                    </svg>
                </span>
            </div>
            <div class="kpi-value tnum">{{ number_format($summary['total']) }}</div>
            <div class="kpi-hint">Recorded event bookings</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pending Review</span>
                <span class="kpi-icon" style="background: var(--warm-soft); color: var(--warm);" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
            </div>
            <div class="kpi-value tnum" style="color: var(--warm);">{{ number_format($summary['pending']) }}</div>
            <div class="kpi-hint">Awaiting confirmation</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Confirmed</span>
                <span class="kpi-icon" style="background: var(--success-soft); color: var(--success);" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 13 4 4L19 7" />
                    </svg>
                </span>
            </div>
            <div class="kpi-value tnum" style="color: var(--success);">{{ number_format($summary['confirmed']) }}</div>
            <div class="kpi-hint">Locked on calendar</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Upcoming Guests</span>
                <span class="kpi-icon" style="background: var(--accent-tint); color: var(--accent);" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
            </div>
            <div class="kpi-value tnum">{{ number_format($summary['upcoming_guests']) }}</div>
            <div class="kpi-hint">Active future events</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Active Pipeline</span>
                <span class="kpi-icon" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </span>
            </div>
            <div class="kpi-value tnum">${{ number_format($summary['pipeline_value'], 0) }}</div>
            <div class="kpi-hint">Excluding cancelled orders</div>
        </div>
    </section>

    <section class="card">
        @php
            $baseQuery = collect($filters)->except('status')->filter(fn ($v) => $v !== null && $v !== '')->all();
            $activeStatus = $filters['status'] ?? '';
            $hasActiveFilters = collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
        @endphp

        <div class="tabs-bar" aria-label="Quick filter by status">
            <a href="{{ route('admin.bookings.index', $baseQuery) }}" class="tab-pill {{ $activeStatus === '' ? 'active' : '' }}">
                All Orders
            </a>
            @foreach ($statuses as $key => $meta)
                <a href="{{ route('admin.bookings.index', array_merge($baseQuery, ['status' => $key])) }}"
                   class="tab-pill {{ $activeStatus === $key ? 'active' : '' }}">
                    {{ $meta['label'] }}
                </a>
            @endforeach
            <span class="muted tnum" style="margin-left: auto;">
                {{ $bookings->total() }} {{ \Illuminate\Support\Str::plural('booking', $bookings->total()) }}
            </span>
        </div>

        <div class="filter-bar">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="filter-grid">
                <div class="form-group">
                    <label for="search">Search Orders</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Customer, venue, package, or code...">
                </div>

                <div class="form-group">
                    <label for="event_date">Event Date</label>
                    <input type="date" id="event_date" name="event_date" value="{{ $filters['event_date'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label for="date_from">From Date</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label for="date_to">To Date</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $key => $meta)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>
                                {{ $meta['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: flex; gap: 0.45rem; align-items: center;">
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($bookings->isEmpty())
            <div class="card-body" style="text-align: center; padding: 3.5rem 1.5rem;">
                <p style="margin: 0 0 0.35rem; font-size: 1.02rem; font-weight: 700;">No catering bookings found</p>
                <p class="muted" style="margin: 0 0 1.25rem;">
                    Adjust your date or status filters, or create a new event order.
                </p>
                <div style="display: inline-flex; gap: 0.65rem; flex-wrap: wrap;">
                    @if ($hasActiveFilters)
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Clear Filters</a>
                    @endif
                    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">+ New Event Booking</a>
                </div>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Event &amp; Venue</th>
                        <th>Event Date</th>
                        <th>Guests &amp; Package</th>
                        <th style="text-align: right;">Estimated Cost</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($bookings as $booking)
                        @php
                            $initials = collect(explode(' ', trim($booking->customer_name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr>
                            <td>
                                <div class="customer-cell">
                                    <span class="avatar" aria-hidden="true">{{ $initials ?: 'CB' }}</span>
                                    <div>
                                        <div style="font-weight: 650; color: var(--text);">
                                            <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->customer_name }}</a>
                                        </div>
                                        <div class="muted">{{ $booking->customer_phone }} &middot; {{ $booking->customer_email }}</div>
                                        <div style="margin-top: 0.25rem;">
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="mono code-chip">{{ $booking->booking_code }}</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 650;">{{ $booking->event_type }}</div>
                                <div class="muted" style="max-width: 220px;">{{ $booking->venue }}</div>
                            </td>
                            <td style="white-space: nowrap;">
                                <div class="tnum" style="font-weight: 650;">{{ $booking->event_date->format('M d, Y') }}</div>
                                @if ($booking->event_date->isToday())
                                    <span class="date-tag today">Today</span>
                                @elseif ($booking->event_date->isFuture())
                                    <span class="date-tag upcoming">{{ $booking->event_date->diffForHumans() }}</span>
                                @else
                                    <span class="date-tag">Past event</span>
                                @endif
                            </td>
                            <td>
                                <div class="tnum" style="font-weight: 650;">{{ number_format($booking->guest_count) }} guests</div>
                                <div class="muted">{{ $booking->menu_package }}</div>
                            </td>
                            <td class="tnum" style="text-align: right; white-space: nowrap; font-weight: 700;">
                                ${{ number_format((float) $booking->estimated_cost, 2) }}
                            </td>
                            <td>
                                <span class="badge {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 0.3rem;">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-secondary btn-icon">View</a>
                                    <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-secondary btn-icon">Edit</a>
                                    <button type="button"
                                            class="btn btn-ghost-danger btn-icon"
                                            onclick="openDeleteModal('{{ route('admin.bookings.destroy', $booking) }}', '{{ addslashes($booking->booking_code . ' (' . $booking->customer_name . ')') }}')">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="pagination-wrap">
                    <span class="muted tnum">
                        Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
                    </span>
                    <div class="pagination-links">
                        @if ($bookings->onFirstPage())
                            <span class="page-link disabled">Previous</span>
                        @else
                            <a href="{{ $bookings->previousPageUrl() }}" class="page-link">Previous</a>
                        @endif

                        @foreach ($bookings->getUrlRange(1, $bookings->lastPage()) as $page => $url)
                            @if ($page == $bookings->currentPage())
                                <span class="page-link active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($bookings->hasMorePages())
                            <a href="{{ $bookings->nextPageUrl() }}" class="page-link">Next</a>
                        @else
                            <span class="page-link disabled">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection
