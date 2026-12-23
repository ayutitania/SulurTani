<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'current_season',
    'rainy_months',
    'dry_months',
    'rainy_message',
    'dry_message',
    'reference_note',
    'auto_detect',
])]
class SeasonSetting extends Model
{
    /**
     * Label musim aktif untuk tampilan pengguna.
     *
     * @var array<string, string>
     */
    public const SEASON_LABELS = [
        'hujan' => 'Musim Hujan',
        'kemarau' => 'Musim Kemarau',
    ];

    /**
     * Nama bulan dalam bahasa Indonesia.
     *
     * @var array<int, string>
     */
    public const MONTH_LABELS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * Singkatan nama bulan dalam bahasa Indonesia.
     *
     * @var array<int, string>
     */
    public const MONTH_SHORT_LABELS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Nilai bawaan ketika tabel pengaturan musim belum memiliki baris.
     *
     * @var array<string, mixed>
     */
    private const DEFAULTS = [
        'current_season' => 'hujan',
        'rainy_months' => [11, 12, 1, 2, 3],
        'dry_months' => [4, 5, 6, 7, 8, 9, 10],
        'rainy_message' => 'Musim Hujan Bali berlangsung November–Maret dengan puncak curah hujan Desember–Februari. Utamakan varietas tahan lembap, tinggikan bedengan minimal 30 cm, dan cek drainase setiap pagi untuk mencegah busuk akar dan jamur.',
        'dry_message' => 'Musim Kemarau Bali berlangsung April–Oktober. Perbanyak frekuensi penyiraman pada pagi dan sore hari, gunakan mulsa untuk menjaga kelembapan tanah, dan pilih varietas yang tahan panas.',
        'reference_note' => 'Acuan Klimatologi BMKG Bali 2026',
        'auto_detect' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rainy_months' => 'array',
            'dry_months' => 'array',
            'auto_detect' => 'boolean',
        ];
    }

    /**
     * Pengaturan musim aktif; memakai nilai bawaan bila belum tersimpan.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static(self::DEFAULTS);
    }

    /**
     * Musim yang sedang berlaku: dihitung dari bulan berjalan saat deteksi
     * otomatis aktif, atau dari pilihan manual admin saat dinonaktifkan.
     */
    public function activeSeason(?CarbonInterface $date = null): string
    {
        $manual = $this->current_season === 'kemarau' ? 'kemarau' : 'hujan';

        if (! $this->auto_detect) {
            return $manual;
        }

        $month = (int) ($date ?? now())->month;

        if (in_array($month, $this->normalizedMonths($this->rainy_months), true)) {
            return 'hujan';
        }

        if (in_array($month, $this->normalizedMonths($this->dry_months), true)) {
            return 'kemarau';
        }

        return $manual;
    }

    /**
     * Pesan rekomendasi untuk musim tertentu.
     */
    public function messageFor(string $season): string
    {
        $message = $season === 'hujan' ? $this->rainy_message : $this->dry_message;

        return trim((string) $message) !== ''
            ? (string) $message
            : (string) self::DEFAULTS[$season === 'hujan' ? 'rainy_message' : 'dry_message'];
    }

    /**
     * Daftar nomor bulan untuk musim tertentu.
     *
     * @return array<int, int>
     */
    public function monthsFor(string $season): array
    {
        return $this->normalizedMonths($season === 'hujan' ? $this->rainy_months : $this->dry_months);
    }

    /**
     * Label rentang bulan, misalnya "November – Maret" untuk rentang melingkar
     * tahun atau "Januari, Maret, Mei" bila tidak berurutan.
     *
     * @param  array<int, int|string>|null  $months
     */
    public function monthRangeLabel(?array $months = null, bool $short = false): string
    {
        $months = $this->normalizedMonths($months ?? $this->dry_months);
        $labels = $short ? self::MONTH_SHORT_LABELS : self::MONTH_LABELS;

        if ($months === []) {
            return '—';
        }

        if (count($months) === 1) {
            return $labels[$months[0]];
        }

        $count = count($months);
        $gapIndex = null;
        $gaps = 0;

        for ($index = 0; $index < $count; $index++) {
            $current = $months[$index];
            $next = $months[($index + 1) % $count];
            $expected = $current === 12 ? 1 : $current + 1;

            if ($next !== $expected) {
                $gaps++;
                $gapIndex = $index;
            }
        }

        if ($gaps === 0) {
            return $labels[$months[0]].' – '.$labels[$months[$count - 1]];
        }

        if ($gaps === 1 && $gapIndex !== null) {
            $start = $months[($gapIndex + 1) % $count];
            $end = $months[$gapIndex];

            return $labels[$start].' – '.$labels[$end];
        }

        return implode(', ', array_map(fn (int $month): string => $labels[$month], $months));
    }

    /**
     * Label jumlah bulan, misalnya "6 bulan".
     */
    public function monthCountLabel(?array $months = null): string
    {
        return count($this->normalizedMonths($months ?? $this->dry_months)).' bulan';
    }

    /**
     * @param  array<int, int|string>|null  $months
     * @return array<int, int>
     */
    private function normalizedMonths(?array $months): array
    {
        $months = array_values(array_unique(array_filter(
            array_map('intval', $months ?? []),
            fn (int $month): bool => $month >= 1 && $month <= 12,
        )));

        sort($months);

        return $months;
    }
}
