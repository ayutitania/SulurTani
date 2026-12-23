<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeasonSettingRequest;
use App\Models\SeasonSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeasonSettingController extends Controller
{
    /**
     * Formulir pengaturan periode musim Bali.
     */
    public function edit(): View
    {
        $season = SeasonSetting::current();
        $activeSeason = $season->activeSeason();

        return view('admin.seasons.index', [
            'season' => $season,
            'activeSeason' => $activeSeason,
            'activeSeasonLabel' => SeasonSetting::SEASON_LABELS[$activeSeason],
            'months' => collect(SeasonSetting::MONTH_LABELS)
                ->map(fn (string $label, int $month): array => [
                    'value' => $month,
                    'label' => SeasonSetting::MONTH_SHORT_LABELS[$month],
                    'full' => $label,
                ])
                ->values()
                ->all(),
            'formState' => [
                'months' => collect(SeasonSetting::MONTH_LABELS)
                    ->map(fn (string $label, int $month): array => [
                        'value' => $month,
                        'label' => SeasonSetting::MONTH_SHORT_LABELS[$month],
                        'full' => $label,
                    ])
                    ->values()
                    ->all(),
                'currentMonth' => (int) now()->month,
                'dryMonths' => array_map('intval', (array) old('dry_months', $season->dry_months ?? [])),
                'rainyMonths' => array_map('intval', (array) old('rainy_months', $season->rainy_months ?? [])),
                'autoDetect' => (bool) old('auto_detect', $season->auto_detect),
                'currentSeason' => (string) old('current_season', $season->current_season),
                'referenceNote' => (string) old('reference_note', $season->reference_note ?? ''),
                'rainyMessage' => (string) old('rainy_message', $season->rainy_message ?? ''),
                'dryMessage' => (string) old('dry_message', $season->dry_message ?? ''),
            ],
        ]);
    }

    /**
     * Simpan pengaturan musim; pesan rekomendasi langsung dipakai Beranda
     * dan Kalender Tanam publik.
     */
    public function update(SeasonSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $data = [
            'auto_detect' => (bool) $validated['auto_detect'],
            'current_season' => $validated['current_season'],
            'rainy_months' => collect($validated['rainy_months'])->map(fn (mixed $month): int => (int) $month)->unique()->sort()->values()->all(),
            'dry_months' => collect($validated['dry_months'])->map(fn (mixed $month): int => (int) $month)->unique()->sort()->values()->all(),
            'rainy_message' => trim((string) $validated['rainy_message']),
            'dry_message' => trim((string) $validated['dry_message']),
            'reference_note' => filled($validated['reference_note'] ?? null) ? trim((string) $validated['reference_note']) : null,
        ];

        $season = SeasonSetting::query()->first();

        if ($season) {
            $season->update($data);
        } else {
            $season = SeasonSetting::query()->create($data);
        }

        $season->refresh();
        $activeLabel = SeasonSetting::SEASON_LABELS[$season->activeSeason()];

        return redirect()
            ->route('admin.seasons.index')
            ->with('success', 'Pengaturan musim berhasil disimpan. Musim aktif saat ini: '.$activeLabel.'.');
    }
}
