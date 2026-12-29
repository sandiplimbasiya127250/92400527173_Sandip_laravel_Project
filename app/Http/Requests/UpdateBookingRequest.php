<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Closure;

class UpdateBookingRequest extends BaseBookingRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = $this->baseRules();

        /** @var Booking|null $booking */
        $booking = $this->route('booking');
        $existingDate = $booking?->event_date?->format('Y-m-d');

        $rules['event_date'][] = function (string $attribute, mixed $value, Closure $fail) use ($existingDate): void {
            if ($existingDate !== null && $value === $existingDate) {
                return;
            }

            if (strtotime((string) $value) < strtotime(now()->format('Y-m-d'))) {
                $fail('Event date cannot be changed to a date in the past.');
            }
        };

        return $rules;
    }
}
