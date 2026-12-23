<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\SeedVariety;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CompareController extends Controller
{
    private const MAX_SLOTS = 3;

    /**
     * Halaman perbandingan hingga 3 varietas bibit.
     */
    public function index(Request $request): View
    {
        $plants = Plant::query()
            ->with('varieties')
            ->orderBy('id')
            ->get();

        $varietiesBySlug = SeedVariety::query()
            ->with('plant')
            ->orderBy('id')
            ->get()
            ->keyBy('slug');

        $selectedVarieties = $this->resolveSelection($request, $plants, $varietiesBySlug);
        $hasSelection = $selectedVarieties->isNotEmpty();
        $fastestDay = $hasSelection ? (int) $selectedVarieties->min('days_to_harvest') : null;

        $comparisonRows = $this->buildComparisonRows($selectedVarieties);
        $slotStates = $this->buildSlotStates($selectedVarieties);

        $pickerData = [
            'plants' => $plants->map(fn (Plant $plant): array => [
                'slug' => $plant->slug,
                'name' => $plant->name,
                'varieties' => $plant->varieties->map(fn (SeedVariety $variety): array => [
                    'slug' => $variety->slug,
                    'name' => $variety->variety_name,
                    'days' => $variety->days_to_harvest,
                ])->values()->all(),
            ])->values()->all(),
            'slots' => $slotStates,
            'compareUrl' => route('compare.index'),
        ];

        return view('compare.index', [
            'plants' => $plants,
            'selectedVarieties' => $selectedVarieties,
            'hasSelection' => $hasSelection,
            'slotStates' => $slotStates,
            'comparisonRows' => $comparisonRows,
            'differentRowCount' => collect($comparisonRows)->where('is_different', true)->count(),
            'fastestDay' => $fastestDay,
            'presets' => $this->presets($plants),
            'pickerData' => $pickerData,
        ]);
    }

    /**
     * Tentukan varietas terpilih dari ?ids=slug1,slug2,slug3 atau ?tanaman={slug}.
     *
     * @param  Collection<int, Plant>  $plants
     * @param  Collection<string, SeedVariety>  $varietiesBySlug
     * @return Collection<int, SeedVariety>
     */
    private function resolveSelection(Request $request, Collection $plants, Collection $varietiesBySlug): Collection
    {
        $rawIds = $request->query('ids');
        $rawList = is_array($rawIds) ? $rawIds : explode(',', (string) $rawIds);

        $selected = collect($rawList)
            ->map(fn ($value): string => is_string($value) ? strtolower(trim($value)) : '')
            ->filter()
            ->map(fn (string $slug): ?SeedVariety => $varietiesBySlug->get($slug))
            ->filter()
            ->unique('id')
            ->take(self::MAX_SLOTS)
            ->values();

        if ($selected->isNotEmpty()) {
            return $selected;
        }

        $plantSlug = $request->query('tanaman');
        $plant = is_string($plantSlug)
            ? $plants->firstWhere('slug', strtolower(trim($plantSlug)))
            : null;

        if (! $plant) {
            return collect();
        }

        return $plant->varieties
            ->take(self::MAX_SLOTS)
            ->each(fn (SeedVariety $variety) => $variety->setRelation('plant', $plant))
            ->values();
    }

    /**
     * Susun state awal untuk 3 slot pemilih (tanaman induk + varietas).
     *
     * @param  Collection<int, SeedVariety>  $selectedVarieties
     * @return array<int, array{plant: string, variety: string}>
     */
    private function buildSlotStates(Collection $selectedVarieties): array
    {
        return collect(range(0, self::MAX_SLOTS - 1))
            ->map(function (int $index) use ($selectedVarieties): array {
                $variety = $selectedVarieties->get($index);

                return [
                    'plant' => $variety?->plant?->slug ?? '',
                    'variety' => $variety?->slug ?? '',
                ];
            })
            ->all();
    }

    /**
     * Baris-baris parameter perbandingan beserta status apakah nilainya berbeda.
     *
     * @param  Collection<int, SeedVariety>  $varieties
     * @return array<int, array{key: string, label: string, values: array<int, string>, is_different: bool}>
     */
    private function buildComparisonRows(Collection $varieties): array
    {
        $definitions = [
            ['key' => 'days', 'label' => 'Estimasi Hari Panen', 'value' => fn (SeedVariety $variety): string => "{$variety->days_to_harvest} hari"],
            ['key' => 'category', 'label' => 'Kategori', 'value' => fn (SeedVariety $variety): string => Plant::CATEGORY_LABELS[$variety->plant?->category] ?? '-'],
            ['key' => 'rain_tolerance', 'label' => 'Ketahanan Hujan Bali', 'value' => fn (SeedVariety $variety): string => $variety->rain_tolerance],
            ['key' => 'altitude', 'label' => 'Zona Dataran', 'value' => fn (SeedVariety $variety): string => Plant::ALTITUDE_LABELS[$variety->plant?->altitude_zone] ?? '-'],
            ['key' => 'water_need', 'label' => 'Kebutuhan Air', 'value' => fn (SeedVariety $variety): string => $variety->water_need],
            ['key' => 'yield_estimate', 'label' => 'Estimasi Hasil / Pohon', 'value' => fn (SeedVariety $variety): string => $variety->yield_estimate],
            ['key' => 'pros', 'label' => 'Kelebihan Utama', 'value' => fn (SeedVariety $variety): string => $variety->pros],
        ];

        return collect($definitions)
            ->map(function (array $definition) use ($varieties): array {
                $values = $varieties
                    ->map(fn (SeedVariety $variety): string => (string) $definition['value']($variety))
                    ->values();

                return [
                    'key' => $definition['key'],
                    'label' => $definition['label'],
                    'values' => $values->all(),
                    'is_different' => $values->unique()->count() > 1,
                ];
            })
            ->all();
    }

    /**
     * Preset cepat berisi dua varietas dari tiap tanaman induk.
     *
     * @param  Collection<int, Plant>  $plants
     * @return array<int, array{label: string, meta: string, url: string}>
     */
    private function presets(Collection $plants): array
    {
        return $plants
            ->filter(fn (Plant $plant): bool => $plant->varieties->count() >= 2)
            ->map(function (Plant $plant): array {
                [$first, $second] = $plant->varieties->take(2)->values()->all();

                return [
                    'label' => "{$plant->name}: {$first->variety_name} vs {$second->variety_name}",
                    'meta' => "{$first->days_to_harvest} hari vs {$second->days_to_harvest} hari",
                    'url' => route('compare.index', ['ids' => "{$first->slug},{$second->slug}"]),
                ];
            })
            ->values()
            ->all();
    }
}
