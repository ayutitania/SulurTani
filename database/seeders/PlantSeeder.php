<?php

namespace Database\Seeders;

use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\SeedVariety;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/seed-tanaman-bali.json');

        if (! file_exists($path)) {
            throw new RuntimeException("Berkas data seed tidak ditemukan: {$path}");
        }

        $data = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $plants = $data['plants'] ?? [];

        DB::transaction(function () use ($plants): void {
            foreach ($plants as $plantData) {
                $this->seedPlant($plantData);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedPlant(array $data): void
    {
        $plant = Plant::query()->updateOrCreate(
            ['slug' => $data['slug']],
            [
                'name' => $data['name'],
                'category' => $data['category'],
                'altitude_zone' => $data['altitude_zone'],
                'ideal_season' => $data['ideal_season'],
                'soil_ph' => $data['soil_ph'],
                'spacing_cm' => $data['spacing_cm'],
                'sunlight' => $data['sunlight'],
                'image_path' => $data['image_path'] ?? null,
                'summary' => $data['summary'],
                'bali_tips' => $data['bali_tips'],
            ],
        );

        foreach ($data['varieties'] as $varietyData) {
            SeedVariety::query()->updateOrCreate(
                ['slug' => $varietyData['slug']],
                [
                    'plant_id' => $plant->id,
                    'variety_name' => $varietyData['variety_name'],
                    'days_to_harvest' => $varietyData['days_to_harvest'],
                    'water_need' => $varietyData['water_need'],
                    'rain_tolerance' => $varietyData['rain_tolerance'],
                    'difficulty' => $varietyData['difficulty'],
                    'yield_estimate' => $varietyData['yield_estimate'],
                    'pros' => $varietyData['pros'],
                    'cons' => $varietyData['cons'],
                ],
            );
        }

        foreach ($data['stages'] as $stageData) {
            $stage = GrowthStage::query()->updateOrCreate(
                [
                    'plant_id' => $plant->id,
                    'stage_key' => $stageData['stage_key'],
                ],
                [
                    'stage_order' => $stageData['stage_order'],
                    'stage_name' => $stageData['stage_name'],
                    'start_day' => $stageData['start_day'],
                    'end_day' => $stageData['end_day'],
                    'care_guide' => $stageData['care_guide'],
                    'common_issues' => $stageData['common_issues'],
                ],
            );

            $stage->fertilizers()->delete();

            foreach ($stageData['fertilizers'] as $fertilizerData) {
                $stage->fertilizers()->create([
                    'fertilizer_name' => $fertilizerData['fertilizer_name'],
                    'type' => $fertilizerData['type'],
                    'trigger_day' => $fertilizerData['trigger_day'],
                    'dosage' => $fertilizerData['dosage'],
                    'application_method' => $fertilizerData['application_method'],
                ]);
            }
        }
    }
}
