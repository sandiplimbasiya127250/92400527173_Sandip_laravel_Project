@php
    $isEdit = $booking->exists;
    $selectedPackage = old('menu_package', $booking->menu_package);
    $selectedEventType = old('event_type', $booking->event_type);
    $selectedStatus = old('status', $booking->status ?? 'pending');
    $eventDateValue = old('event_date', $booking->event_date?->format('Y-m-d'));
@endphp

<div class="card" style="margin-bottom: 1.15rem;">
    <div class="card-header">
        <h2 class="card-title"><span class="step-badge">1</span> Customer Details</h2>
        <span class="muted">Primary contact for the order</span>
    </div>
    <div class="card-body form-grid">
        <div class="form-group full">
            <label for="customer_name">Customer Full Name <span class="required-star">*</span></label>
            <input type="text" id="customer_name" name="customer_name"
                   value="{{ old('customer_name', $booking->customer_name) }}"
                   placeholder="e.g., Priya Nair or Vertex Tech Inc."
                   class="@error('customer_name') input-error @enderror" required maxlength="120">
            @error('customer_name') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="customer_email">Email Address <span class="required-star">*</span></label>
            <input type="email" id="customer_email" name="customer_email"
                   value="{{ old('customer_email', $booking->customer_email) }}"
                   placeholder="customer@example.com"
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
        <span class="muted">Schedule, venue, and expected attendance</span>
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
            <span class="help-text">
                @if ($isEdit)
                    Changing the date requires today or a future date.
                @else
                    Must be today ({{ now()->format('M d, Y') }}) or a future date.
                @endif
            </span>
            @error('event_date') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="venue">Venue / Location <span class="required-star">*</span></label>
            <input type="text" id="venue" name="venue"
                   value="{{ old('venue', $booking->venue) }}"
                   placeholder="e.g., Grand Central Ballroom, Suite 400"
                   class="@error('venue') input-error @enderror" required maxlength="255">
            @error('venue') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="guest_count">Expected Number of Guests <span class="required-star">*</span></label>
            <input type="number" id="guest_count" name="guest_count"
                   value="{{ old('guest_count', $booking->guest_count) }}"
                   min="1" max="10000" step="1"
                   class="@error('guest_count') input-error @enderror" required>
            <span class="help-text">Valid range: 1 to 10,000 guests.</span>
            @error('guest_count') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <h2 class="card-title"><span class="step-badge">3</span> Menu Package, Pricing &amp; Status</h2>
        <span class="muted">Select menu tier and confirm order estimate</span>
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
            <span id="packageDescription" class="help-text">
                @if ($selectedPackage && isset($menuPackages[$selectedPackage]))
                    {{ $menuPackages[$selectedPackage]['description'] }}
                @else
                    Choose a package to preview included items and auto-calculate estimated cost.
                @endif
            </span>
            @error('menu_package') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="estimated_cost">Estimated Cost ($) <span class="required-star">*</span></label>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="number" id="estimated_cost" name="estimated_cost"
                       value="{{ old('estimated_cost', $booking->estimated_cost) }}"
                       min="0" max="9999999.99" step="0.01"
                       class="tnum @error('estimated_cost') input-error @enderror" required>
                <button type="button" id="recalculateCostBtn" class="btn btn-secondary btn-sm" title="Calculate from package rate x guests">
                    Auto-Calc
                </button>
            </div>
            <span class="help-text">Auto-updates from package rate &times; guest count; editable for custom add-ons.</span>
            @error('estimated_cost') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="status">Booking Status <span class="required-star">*</span></label>
            <select id="status" name="status" class="@error('status') input-error @enderror" required>
                @foreach ($statuses as $key => $meta)
                    <option value="{{ $key }}" @selected($selectedStatus === $key)>
                        {{ $meta['label'] }}
                    </option>
                @endforeach
            </select>
            @error('status') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group full">
            <label for="notes">Special Requests / Dietary Notes</label>
            <textarea id="notes" name="notes" rows="3" maxlength="1000"
                      placeholder="Allergies, vegan counts, setup schedule, equipment needs..."
                      class="@error('notes') input-error @enderror">{{ old('notes', $booking->notes) }}</textarea>
            @error('notes') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const packageSelect = document.getElementById('menu_package');
        const guestInput = document.getElementById('guest_count');
        const costInput = document.getElementById('estimated_cost');
        const descEl = document.getElementById('packageDescription');
        const recalcBtn = document.getElementById('recalculateCostBtn');

        let costManuallyEdited = {{ $isEdit || old('estimated_cost') !== null ? 'true' : 'false' }};

        function computeEstimate(force) {
            const selectedOption = packageSelect.options[packageSelect.selectedIndex];
            const rate = parseFloat(selectedOption?.dataset?.rate || '0');
            const desc = selectedOption?.dataset?.desc || '';
            const guests = parseInt(guestInput.value || '0', 10);

            if (desc) {
                descEl.textContent = desc;
            } else {
                descEl.textContent = 'Choose a package to preview included items and auto-calculate estimated cost.';
            }

            if ((force || !costManuallyEdited) && rate > 0 && guests > 0) {
                costInput.value = (rate * guests).toFixed(2);
            }
        }

        costInput.addEventListener('input', function () {
            costManuallyEdited = true;
        });

        packageSelect.addEventListener('change', function () {
            computeEstimate(false);
        });

        guestInput.addEventListener('input', function () {
            computeEstimate(false);
        });

        recalcBtn.addEventListener('click', function () {
            costManuallyEdited = false;
            computeEstimate(true);
        });

        if (!costManuallyEdited) {
            computeEstimate(false);
        }
    })();
</script>
@endpush
