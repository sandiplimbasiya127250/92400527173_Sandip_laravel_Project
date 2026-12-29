<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Closure;

class CustomerBookingRequest extends BaseBookingRequest
{
    /**
     * Validation rules for customer booking submissions and edits.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = $this->baseRules();

        // Customers cannot set status or override pricing directly.
        unset($rules['status'], $rules['estimated_cost']);

        /** @var Booking|null $booking */
        $booking = $this->route('booking');
        $existingDate = $booking?->event_date?->format('Y-m-d');

        if ($booking === null) {
            $rules['event_date'][] = 'after_or_equal:today';
        } else {
            $rules['event_date'][] = function (string $attribute, mixed $value, Closure $fail) use ($existingDate): void {
                if ($existingDate !== null && $value === $existingDate) {
                    return;
                }

                if (strtotime((string) $value) < strtotime(now()->format('Y-m-d'))) {
                    $fail('Event date cannot be changed to a date in the past.');
                }
            };
        }

        return $rules;
    }
}
