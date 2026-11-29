<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'id_guest'        => 'required|exists:guests,id_guest',
            'id_room'         => 'required|exists:rooms,id_room',
            'check_in'        => 'required|date|after_or_equal:today',
            'check_out'       => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'check_in.after_or_equal' => 'Check-in tidak boleh di masa lalu.',
            'check_out.after' => 'Check-out harus setelah check-in.',
        ];
    }
}
