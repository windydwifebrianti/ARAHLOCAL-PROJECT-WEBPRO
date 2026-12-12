<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', 'string', Rule::in(array_keys((array) config('payment.methods')))],
        ];
    }

    public function attributes(): array
    {
        return ['method' => 'metode pembayaran'];
    }
}
