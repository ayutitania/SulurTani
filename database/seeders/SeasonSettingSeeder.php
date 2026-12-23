<?php

namespace Database\Seeders;

use App\Models\SeasonSetting;
use Illuminate\Database\Seeder;

class SeasonSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SeasonSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'current_season' => 'hujan',
                'rainy_months' => [11, 12, 1, 2, 3],
                'dry_months' => [4, 5, 6, 7, 8, 9, 10],
                'rainy_message' => 'Musim Hujan Bali berlangsung November–Maret dengan puncak curah hujan Desember–Februari. Utamakan varietas tahan lembap, tinggikan bedengan minimal 30 cm, dan cek drainase setiap pagi untuk mencegah busuk akar dan jamur.',
                'dry_message' => 'Musim Kemarau Bali berlangsung April-Oktober. Perbanyak frekuensi penyiraman pada pagi dan sore hari, gunakan mulsa untuk menjaga kelembapan tanah, dan pilih varietas yang tahan panas.',
                'reference_note' => 'Acuan Klimatologi BMKG Bali 2026',
                'auto_detect' => true,
            ],
        );
    }
}
