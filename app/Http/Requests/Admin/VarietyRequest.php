<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VarietyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plant_id' => ['required', 'integer', 'exists:plants,id'],
            'variety_name' => ['required', 'string', 'max:255'],
            'days_to_harvest' => ['required', 'integer', 'min:1', 'max:730'],
            'water_need' => ['required', 'string', 'max:100'],
            'rain_tolerance' => ['required', 'string', 'max:150'],
            'difficulty' => ['required', 'string', 'max:50'],
            'yield_estimate' => ['required', 'string', 'max:100'],
            'pros' => ['required', 'string', 'max:2000'],
            'cons' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'integer' => 'Kolom :attribute harus berupa angka bulat.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'min' => 'Kolom :attribute minimal :min.',
            'exists' => 'Tanaman induk yang dipilih tidak ditemukan.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'plant_id' => 'tanaman induk',
            'variety_name' => 'nama varietas',
            'days_to_harvest' => 'estimasi hari panen',
            'water_need' => 'kebutuhan air',
            'rain_tolerance' => 'ketahanan hujan',
            'difficulty' => 'tingkat kesulitan',
            'yield_estimate' => 'estimasi hasil panen',
            'pros' => 'kelebihan',
            'cons' => 'kekurangan',
        ];
    }
}
