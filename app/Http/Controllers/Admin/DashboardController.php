<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\SeasonSetting;
use App\Models\SeedVariety;
use App\Models\StageFertilizer;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan data agronomi: KPI nyata dari database, aktivitas terbaru,
     * dan status periode musim aktif.
     */
    public function index(): View
    {
        $totalPlants = Plant::query()->count();
        $totalVarieties = SeedVariety::query()->count();
        $totalStages = GrowthStage::query()->count();
        $totalFertilizers = StageFertilizer::query()->count();

        $categoryCounts = Plant::query()
            ->select('category', DB::raw('count(*) as aggregate'))
            ->groupBy('category')
            ->pluck('aggregate', 'category');

        $sayurCount = collect(Plant::CATEGORY_GROUPS['sayur'])->sum(fn (string $category): int => (int) ($categoryCounts[$category] ?? 0));
        $buahCount = collect(Plant::CATEGORY_GROUPS['buah'])->sum(fn (string $category): int => (int) ($categoryCounts[$category] ?? 0));

        $averageVarieties = $totalPlants > 0 ? $totalVarieties / $totalPlants : 0;

        $dryVarietyCount = SeedVariety::query()
            ->whereHas('plant', fn ($query) => $query->whereIn('ideal_season', ['kemarau', 'sepanjang_tahun']))
            ->count();

        $rainVarietyCount = SeedVariety::query()
            ->whereHas('plant', fn ($query) => $query->whereIn('ideal_season', ['hujan', 'sepanjang_tahun']))
            ->count();

        $season = SeasonSetting::current();
        $activeSeason = $season->activeSeason();

        $recentItems = $this->recentItems();

        return view('admin.dashboard', [
            'totalPlants' => $totalPlants,
            'totalVarieties' => $totalVarieties,
            'totalStages' => $totalStages,
            'totalFertilizers' => $totalFertilizers,
            'sayurCount' => $sayurCount,
            'buahCount' => $buahCount,
            'averageVarietiesLabel' => rtrim(rtrim(number_format($averageVarieties, 1, ',', '.'), '0'), ','),
            'dryVarietyCount' => $dryVarietyCount,
            'rainVarietyCount' => $rainVarietyCount,
            'dryRangeShort' => $season->monthRangeLabel($season->monthsFor('kemarau'), true),
            'rainRangeShort' => $season->monthRangeLabel($season->monthsFor('hujan'), true),
            'season' => $season,
            'activeSeason' => $activeSeason,
            'activeSeasonLabel' => SeasonSetting::SEASON_LABELS[$activeSeason],
            'activeSeasonReference' => $season->reference_note ?: 'Acuan Klimatologi Bali',
            'rainRangeLabel' => $season->monthRangeLabel($season->monthsFor('hujan')),
            'rainMonthCount' => $season->monthCountLabel($season->monthsFor('hujan')),
            'dryRangeLabel' => $season->monthRangeLabel($season->monthsFor('kemarau')),
            'dryMonthCount' => $season->monthCountLabel($season->monthsFor('kemarau')),
            'recentItems' => $recentItems,
        ]);
    }

    /**
     * Gabungkan perubahan terbaru dari varietas, fase tumbuh, dan tanaman induk.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function recentItems(): Collection
    {
        $varietyItems = SeedVariety::query()
            ->with('plant')
            ->latest('updated_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(fn (SeedVariety $variety): array => [
                'title' => $variety->variety_name,
                'badge' => $variety->plant?->name ?? 'Tanaman',
                'badge_group' => $variety->plant?->categoryGroup() ?? 'sayur',
                'description' => 'Durasi panen '.$variety->days_to_harvest.' hari · Air '.$variety->water_need,
                'image' => $variety->plant?->image_path,
                'updated_at' => $variety->updated_at,
                'time_label' => $this->timeLabel($variety->updated_at),
                'url' => route('admin.varieties.edit', $variety),
                'sort_group' => 0,
            ]);

        $stageItems = GrowthStage::query()
            ->with('plant')
            ->latest('updated_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get()
            ->map(fn (GrowthStage $stage): array => [
                'title' => 'Fase '.$stage->stage_name,
                'badge' => $stage->plant?->name ?? 'Tanaman',
                'badge_group' => $stage->plant?->categoryGroup() ?? 'sayur',
                'description' => 'Hari '.$stage->start_day.'–'.$stage->end_day.' · '.Str::limit($stage->care_guide, 62),
                'image' => $stage->plant?->image_path,
                'updated_at' => $stage->updated_at,
                'time_label' => $this->timeLabel($stage->updated_at),
                'url' => route('admin.varieties.stages.edit', $stage),
                'sort_group' => 1,
            ]);

        $plantItems = Plant::query()
            ->latest('updated_at')
            ->orderByDesc('id')
            ->limit(1)
            ->get()
            ->map(fn (Plant $plant): array => [
                'title' => $plant->name,
                'badge' => $plant->categoryGroupLabel(),
                'badge_group' => $plant->categoryGroup(),
                'description' => Str::limit($plant->summary, 68),
                'image' => $plant->image_path,
                'updated_at' => $plant->updated_at,
                'time_label' => $this->timeLabel($plant->updated_at),
                'url' => route('admin.plants.edit', $plant),
                'sort_group' => 2,
            ]);

        return $varietyItems
            ->concat($stageItems)
            ->concat($plantItems)
            ->sortByDesc(fn (array $item): int => (($item['updated_at']?->getTimestamp() ?? 0) * 10) + (3 - $item['sort_group']))
            ->take(5)
            ->values();
    }

    /**
     * Label waktu ringkas berbahasa Indonesia untuk daftar aktivitas.
     */
    private function timeLabel(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        if ($date->isToday()) {
            return 'Hari ini, '.$date->format('H.i');
        }

        if ($date->isYesterday()) {
            return 'Kemarin, '.$date->format('H.i');
        }

        return $date->format('j').' '.SeasonSetting::MONTH_SHORT_LABELS[(int) $date->month].' '.$date->format('Y');
    }
}
