<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'stage_id',
    'fertilizer_name',
    'type',
    'trigger_day',
    'dosage',
    'application_method',
])]
class StageFertilizer extends Model
{
    /**
     * Label jenis pupuk berdasarkan nilai enum.
     *
     * @var array<string, string>
     */
    public const TYPE_LABELS = [
        'organik' => 'Organik',
        'anorganik' => 'Anorganik',
    ];

    /**
     * Fase perkembangan yang memiliki jadwal pemupukan ini.
     *
     * @return BelongsTo<GrowthStage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(GrowthStage::class, 'stage_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'trigger_day' => 'integer',
        ];
    }
}
