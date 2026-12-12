<?php

namespace App\Http\Requests\Booking;

/** Validasi pembuatan booking = aturan jadwal + titik temu + catatan. */
class StoreBookingRequest extends QuoteBookingRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'meeting_point' => ['required', 'string', 'max:255'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ];
    }
}
