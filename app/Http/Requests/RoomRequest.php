<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $roomId = $this->route('room')?->id_room;
        return [
            'room_number'  => 'required|string|max:20|unique:rooms,room_number,' . $roomId . ',id_room',
            'id_room_type' => 'required|exists:room_types,id_room_type',
            'status'       => 'required|in:available,occupied,maintenance',
            'facilities'   => 'nullable|array',
            'facilities.*' => 'exists:facilities,id_facility',
        ];
    }

    public function messages(): array
    {
        return [
            'room_number.unique' => 'Nomor kamar sudah digunakan.',
            'id_room_type.exists' => 'Tipe kamar tidak valid.',
        ];
    }
}
