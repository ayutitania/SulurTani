<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueSlug
{
    /**
     * Buat slug unik dari teks sumber dengan akhiran angka bila sudah dipakai.
     */
    public static function make(string $source, string $table, string $column = 'slug', ?int $ignoreId = null, string $fallback = 'item'): string
    {
        $base = Str::slug($source);

        if ($base === '') {
            $base = $fallback;
        }

        $candidate = $base;
        $suffix = 2;

        while (static::exists($table, $column, $candidate, $ignoreId)) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    private static function exists(string $table, string $column, string $value, ?int $ignoreId): bool
    {
        return DB::table($table)
            ->where($column, $value)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }
}
