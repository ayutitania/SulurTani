<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'category',
    'altitude_zone',
    'ideal_season',
    'soil_ph',
    'spacing_cm',
    'sunlight',
    'image_path',
    'summary',
    'bali_tips',
])]
class Plant extends Model
{
    /**
     * Label kategori tanaman untuk tampilan pengguna.
     *
     * @var array<string, string>
     */
    public const CATEGORY_LABELS = [
        'sayur_buah' => 'Sayur Buah',
        'sayur_daun' => 'Sayur Daun',
        'buah_semusim' => 'Buah Semusim',
        'buah_tropis' => 'Buah Tropis',
    ];

    /**
     * Label zona lahan untuk tampilan pengguna.
     *
     * @var array<string, string>
     */
    public const ALTITUDE_LABELS = [
        'rendah' => 'Dataran Rendah',
        'tinggi' => 'Dataran Tinggi',
        'keduanya' => 'Rendah & Tinggi',
    ];

    /**
     * Label musim ideal tanam.
     *
     * @var array<string, string>
     */
    public const SEASON_LABELS = [
        'kemarau' => 'Musim Kemarau',
        'hujan' => 'Musim Hujan',
        'sepanjang_tahun' => 'Sepanjang Tahun',
    ];

    /**
     * Kelompok kategori untuk ringkasan dan filter admin.
     *
     * @var array<string, array<int, string>>
     */
    public const CATEGORY_GROUPS = [
        'sayur' => ['sayur_buah', 'sayur_daun'],
        'buah' => ['buah_semusim', 'buah_tropis'],
    ];

    /**
     * Label kelompok kategori.
     *
     * @var array<string, string>
     */
    public const CATEGORY_GROUP_LABELS = [
        'sayur' => 'Sayuran',
        'buah' => 'Buah',
    ];

    /**
     * Deskripsi zona lahan lengkap untuk tampilan admin.
     *
     * @var array<string, string>
     */
    public const ALTITUDE_DESCRIPTIONS = [
        'rendah' => 'Dataran Rendah (<400 mdpl)',
        'tinggi' => 'Dataran Tinggi (≥400 mdpl)',
        'keduanya' => 'Dataran Rendah & Tinggi',
    ];

    /**
     * Kelompok kategori tanaman: "sayur" atau "buah".
     */
    public function categoryGroup(): string
    {
        return in_array($this->category, self::CATEGORY_GROUPS['buah'], true) ? 'buah' : 'sayur';
    }

    /**
     * Label kelompok kategori tanaman: "Sayuran" atau "Buah".
     */
    public function categoryGroupLabel(): string
    {
        return self::CATEGORY_GROUP_LABELS[$this->categoryGroup()];
    }

    /**
     * Daftar varietas bibit yang dimiliki tanaman induk ini.
     *
     * @return HasMany<SeedVariety, $this>
     */
    public function varieties(): HasMany
    {
        return $this->hasMany(SeedVariety::class)->orderBy('id');
    }

    /**
     * Fase perkembangan tanaman, diurutkan dari persemaian hingga panen.
     *
     * @return HasMany<GrowthStage, $this>
     */
    public function stages(): HasMany
    {
        return $this->hasMany(GrowthStage::class)->orderBy('stage_order');
    }
}
