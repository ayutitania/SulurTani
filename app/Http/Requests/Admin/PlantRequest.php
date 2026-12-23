<?php

namespace App\Http\Requests\Admin;

use App\Models\Plant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlantRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(Plant::CATEGORY_LABELS))],
            'altitude_zone' => ['required', Rule::in(array_keys(Plant::ALTITUDE_LABELS))],
            'ideal_season' => ['required', Rule::in(array_keys(Plant::SEASON_LABELS))],
            'soil_ph' => ['required', 'string', 'max:20'],
            'spacing_cm' => ['required', 'string', 'max:50'],
            'sunlight' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:2000'],
            'bali_tips' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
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
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'in' => 'Pilihan :attribute tidak valid.',
            'image' => 'Berkas :attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'uploaded' => 'Berkas :attribute gagal diunggah. Pastikan ukurannya tidak melebihi batas server.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama tanaman',
            'category' => 'kategori',
            'altitude_zone' => 'zona lahan',
            'ideal_season' => 'musim ideal',
            'soil_ph' => 'pH tanah',
            'spacing_cm' => 'jarak tanam',
            'sunlight' => 'kebutuhan sinar matahari',
            'summary' => 'ringkasan',
            'bali_tips' => 'tips Bali',
            'image' => 'gambar tanaman',
            'remove_image' => 'hapus gambar',
        ];
    }
}
