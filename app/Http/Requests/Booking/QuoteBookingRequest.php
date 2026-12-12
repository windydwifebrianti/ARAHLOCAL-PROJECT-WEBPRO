<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi data jadwal (dipakai untuk kuotasi harga). */
class QuoteBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guide_id'          => ['required', 'integer', 'exists:guide_profiles,id'],
            'date'              => ['required', 'date_format:Y-m-d'],
            'start_time'        => ['required', 'date_format:H:i'],
            'duration_hours'    => [
                'required', 'integer',
                'between:' . config('booking.min_duration_hours', 1) . ',' . config('booking.max_duration_hours', 12),
            ],
            'guests'            => ['required', 'integer', 'between:1,' . config('booking.max_guests', 6)],
            'include_transport' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'guide_id'       => 'pemandu',
            'date'           => 'tanggal',
            'start_time'     => 'jam mulai',
            'duration_hours' => 'durasi',
            'guests'         => 'jumlah peserta',
            'meeting_point'  => 'titik temu',
            'notes'          => 'catatan',
        ];
    }
}
