<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StageRequest;
use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\StageFertilizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StageController extends Controller
{
    /**
     * Formulir tambah fase tumbuh beserta jadwal pupuknya.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $requestedPlantId = $request->integer('tanaman');
        $plant = ($requestedPlantId > 0 ? Plant::query()->find($requestedPlantId) : null) ?? Plant::query()->orderBy('id')->first();

        if (! $plant) {
            return redirect()
                ->route('admin.plants.index')
                ->with('error', 'Tambahkan tanaman induk terlebih dahulu sebelum membuat fase tumbuh.');
        }

        $existingStages = $plant->stages()->get();
        $nextOrder = (int) ($existingStages->max('stage_order') ?? 0) + 1;
        $nextStartDay = (int) ($existingStages->max('end_day') ?? 0) + 1;
        $usedKeys = $existingStages->pluck('stage_key')->all();
        $nextKey = collect(array_keys(GrowthStage::STAGE_KEY_LABELS))
            ->first(fn (string $key): bool => ! in_array($key, $usedKeys, true)) ?? 'semai';

        $stage = new GrowthStage([
            'plant_id' => $plant->id,
            'stage_order' => $nextOrder,
            'stage_name' => GrowthStage::STAGE_KEY_LABELS[$nextKey],
            'stage_key' => $nextKey,
            'start_day' => $nextStartDay,
            'end_day' => $nextStartDay + 6,
        ]);

        return $this->formView($stage, false, $this->normalizeOldFertilizers(), (string) old('common_issues_text', ''));
    }

    /**
     * Simpan fase tumbuh baru beserta seluruh jadwal pupuknya.
     */
    public function store(StageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $stage = DB::transaction(function () use ($validated): GrowthStage {
            $stage = GrowthStage::query()->create([
                ...Arr::only($validated, ['plant_id', 'stage_order', 'stage_name', 'stage_key', 'start_day', 'end_day', 'care_guide']),
                'common_issues' => $this->parseIssues($validated['common_issues_text'] ?? null),
            ]);

            foreach ($validated['fertilizers'] ?? [] as $row) {
                $stage->fertilizers()->create($this->fertilizerPayload($row));
            }

            return $stage;
        });

        return redirect()
            ->route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $stage->plant_id])
            ->with('success', 'Fase "'.$stage->stage_name.'" beserta jadwal pupuknya berhasil ditambahkan.');
    }

    /**
     * Formulir ubah fase tumbuh dan jadwal pupuknya.
     */
    public function edit(GrowthStage $stage): View
    {
        $stage->load('fertilizers');

        $rows = $stage->fertilizers
            ->map(fn (StageFertilizer $fertilizer): array => [
                'id' => $fertilizer->id,
                'fertilizer_name' => $fertilizer->fertilizer_name,
                'type' => $fertilizer->type,
                'trigger_day' => $fertilizer->trigger_day,
                'dosage' => $fertilizer->dosage,
                'application_method' => $fertilizer->application_method,
            ])
            ->all();

        $fertilizers = $this->normalizeOldFertilizers($rows);
        $issuesText = (string) old('common_issues_text', implode("\n", $stage->common_issues ?? []));

        return $this->formView($stage, true, $fertilizers, $issuesText);
    }

    /**
     * Perbarui fase tumbuh dan sinkronkan jadwal pupuk tanpa mengganti ID
     * pupuk yang masih dipertahankan agar status centang di kalender tetap valid.
     */
    public function update(StageRequest $request, GrowthStage $stage): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($stage, $validated): void {
            $stage->update([
                ...Arr::only($validated, ['plant_id', 'stage_order', 'stage_name', 'stage_key', 'start_day', 'end_day', 'care_guide']),
                'common_issues' => $this->parseIssues($validated['common_issues_text'] ?? null),
            ]);

            $this->syncFertilizers($stage, $validated['fertilizers'] ?? []);
        });

        return redirect()
            ->route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $stage->plant_id])
            ->with('success', 'Fase "'.$stage->stage_name.'" beserta jadwal pupuknya berhasil diperbarui.');
    }

    /**
     * Hapus fase tumbuh; seluruh jadwal pupuk pada fase ikut terhapus (kaskade).
     */
    public function destroy(GrowthStage $stage): RedirectResponse
    {
        $name = $stage->stage_name;
        $plantId = $stage->plant_id;
        $stage->delete();

        return redirect()
            ->route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $plantId])
            ->with('success', 'Fase "'.$name.'" beserta jadwal pupuknya berhasil dihapus.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $fertilizers
     */
    private function formView(GrowthStage $stage, bool $isEdit, array $fertilizers, string $commonIssuesText): View
    {
        return view('admin.varieties.stage-form', [
            'stage' => $stage,
            'isEdit' => $isEdit,
            'plants' => Plant::query()->orderBy('id')->get(['id', 'name']),
            'fertilizers' => $fertilizers,
            'commonIssuesText' => $commonIssuesText,
            'stageKeyLabels' => GrowthStage::STAGE_KEY_LABELS,
            'fertilizerTypeLabels' => StageFertilizer::TYPE_LABELS,
        ]);
    }

    /**
     * Ambil baris pupuk dari old input (atau data tersimpan) dan lengkapi kunci Alpine.
     *
     * @param  array<int, array<string, mixed>>|null  $fallback
     * @return array<int, array<string, mixed>>
     */
    private function normalizeOldFertilizers(?array $fallback = null): array
    {
        $rows = old('fertilizers', $fallback ?? []);

        if (! is_array($rows)) {
            return [];
        }

        return collect(array_values($rows))
            ->map(fn (mixed $row, int $index): array => [
                'key' => 'row-'.$index,
                'id' => is_array($row) && filled($row['id'] ?? null) ? (int) $row['id'] : null,
                'fertilizer_name' => is_array($row) ? (string) ($row['fertilizer_name'] ?? '') : '',
                'type' => is_array($row) && ($row['type'] ?? '') === 'anorganik' ? 'anorganik' : 'organik',
                'trigger_day' => is_array($row) ? ($row['trigger_day'] ?? '') : '',
                'dosage' => is_array($row) ? (string) ($row['dosage'] ?? '') : '',
                'application_method' => is_array($row) ? (string) ($row['application_method'] ?? '') : '',
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{fertilizer_name: string, type: string, trigger_day: int, dosage: string, application_method: string}
     */
    private function fertilizerPayload(array $row): array
    {
        return [
            'fertilizer_name' => (string) $row['fertilizer_name'],
            'type' => (string) $row['type'],
            'trigger_day' => (int) $row['trigger_day'],
            'dosage' => (string) $row['dosage'],
            'application_method' => (string) $row['application_method'],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function syncFertilizers(GrowthStage $stage, array $rows): void
    {
        $existing = $stage->fertilizers()->get()->keyBy('id');
        $keptIds = [];

        foreach ($rows as $row) {
            $payload = $this->fertilizerPayload($row);
            $id = isset($row['id']) ? (int) $row['id'] : null;

            if ($id && $existing->has($id)) {
                $existing->get($id)->update($payload);
                $keptIds[] = $id;
            } else {
                $created = $stage->fertilizers()->create($payload);
                $keptIds[] = $created->id;
            }
        }

        $deleteQuery = $stage->fertilizers()->reorder();

        if ($keptIds !== []) {
            $deleteQuery->whereNotIn('id', $keptIds);
        }

        $deleteQuery->delete();
    }

    /**
     * Ubah teks potensi hama (satu per baris) menjadi array bersih.
     *
     * @return array<int, string>
     */
    private function parseIssues(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
