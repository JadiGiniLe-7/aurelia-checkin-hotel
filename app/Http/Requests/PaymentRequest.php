<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'booking_code'   => 'required|exists:bookings,booking_code',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,card,qris',
            'payment_date'   => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'booking_code.required' => 'Kode booking wajib diisi.',
            'booking_code.exists' => 'Kode booking tidak ditemukan.',
        ];
    }
}
