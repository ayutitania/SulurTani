<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VarietyRequest;
use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\SeedVariety;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VarietyController extends Controller
{
    /**
     * Halaman Varietas & Fase Tumbuh dengan dua tab: daftar varietas bibit
     * dan pengelolaan fase tumbuh beserta jadwal pupuk per tanaman induk.
     */
    public function index(Request $request): View
    {
        $tab = $request->query('tab') === 'fase' ? 'fase' : 'varietas';
        $plants = Plant::query()->orderBy('id')->get();

        if ($tab === 'fase') {
            $stagePlants = Plant::query()
                ->with(['stages.fertilizers'])
                ->orderBy('id')
                ->get();

            $requestedPlantId = $request->integer('tanaman');
            $selectedPlant = $stagePlants->firstWhere('id', $requestedPlantId) ?? $stagePlants->first();

            return view('admin.varieties.index', [
                'tab' => 'fase',
                'plants' => $plants,
                'stagePlants' => $stagePlants,
                'selectedPlant' => $selectedPlant,
                'stageKeyLabels' => GrowthStage::STAGE_KEY_LABELS,
            ]);
        }

        $search = trim((string) $request->query('q', ''));
        $plantId = $request->integer('plant_id');
        $season = $request->query('season');

        if (! is_string($season) || ! array_key_exists($season, Plant::SEASON_LABELS)) {
            $season = '';
        }

        $varieties = SeedVariety::query()
            ->with('plant')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '\\%_').'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('variety_name', 'like', $term)
                        ->orWhereHas('plant', fn (Builder $query) => $query->where('name', 'like', $term));
                });
            })
            ->when($plantId > 0, fn (Builder $query) => $query->where('plant_id', $plantId))
            ->when($season !== '', function (Builder $query) use ($season): void {
                $query->whereHas('plant', fn (Builder $query) => $query->where('ideal_season', $season));
            })
            ->orderBy('id')
            ->get();

        return view('admin.varieties.index', [
            'tab' => 'varietas',
            'plants' => $plants,
            'varieties' => $varieties,
            'totalVarieties' => SeedVariety::query()->count(),
            'filters' => [
                'q' => $search,
                'plant_id' => $plantId > 0 ? $plantId : 0,
                'season' => $season,
            ],
            'seasons' => Plant::SEASON_LABELS,
        ]);
    }

    /**
     * Formulir tambah varietas bibit.
     */
    public function create(Request $request): View
    {
        $requestedPlantId = $request->integer('tanaman');

        return view('admin.varieties.form', [
            'variety' => new SeedVariety([
                'plant_id' => $requestedPlantId > 0 ? $requestedPlantId : null,
                'days_to_harvest' => 75,
            ]),
            'isEdit' => false,
            ...$this->formOptions(),
        ]);
    }

    /**
     * Simpan varietas bibit baru dengan slug unik.
     */
    public function store(VarietyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::make($data['variety_name'], 'seed_varieties', 'slug', null, 'varietas');

        SeedVariety::query()->create($data);

        return redirect()
            ->route('admin.varieties.index')
            ->with('success', 'Varietas "'.$data['variety_name'].'" berhasil ditambahkan.');
    }

    /**
     * Formulir ubah varietas bibit.
     */
    public function edit(SeedVariety $variety): View
    {
        return view('admin.varieties.form', [
            'variety' => $variety,
            'isEdit' => true,
            ...$this->formOptions(),
        ]);
    }

    /**
     * Perbarui varietas bibit; slug dibuat ulang bila nama varietas berubah.
     */
    public function update(VarietyRequest $request, SeedVariety $variety): RedirectResponse
    {
        $data = $request->validated();

        if ($variety->variety_name !== $data['variety_name']) {
            $data['slug'] = UniqueSlug::make($data['variety_name'], 'seed_varieties', 'slug', $variety->id, 'varietas');
        }

        $variety->update($data);

        return redirect()
            ->route('admin.varieties.index')
            ->with('success', 'Varietas "'.$variety->variety_name.'" berhasil diperbarui.');
    }

    /**
     * Hapus varietas bibit.
     */
    public function destroy(SeedVariety $variety): RedirectResponse
    {
        $name = $variety->variety_name;
        $variety->delete();

        return redirect()
            ->route('admin.varieties.index')
            ->with('success', 'Varietas "'.$name.'" berhasil dihapus.');
    }

    /**
     * Pilihan tanaman induk dan saran nilai untuk formulir varietas.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'plants' => Plant::query()->orderBy('id')->get(['id', 'name']),
            'waterOptions' => $this->mergeOptions(
                SeedVariety::query()->distinct()->orderBy('water_need')->pluck('water_need')->all(),
                ['Rendah', 'Sedang', 'Sedang–Tinggi', 'Tinggi'],
            ),
            'rainOptions' => $this->mergeOptions(
                SeedVariety::query()->distinct()->orderBy('rain_tolerance')->pluck('rain_tolerance')->all(),
                ['Baik (tahan hujan & layu bakteri)', 'Sedang (perlu bedengan tinggi)', 'Rendah (peka genangan)'],
            ),
            'difficultyOptions' => $this->mergeOptions(
                SeedVariety::query()->distinct()->orderBy('difficulty')->pluck('difficulty')->all(),
                ['Mudah', 'Sedang', 'Sulit'],
            ),
            'yieldOptions' => SeedVariety::query()->distinct()->orderBy('yield_estimate')->pluck('yield_estimate')->all(),
        ];
    }

    /**
     * @param  array<int, string|null>  $existing
     * @param  array<int, string>  $defaults
     * @return array<int, string>
     */
    private function mergeOptions(array $existing, array $defaults): array
    {
        return collect($defaults)
            ->merge($existing)
            ->filter(fn (mixed $value): bool => is_string($value) && trim($value) !== '')
            ->map(fn (string $value): string => trim($value))
            ->unique()
            ->values()
            ->all();
    }
}
