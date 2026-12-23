<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'plant_id',
    'variety_name',
    'slug',
    'days_to_harvest',
    'water_need',
    'rain_tolerance',
    'difficulty',
    'yield_estimate',
    'pros',
    'cons',
])]
class SeedVariety extends Model
{
    /**
     * Tanaman induk dari varietas bibit ini.
     *
     * @return BelongsTo<Plant, $this>
     */
    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'days_to_harvest' => 'integer',
        ];
    }
}
