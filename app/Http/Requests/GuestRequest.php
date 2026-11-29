<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuestRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $guestId = $this->route('guest')?->id_guest;
        return [
            'nik'   => 'required|string|size:16|unique:guests,nik,' . $guestId . ',id_guest',
            'name'  => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.size' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
        ];
    }
}
