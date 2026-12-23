<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\SeasonSetting;
use App\Models\SeedVariety;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Judul tugas perawatan pada hari pertama setiap fase.
     *
     * @var array<string, string>
     */
    private const CARE_TITLES = [
        'semai' => 'Mulai Persemaian',
        'vegetatif' => 'Perawatan Fase Vegetatif',
        'bunga' => 'Perawatan Fase Pembungaan',
        'buah' => 'Perawatan Fase Pembuahan',
    ];

    /**
     * Halaman kalender tanam interaktif berbasis rencana yang disimpan di localStorage.
     */
    public function index(Request $request): View
    {
        $plants = Plant::query()
            ->with(['varieties', 'stages.fertilizers'])
            ->orderBy('id')
            ->get();

        $season = SeasonSetting::current();
        $seasonData = [
            'auto_detect' => (bool) $season->auto_detect,
            'current_season' => $season->current_season,
            'active_season' => $season->activeSeason(),
            'reference_note' => $season->reference_note ?? 'Acuan Klimatologi BMKG Bali 2026',
            'rainy_months' => $season->monthsFor('hujan'),
            'dry_months' => $season->monthsFor('kemarau'),
            'rainy_message' => $season->messageFor('hujan'),
            'dry_message' => $season->messageFor('kemarau'),
        ];

        $requested = $request->query('varietas');
        $hasVarietyQuery = is_string($requested) && trim($requested) !== '';
        $requestedSlug = $hasVarietyQuery ? strtolower(trim($requested)) : null;

        $varieties = [];
        $initialVarietySlug = null;

        foreach ($plants as $plant) {
            foreach ($plant->varieties as $variety) {
                $varieties[] = $this->buildVarietySchedule($plant, $variety);

                if ($initialVarietySlug === null) {
                    $initialVarietySlug = $variety->slug;
                }

                if ($requestedSlug !== null && $variety->slug === $requestedSlug) {
                    $initialVarietySlug = $variety->slug;
                }
            }
        }

        $initialVarietySlug ??= '';
        $today = CarbonImmutable::now()->toDateString();

        return view('calendar.index', [
            'varieties' => $varieties,
            'initialVarietySlug' => $initialVarietySlug,
            'initialStartDateDisplay' => CarbonImmutable::parse($today)->format('d/m/Y'),
            'calendarData' => [
                'varieties' => $varieties,
                'season' => $seasonData,
                'initialVarietySlug' => $initialVarietySlug,
                'hasVarietyQuery' => $hasVarietyQuery,
                'today' => $today,
                'defaultZone' => 'rendah',
            ],
        ]);
    }

    /**
     * Jadwal lengkap satu varietas: fase yang sudah diskalakan, daftar tugas,
     * dan data pendukung untuk dropdown serta analisis musim di sisi klien.
     *
     * @return array<string, mixed>
     */
    private function buildVarietySchedule(Plant $plant, SeedVariety $variety): array
    {
        $stages = $plant->stages->values();
        $targetHarvestDay = max(1, (int) $variety->days_to_harvest);
        $lastCycleDay = $targetHarvestDay + 1;

        $harvestStage = $stages->firstWhere('stage_key', 'panen');
        $baseHarvestDay = (int) ($harvestStage?->start_day ?? 0);
        if ($baseHarvestDay <= 0) {
            $baseHarvestDay = max(1, (int) ($stages->max('end_day') ?? $targetHarvestDay));
        }
        $baseEndDay = max($baseHarvestDay, (int) ($stages->max('end_day') ?? $baseHarvestDay));
        $ratio = $targetHarvestDay / $baseHarvestDay;

        $phases = [];
        $tasks = [];
        $previousEnd = 0;

        foreach ($stages as $index => $stage) {
            if ($stage->stage_key === 'panen') {
                $start = $targetHarvestDay;
                $end = $targetHarvestDay;
                $barDays = max(1, (int) round(max(1, $baseEndDay - $baseHarvestDay + 1) * $ratio));
            } else {
                $start = $index === 0 ? 1 : $previousEnd + 1;
                $maxEnd = max($start, $targetHarvestDay - 1);
                $end = max($start, min((int) round($stage->end_day * $ratio), $maxEnd));
                $previousEnd = $end;
                $barDays = max(1, $end - $start + 1);
            }

            $phases[] = [
                'key' => $stage->stage_key,
                'name' => $stage->stage_name,
                'start_day' => $start,
                'end_day' => $end,
                'bar_days' => $barDays,
                'care_guide' => $stage->care_guide,
            ];

            if ($stage->stage_key === 'panen') {
                $tasks[] = [
                    'id' => 'harvest-'.$stage->stage_key,
                    'day' => $start,
                    'type' => 'panen',
                    'title' => 'Panen Pertama',
                    'description' => $stage->care_guide,
                    'sort' => 2,
                ];
            } else {
                $tasks[] = [
                    'id' => 'care-'.$stage->stage_key,
                    'day' => $start,
                    'type' => 'perawatan',
                    'title' => self::CARE_TITLES[$stage->stage_key] ?? 'Perawatan '.$stage->stage_name,
                    'description' => $stage->care_guide,
                    'sort' => 3,
                ];
            }
        }

        foreach ($stages as $stage) {
            foreach ($stage->fertilizers as $fertilizer) {
                $triggerDay = (int) $fertilizer->trigger_day;

                if ($triggerDay < 1 || $triggerDay > $lastCycleDay) {
                    continue;
                }

                $tasks[] = [
                    'id' => 'fertilizer-'.$fertilizer->id,
                    'day' => $triggerDay,
                    'type' => 'pupuk',
                    'title' => $this->fertilizerActionPrefix($fertilizer->application_method).' '.Str::ucfirst($fertilizer->fertilizer_name),
                    'description' => "Dosis {$fertilizer->dosage}. {$fertilizer->application_method}",
                    'sort' => 1,
                ];

                $isSeedStage = $stage->stage_key === 'semai';

                $tasks[] = [
                    'id' => 'care-fertilizer-'.$fertilizer->id,
                    'day' => $triggerDay,
                    'type' => 'perawatan',
                    'title' => 'Cek Drainase & Kelembapan',
                    'description' => $isSeedStage
                        ? 'Pastikan air tidak menggenang di bawah tray semai dan media tetap lembap, bukan basah.'
                        : 'Pastikan air tidak menggenang di bedengan dan saluran drainase tetap lancar setelah pemupukan.',
                    'sort' => 4,
                ];
            }
        }

        usort($tasks, fn (array $a, array $b): int => [$a['day'], $a['sort'], $a['id']] <=> [$b['day'], $b['sort'], $b['id']]);

        $cleanTasks = array_map(fn (array $task): array => [
            'id' => $task['id'],
            'day' => $task['day'],
            'type' => $task['type'],
            'title' => $task['title'],
            'description' => $task['description'],
        ], $tasks);

        return [
            'slug' => $variety->slug,
            'name' => $variety->variety_name,
            'plant_slug' => $plant->slug,
            'plant_name' => $plant->name,
            'altitude_zone' => $plant->altitude_zone,
            'days' => $targetHarvestDay,
            'rain_tolerance' => $variety->rain_tolerance,
            'water_need' => $variety->water_need,
            'phases' => $phases,
            'tasks' => $cleanTasks,
        ];
    }

    /**
     * Kata kerja singkat di depan nama pupuk sesuai cara aplikasinya.
     */
    private function fertilizerActionPrefix(string $applicationMethod): string
    {
        $method = Str::lower($applicationMethod);

        return match (true) {
            str_starts_with($method, 'dikocor') => 'Kocor',
            str_starts_with($method, 'ditabur') => 'Tabur',
            str_starts_with($method, 'disemprot') => 'Semprot',
            str_starts_with($method, 'diberikan') => 'Beri',
            default => 'Aplikasikan',
        };
    }
}
