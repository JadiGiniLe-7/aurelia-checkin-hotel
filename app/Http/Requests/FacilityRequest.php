<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $facilityId = $this->route('facility')?->id_facility;
        return [
            'name' => 'required|string|max:100|unique:facilities,name,' . $facilityId . ',id_facility',
            'icon' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.unique'   => 'Fasilitas dengan nama ini sudah ada.',
        ];
    }
}
