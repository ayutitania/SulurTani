<?php

namespace App\Http\Requests\Admin;

use App\Models\GrowthStage;
use App\Models\StageFertilizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Buang baris jadwal pupuk yang benar-benar kosong agar tidak ikut tervalidasi.
     */
    protected function prepareForValidation(): void
    {
        $fertilizers = $this->input('fertilizers');

        if (! is_array($fertilizers)) {
            return;
        }

        $fields = ['fertilizer_name', 'trigger_day', 'dosage', 'application_method'];

        $filtered = array_values(array_filter($fertilizers, function (mixed $row) use ($fields): bool {
            if (! is_array($row)) {
                return false;
            }

            foreach ($fields as $field) {
                if (trim((string) ($row[$field] ?? '')) !== '') {
                    return true;
                }
            }

            return false;
        }));

        $this->merge(['fertilizers' => $filtered]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $stage = $this->route('stage');
        $stageId = $stage instanceof GrowthStage ? $stage->id : null;
        $plantId = $this->integer('plant_id');

        return [
            'plant_id' => ['required', 'integer', 'exists:plants,id'],
            'stage_order' => [
                'required', 'integer', 'min:1', 'max:20',
                Rule::unique('growth_stages', 'stage_order')
                    ->where(fn ($query) => $query->where('plant_id', $plantId))
                    ->ignore($stageId),
            ],
            'stage_name' => ['required', 'string', 'max:255'],
            'stage_key' => [
                'required',
                Rule::in(array_keys(GrowthStage::STAGE_KEY_LABELS)),
                Rule::unique('growth_stages', 'stage_key')
                    ->where(fn ($query) => $query->where('plant_id', $plantId))
                    ->ignore($stageId),
            ],
            'start_day' => ['required', 'integer', 'min:1', 'max:730'],
            'end_day' => ['required', 'integer', 'min:1', 'max:730', 'gte:start_day'],
            'care_guide' => ['required', 'string', 'max:2000'],
            'common_issues_text' => ['nullable', 'string', 'max:2000'],
            'fertilizers' => ['nullable', 'array'],
            'fertilizers.*.id' => ['nullable', 'integer'],
            'fertilizers.*.fertilizer_name' => ['required', 'string', 'max:255'],
            'fertilizers.*.type' => ['required', Rule::in(array_keys(StageFertilizer::TYPE_LABELS))],
            'fertilizers.*.trigger_day' => ['required', 'integer', 'min:1', 'max:730'],
            'fertilizers.*.dosage' => ['required', 'string', 'max:255'],
            'fertilizers.*.application_method' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'integer' => 'Kolom :attribute harus berupa angka bulat.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'min' => 'Kolom :attribute minimal :min.',
            'gte' => 'Kolom :attribute harus lebih besar atau sama dengan hari mulai fase (:value).',
            'in' => 'Pilihan :attribute tidak valid.',
            'exists' => 'Tanaman induk yang dipilih tidak ditemukan.',
            'stage_order.unique' => 'Urutan fase tersebut sudah dipakai pada tanaman induk yang sama.',
            'stage_key.unique' => 'Jenis fase tersebut sudah dipakai pada tanaman induk yang sama.',
        ];

        $fertilizers = $this->input('fertilizers');

        if (is_array($fertilizers)) {
            foreach ($fertilizers as $index => $row) {
                $label = 'pupuk ke-'.($index + 1);
                $prefix = "fertilizers.{$index}.";

                $messages[$prefix.'fertilizer_name.required'] = "Nama pupuk pada {$label} wajib diisi.";
                $messages[$prefix.'type.required'] = "Jenis pupuk pada {$label} wajib dipilih.";
                $messages[$prefix.'type.in'] = "Jenis pupuk pada {$label} tidak valid.";
                $messages[$prefix.'trigger_day.required'] = "Hari pemicu pada {$label} wajib diisi.";
                $messages[$prefix.'trigger_day.integer'] = "Hari pemicu pada {$label} harus berupa angka bulat.";
                $messages[$prefix.'trigger_day.min'] = "Hari pemicu pada {$label} minimal hari ke-1.";
                $messages[$prefix.'trigger_day.max'] = "Hari pemicu pada {$label} maksimal hari ke-730.";
                $messages[$prefix.'dosage.required'] = "Dosis pada {$label} wajib diisi.";
                $messages[$prefix.'application_method.required'] = "Cara aplikasi pada {$label} wajib diisi.";
            }
        }

        return $messages;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'plant_id' => 'tanaman induk',
            'stage_order' => 'urutan fase',
            'stage_name' => 'nama fase',
            'stage_key' => 'jenis fase',
            'start_day' => 'hari mulai',
            'end_day' => 'hari selesai',
            'care_guide' => 'panduan perawatan',
            'common_issues_text' => 'potensi hama & penyakit',
        ];
    }
}
