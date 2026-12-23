<?php

namespace App\Http\Requests\Admin;

use App\Models\SeasonSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SeasonSettingRequest extends FormRequest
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
            'auto_detect' => ['required', 'boolean'],
            'current_season' => ['required', Rule::in(array_keys(SeasonSetting::SEASON_LABELS))],
            'rainy_months' => ['required', 'array', 'min:1'],
            'rainy_months.*' => ['required', 'integer', 'between:1,12', 'distinct'],
            'dry_months' => ['required', 'array', 'min:1'],
            'dry_months.*' => ['required', 'integer', 'between:1,12', 'distinct'],
            'rainy_message' => ['required', 'string', 'max:2000'],
            'dry_message' => ['required', 'string', 'max:2000'],
            'reference_note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Pastikan satu bulan tidak masuk ke musim hujan dan kemarau sekaligus.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['rainy_months', 'rainy_months.*', 'dry_months', 'dry_months.*'])) {
                    return;
                }

                $overlap = array_values(array_intersect(
                    array_map('intval', (array) $this->input('rainy_months', [])),
                    array_map('intval', (array) $this->input('dry_months', [])),
                ));

                if ($overlap !== []) {
                    $names = array_map(
                        fn (int $month): string => SeasonSetting::MONTH_LABELS[$month] ?? (string) $month,
                        $overlap,
                    );

                    $validator->errors()->add(
                        'dry_months',
                        'Bulan '.implode(', ', $names).' tidak boleh masuk ke Musim Hujan dan Musim Kemarau sekaligus.',
                    );
                }
            },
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
            'boolean' => 'Nilai :attribute tidak valid.',
            'array' => 'Pilihan :attribute tidak valid.',
            'integer' => 'Pilihan bulan pada :attribute tidak valid.',
            'between' => 'Nomor bulan pada :attribute harus antara 1 sampai 12.',
            'distinct' => 'Terdapat bulan yang dipilih lebih dari sekali pada :attribute.',
            'min' => ':attribute minimal berisi :min pilihan.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'in' => 'Pilihan :attribute tidak valid.',
            'rainy_months.required' => 'Pilih minimal satu bulan untuk Musim Hujan.',
            'dry_months.required' => 'Pilih minimal satu bulan untuk Musim Kemarau.',
            'rainy_months.min' => 'Pilih minimal satu bulan untuk Musim Hujan.',
            'dry_months.min' => 'Pilih minimal satu bulan untuk Musim Kemarau.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'auto_detect' => 'deteksi musim otomatis',
            'current_season' => 'musim aktif',
            'rainy_months' => 'bulan musim hujan',
            'dry_months' => 'bulan musim kemarau',
            'rainy_message' => 'pesan rekomendasi musim hujan',
            'dry_message' => 'pesan rekomendasi musim kemarau',
            'reference_note' => 'catatan referensi klimatologi',
        ];
    }
}
