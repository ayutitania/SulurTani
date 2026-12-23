<?php

namespace Tests\Feature;

use App\Models\Plant;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\PlantSeeder;
use Database\Seeders\SeasonSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            SeasonSettingSeeder::class,
            AdminUserSeeder::class,
            PlantSeeder::class,
        ]);
    }

    public function test_public_navigation_flow_succeeds_and_all_plant_images_exist(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sulur Tani')
            ->assertSee('images/hero-bali.jpeg', false)
            ->assertSee('Rekomendasi Bulan Ini')
            ->assertSee('Lihat seluruh 6 komoditas di Katalog Tanaman');

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('Cabai')
            ->assertSee('Tomat')
            ->assertSee('Terong')
            ->assertSee('Kubis')
            ->assertSee('Semangka')
            ->assertSee('Stroberi');

        $plants = Plant::query()->orderBy('id')->get();
        $this->assertCount(6, $plants);

        foreach ($plants as $plant) {
            $this->assertNotNull($plant->image_path, "Plant {$plant->slug} missing image_path");
            $this->assertFileExists(public_path($plant->image_path), "File missing for {$plant->slug}");

            $this->get("/tanaman/{$plant->slug}")
                ->assertOk()
                ->assertSee($plant->name)
                ->assertSee($plant->image_path, false);
        }

        $this->get('/bandingkan')->assertOk();
        $this->get('/kalender')->assertOk();
    }

    public function test_compare_fastest_badge_is_accurate_across_plants(): void
    {
        // Cabai Rawit Hibrida (75 hari) vs Terong Ungu Hibrida (70 hari) -> hanya 70 hari yang Tercepat.
        $response = $this->get('/bandingkan?ids=rawit-hibrida,terong-ungu-hibrida');
        $response->assertOk();

        $html = $response->getContent();

        // Di dalam tabel perbandingan hanya boleh ada 1 badge Tercepat (untuk 70 hari).
        $this->assertMatchesRegularExpression('/70 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $html);
        $this->assertDoesNotMatchRegularExpression('/75 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $html);

        // 3 varietas lintas tanaman: 90 vs 75 vs 70 -> tetap hanya 70 hari yang Tercepat.
        $threeWay = $this->get('/bandingkan?ids=rawit-lokal-bali,rawit-hibrida,terong-ungu-hibrida');
        $threeWay->assertOk();
        $threeHtml = $threeWay->getContent();

        $this->assertMatchesRegularExpression('/70 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $threeHtml);
        $this->assertDoesNotMatchRegularExpression('/75 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $threeHtml);
        $this->assertDoesNotMatchRegularExpression('/90 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $threeHtml);

        // Seri (70 hari vs 70 hari) -> keduanya mendapat badge Tercepat.
        $tie = $this->get('/bandingkan?ids=terong-ungu-hibrida,terong-gelatik-hijau');
        $tie->assertOk();
        $this->assertSame(
            2,
            preg_match_all('/70 hari<\/span>\s*<span[^>]*>\s*Tercepat\s*<\/span>/u', $tie->getContent()),
        );
    }

    public function test_calendar_accepts_variety_query_param_and_renders_valid_schedule(): void
    {
        $this->get('/kalender?varietas=terong-ungu-hibrida')
            ->assertOk()
            ->assertSee('terong-ungu-hibrida', false)
            ->assertSee('Kalender Tanam Interaktif');
    }
}
