<?php

namespace App\Http\Controllers;

use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\SeedVariety;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PlantController extends Controller
{
    /**
     * Katalog tanaman induk dengan pencarian dan filter musim, kategori, serta zona lahan.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => $this->allowedFilter($request->query('category'), Plant::CATEGORY_LABELS),
            'altitude' => $this->allowedFilter($request->query('altitude'), Plant::ALTITUDE_LABELS),
            'season' => $this->allowedFilter($request->query('season'), Plant::SEASON_LABELS),
        ];

        $plants = Plant::query()
            ->with('varieties')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $term = '%'.addcslashes($filters['q'], '\\%_').'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('summary', 'like', $term)
                        ->orWhere('bali_tips', 'like', $term)
                        ->orWhereHas('varieties', fn (Builder $query) => $query->where('variety_name', 'like', $term));
                });
            })
            ->when($filters['category'] !== '', fn (Builder $query) => $query->where('category', $filters['category']))
            ->when($filters['altitude'] !== '', fn (Builder $query) => $query->where('altitude_zone', $filters['altitude']))
            ->when($filters['season'] !== '', fn (Builder $query) => $query->where('ideal_season', $filters['season']))
            ->orderBy('id')
            ->get();

        return view('plants.index', [
            'plants' => $plants,
            'totalPlants' => Plant::query()->count(),
            'filters' => $filters,
            'hasActiveFilters' => $filters['q'] !== '' || $filters['category'] !== '' || $filters['altitude'] !== '' || $filters['season'] !== '',
            'categories' => Plant::CATEGORY_LABELS,
            'altitudes' => Plant::ALTITUDE_LABELS,
            'seasons' => Plant::SEASON_LABELS,
        ]);
    }

    /**
     * Detail tanaman induk, pemilih varietas bibit, dan linimasa fase perkembangan.
     */
    public function show(Request $request, Plant $plant): View
    {
        $plant->load(['varieties', 'stages.fertilizers']);

        $requestedVariety = $request->query('varietas');
        $activeVariety = is_string($requestedVariety)
            ? $plant->varieties->firstWhere('slug', $requestedVariety)
            : null;
        $activeVariety ??= $plant->varieties->first();

        $targetHarvestDay = max(1, (int) ($activeVariety?->days_to_harvest ?? $plant->stages->max('end_day') ?? 1));
        $harvestStage = $plant->stages->firstWhere('stage_key', 'panen');
        $baseHarvestDay = (int) ($harvestStage?->start_day ?? 0);

        if ($baseHarvestDay <= 0) {
            $baseHarvestDay = max(1, (int) ($plant->stages->max('end_day') ?? $targetHarvestDay));
        }

        $timeline = $this->buildTimeline($plant, $targetHarvestDay / $baseHarvestDay, $targetHarvestDay);

        return view('plants.show', [
            'plant' => $plant,
            'activeVariety' => $activeVariety,
            'harvestEstimate' => $this->harvestEstimate($plant->varieties),
            'timeline' => $timeline,
        ]);
    }

    /**
     * Ambil nilai filter hanya jika termasuk pilihan yang dikenal.
     *
     * @param  array<string, string>  $allowed
     */
    private function allowedFilter(mixed $value, array $allowed): string
    {
        return is_string($value) && array_key_exists($value, $allowed) ? $value : '';
    }

    /**
     * Rentang hari panen tercepat sampai terlama dari seluruh varietas.
     *
     * @param  Collection<int, SeedVariety>  $varieties
     */
    private function harvestEstimate(Collection $varieties): string
    {
        $days = $varieties->pluck('days_to_harvest')->filter()->map(fn ($day): int => (int) $day);

        if ($days->isEmpty()) {
            return '—';
        }

        $min = $days->min();
        $max = $days->max();

        return $min === $max ? "{$min} hari" : "{$min}–{$max} hari";
    }

    /**
     * Susun linimasa fase dengan rentang hari yang diskalakan proporsional
     * terhadap days_to_harvest varietas aktif. Fase panen dimulai pada hari ke-N.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function buildTimeline(Plant $plant, float $ratio, int $targetHarvestDay): Collection
    {
        $previousEnd = 0;

        return $plant->stages->values()->map(function (GrowthStage $stage, int $index) use (&$previousEnd, $ratio, $targetHarvestDay): array {
            if ($stage->stage_key === 'panen') {
                $start = $targetHarvestDay;
                $end = $targetHarvestDay;
                $rangeLabel = "Hari {$targetHarvestDay}+";
            } else {
                $start = $index === 0 ? 1 : $previousEnd + 1;
                $maxEnd = max($start, $targetHarvestDay - 1);
                $end = max($start, min((int) round($stage->end_day * $ratio), $maxEnd));
                $previousEnd = $end;
                $rangeLabel = $start === $end ? "Hari {$start}" : "Hari {$start}–{$end}";
            }

            return [
                'order' => $stage->stage_order,
                'name' => $stage->stage_name,
                'key' => $stage->stage_key,
                'range_label' => $rangeLabel,
                'care_guide' => $stage->care_guide,
                'common_issues' => $stage->common_issues ?? [],
                'fertilizers' => $stage->fertilizers,
            ];
        });
    }
}
