@php
    $isEdit = $booking->exists;
    $selectedPackage = old('menu_package', $booking->menu_package);
    $selectedEventType = old('event_type', $booking->event_type);
    $eventDateValue = old('event_date', $booking->event_date?->format('Y-m-d'));
@endphp

<div class="card" style="margin-bottom: 1.15rem;">
    <div class="card-header">
        <h2 class="card-title"><span class="step-badge">1</span> Customer Details</h2>
        <span class="muted">Name and contact details</span>
    </div>
    <div class="card-body form-grid">
        <div class="form-group full">
            <label for="customer_name">Customer Name <span class="required-star">*</span></label>
            <input type="text" id="customer_name" name="customer_name"
                   value="{{ old('customer_name', $booking->customer_name) }}"
                   placeholder="e.g., Priya Nair"
                   class="@error('customer_name') input-error @enderror" required maxlength="120">
            @error('customer_name') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="customer_email">Email Address <span class="required-star">*</span></label>
            <input type="email" id="customer_email" name="customer_email"
                   value="{{ old('customer_email', $booking->customer_email) }}"
                   placeholder="you@example.com"
                   class="@error('customer_email') input-error @enderror" required maxlength="150">
            @error('customer_email') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="customer_phone">Phone Number <span class="required-star">*</span></label>
            <input type="tel" id="customer_phone" name="customer_phone"
                   value="{{ old('customer_phone', $booking->customer_phone) }}"
                   placeholder="+1 (555) 234-5678"
                   class="@error('customer_phone') input-error @enderror" required maxlength="25">
            @error('customer_phone') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.15rem;">
    <div class="card-header">
        <h2 class="card-title"><span class="step-badge">2</span> Event Details</h2>
        <span class="muted">Event type, date, venue, and guest count</span>
    </div>
    <div class="card-body form-grid">
        <div class="form-group">
            <label for="event_type">Event Type <span class="required-star">*</span></label>
            <select id="event_type" name="event_type" class="@error('event_type') input-error @enderror" required>
                <option value="">Select event type...</option>
                @foreach ($eventTypes as $type)
                    <option value="{{ $type }}" @selected($selectedEventType === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('event_type') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="event_date">Event Date <span class="required-star">*</span></label>
            <input type="date" id="event_date" name="event_date"
                   value="{{ $eventDateValue }}"
                   @if (!$isEdit) min="{{ now()->format('Y-m-d') }}" @endif
                   class="@error('event_date') input-error @enderror" required>
            <span class="help-text">Must be today ({{ now()->format('M d, Y') }}) or a future date.</span>
            @error('event_date') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="venue">Venue <span class="required-star">*</span></label>
            <input type="text" id="venue" name="venue"
                   value="{{ old('venue', $booking->venue) }}"
                   placeholder="e.g., Harborview Garden Villa"
                   class="@error('venue') input-error @enderror" required maxlength="255">
            @error('venue') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="guest_count">Expected Number of Guests <span class="required-star">*</span></label>
            <input type="number" id="guest_count" name="guest_count"
                   value="{{ old('guest_count', $booking->guest_count) }}"
                   min="1" max="10000" step="1"
                   class="@error('guest_count') input-error @enderror" required>
            <span class="help-text">Enter between 1 and 10,000 guests.</span>
            @error('guest_count') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <h2 class="card-title"><span class="step-badge">3</span> Menu Package &amp; Estimated Cost</h2>
        <span class="tnum" id="liveEstimateBadge" style="font-weight: 750; color: var(--accent);">
            Estimated Cost: $0.00
        </span>
    </div>
    <div class="card-body form-grid">
        <div class="form-group full">
            <label for="menu_package">Selected Menu / Package <span class="required-star">*</span></label>
            <select id="menu_package" name="menu_package" class="@error('menu_package') input-error @enderror" required>
                <option value="">Select a catering package...</option>
                @foreach ($menuPackages as $name => $meta)
                    <option value="{{ $name }}"
                            data-rate="{{ $meta['per_guest'] }}"
                            data-desc="{{ $meta['description'] }}"
                            @selected($selectedPackage === $name)>
                        {{ $name }} (${{ number_format($meta['per_guest'], 2) }} / guest)
                    </option>
                @endforeach
            </select>
            <span id="userPackageDesc" class="help-text">
                Select a package to see included items and estimated cost.
            </span>
            @error('menu_package') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group full">
            <label for="notes">Special Requests / Notes</label>
            <textarea id="notes" name="notes" rows="2" maxlength="1000"
                      placeholder="Optional dietary preferences or setup notes..."
                      class="@error('notes') input-error @enderror">{{ old('notes', $booking->notes) }}</textarea>
            @error('notes') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const pkg = document.getElementById('menu_package');
        const guests = document.getElementById('guest_count');
        const descEl = document.getElementById('userPackageDesc');
        const badge = document.getElementById('liveEstimateBadge');

        function refreshEstimate() {
            const option = pkg.options[pkg.selectedIndex];
            const rate = parseFloat(option?.dataset?.rate || '0');
            const desc = option?.dataset?.desc || '';
            const count = parseInt(guests.value || '0', 10);

            descEl.textContent = desc || 'Select a package to see included items and estimated cost.';

            if (rate > 0 && count > 0) {
                const total = (rate * count).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                badge.textContent = 'Estimated Cost: $' + total;
            } else {
                badge.textContent = 'Estimated Cost: $0.00';
            }
        }

        pkg.addEventListener('change', refreshEstimate);
        guests.addEventListener('input', refreshEstimate);
        refreshEstimate();
    })();
</script>
@endpush
