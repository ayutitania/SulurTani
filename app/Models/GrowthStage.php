<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'plant_id',
    'stage_order',
    'stage_name',
    'stage_key',
    'start_day',
    'end_day',
    'care_guide',
    'common_issues',
])]
class GrowthStage extends Model
{
    /**
     * Label fase perkembangan berdasarkan kunci fase.
     *
     * @var array<string, string>
     */
    public const STAGE_KEY_LABELS = [
        'semai' => 'Persemaian',
        'vegetatif' => 'Vegetatif',
        'bunga' => 'Pembungaan',
        'buah' => 'Pembuahan',
        'panen' => 'Panen',
    ];

    /**
     * Tanaman induk yang memiliki fase perkembangan ini.
     *
     * @return BelongsTo<Plant, $this>
     */
    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    /**
     * Jadwal pemupukan pada fase ini, diurutkan berdasarkan hari pemicu.
     *
     * @return HasMany<StageFertilizer, $this>
     */
    public function fertilizers(): HasMany
    {
        return $this->hasMany(StageFertilizer::class, 'stage_id')->orderBy('trigger_day');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stage_order' => 'integer',
            'start_day' => 'integer',
            'end_day' => 'integer',
            'common_issues' => 'array',
        ];
    }
}
