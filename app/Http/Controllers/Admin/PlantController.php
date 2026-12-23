<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlantRequest;
use App\Models\Plant;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlantController extends Controller
{
    /**
     * Kolom tanaman induk yang boleh diisi dari formulir.
     *
     * @var array<int, string>
     */
    private const FIELDS = [
        'name',
        'category',
        'altitude_zone',
        'ideal_season',
        'soil_ph',
        'spacing_cm',
        'sunlight',
        'summary',
        'bali_tips',
    ];

    /**
     * Daftar tanaman induk dengan pencarian dan filter kelompok kategori.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryGroup = $request->query('kategori');

        if (! is_string($categoryGroup) || ! array_key_exists($categoryGroup, Plant::CATEGORY_GROUPS)) {
            $categoryGroup = '';
        }

        $plants = Plant::query()
            ->withCount('varieties')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '\\%_').'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('summary', 'like', $term);
                });
            })
            ->when($categoryGroup !== '', fn (Builder $query) => $query->whereIn('category', Plant::CATEGORY_GROUPS[$categoryGroup]))
            ->orderBy('id')
            ->get();

        return view('admin.plants.index', [
            'plants' => $plants,
            'totalPlants' => Plant::query()->count(),
            'filters' => [
                'q' => $search,
                'kategori' => $categoryGroup,
            ],
            'categoryGroups' => Plant::CATEGORY_GROUP_LABELS,
        ]);
    }

    /**
     * Formulir tambah tanaman induk.
     */
    public function create(): View
    {
        return view('admin.plants.form', [
            'plant' => new Plant([
                'category' => 'sayur_buah',
                'altitude_zone' => 'rendah',
                'ideal_season' => 'sepanjang_tahun',
            ]),
            'isEdit' => false,
            'categories' => Plant::CATEGORY_LABELS,
            'altitudes' => Plant::ALTITUDE_LABELS,
            'seasons' => Plant::SEASON_LABELS,
        ]);
    }

    /**
     * Simpan tanaman induk baru dengan slug unik dan gambar opsional.
     */
    public function store(PlantRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $data = Arr::only($validated, self::FIELDS);
        $data['slug'] = UniqueSlug::make($data['name'], 'plants', 'slug', null, 'tanaman');

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'), $data['slug']);
        }

        Plant::query()->create($data);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Tanaman induk "'.$data['name'].'" berhasil ditambahkan.');
    }

    /**
     * Formulir ubah tanaman induk.
     */
    public function edit(Plant $plant): View
    {
        return view('admin.plants.form', [
            'plant' => $plant,
            'isEdit' => true,
            'categories' => Plant::CATEGORY_LABELS,
            'altitudes' => Plant::ALTITUDE_LABELS,
            'seasons' => Plant::SEASON_LABELS,
        ]);
    }

    /**
     * Perbarui tanaman induk; slug ikut diperbarui bila nama berubah.
     */
    public function update(PlantRequest $request, Plant $plant): RedirectResponse
    {
        $validated = $request->validated();
        $data = Arr::only($validated, self::FIELDS);

        if ($plant->name !== $data['name']) {
            $data['slug'] = UniqueSlug::make($data['name'], 'plants', 'slug', $plant->id, 'tanaman');
        }

        $previousImage = $plant->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'), $data['slug'] ?? $plant->slug);
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $plant->update($data);

        if (array_key_exists('image_path', $data) && $previousImage !== $data['image_path']) {
            $this->deleteImage($previousImage);
        }

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Tanaman induk "'.$plant->name.'" berhasil diperbarui.');
    }

    /**
     * Hapus tanaman induk beserta varietas, fase, dan jadwal pupuknya (kaskade).
     */
    public function destroy(Plant $plant): RedirectResponse
    {
        $name = $plant->name;
        $imagePath = $plant->image_path;

        $plant->delete();
        $this->deleteImage($imagePath);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Tanaman induk "'.$name.'" beserta varietas dan fase terkait berhasil dihapus.');
    }

    /**
     * Simpan gambar ke public/images/plants dan kembalikan path relatifnya.
     */
    private function storeImage(UploadedFile $file, string $slug): string
    {
        $directory = public_path('images/plants');
        File::ensureDirectoryExists($directory);

        $extension = $file->extension() ?: 'jpg';
        $filename = $slug.'-'.Str::lower(Str::random(8)).'.'.$extension;
        $file->move($directory, $filename);

        return 'images/plants/'.$filename;
    }

    /**
     * Hapus berkas gambar lokal hanya bila berada di folder unggahan tanaman.
     */
    private function deleteImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'images/plants/')) {
            return;
        }

        $basename = basename($path);

        if ($basename === '' || $basename === '.gitkeep') {
            return;
        }

        $fullPath = public_path($path);

        if (is_file($fullPath)) {
            File::delete($fullPath);
        }
    }
}
