<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\SeasonSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Beranda publik dengan hero Bali, sorotan musim aktif, dan rekomendasi tanaman.
     */
    public function index(): View
    {
        $season = SeasonSetting::current();
        $activeSeason = $season->activeSeason();

        $recommendedPlants = Plant::query()
            ->with('varieties')
            ->orderByRaw(
                'case when ideal_season = ? then 0 when ideal_season = ? then 1 else 2 end',
                [$activeSeason, 'sepanjang_tahun'],
            )
            ->orderBy('id')
            ->limit(3)
            ->get();

        $featuredPlant = $recommendedPlants->first(fn (Plant $plant): bool => filled($plant->image_path))
            ?? $recommendedPlants->first();

        return view('home', [
            'season' => $season,
            'activeSeason' => $activeSeason,
            'activeSeasonLabel' => SeasonSetting::SEASON_LABELS[$activeSeason],
            'seasonMessage' => $season->messageFor($activeSeason),
            'seasonRangeLabel' => $season->monthRangeLabel($season->monthsFor($activeSeason)),
            'seasonMonthCount' => $season->monthCountLabel($season->monthsFor($activeSeason)),
            'currentMonthLabel' => SeasonSetting::MONTH_LABELS[(int) now()->month] ?? 'Bulan ini',
            'recommendedPlants' => $recommendedPlants,
            'featuredPlant' => $featuredPlant,
            'totalPlants' => Plant::query()->count(),
        ]);
    }
}
