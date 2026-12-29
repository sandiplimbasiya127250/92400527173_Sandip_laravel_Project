<?php

namespace App\Http\Requests;

class StoreBookingRequest extends BaseBookingRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = $this->baseRules();
        $rules['event_date'][] = 'after_or_equal:today';

        return $rules;
    }
}
