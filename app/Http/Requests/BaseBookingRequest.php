<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Shared validation rules for creating and updating catering bookings.
     *
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'min:7', 'max:25', 'regex:/^[0-9+\-\s().]+$/'],
            'event_type' => ['required', 'string', Rule::in(Booking::EVENT_TYPES)],
            'event_date' => ['required', 'date', 'before_or_equal:' . now()->addYears(10)->format('Y-m-d')],
            'venue' => ['required', 'string', 'max:255'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'menu_package' => ['required', 'string', Rule::in(array_keys(Booking::MENU_PACKAGES))],
            'estimated_cost' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'status' => ['required', 'string', Rule::in(array_keys(Booking::STATUSES))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Human-friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_phone.regex' => 'Phone number may only contain digits, spaces, +, -, and parentheses.',
            'event_date.after_or_equal' => 'Event date cannot be in the past.',
            'event_date.before_or_equal' => 'Event date cannot be more than 10 years in the future.',
            'guest_count.integer' => 'Expected guest count must be a whole number.',
            'guest_count.min' => 'Expected guest count must be at least 1 guest.',
            'guest_count.max' => 'Expected guest count cannot exceed 10,000 guests.',
            'estimated_cost.min' => 'Estimated cost cannot be negative.',
        ];
    }
}
