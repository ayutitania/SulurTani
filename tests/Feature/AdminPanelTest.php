<?php

namespace Tests\Feature;

use App\Models\GrowthStage;
use App\Models\Plant;
use App\Models\SeasonSetting;
use App\Models\SeedVariety;
use App\Models\StageFertilizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Made Putra',
            'email' => 'admin@sulurtani.test',
            'password' => bcrypt('sulurtani123'),
        ]);
    }

    private function seedPlant(string $name = 'Cabai', string $slug = 'cabai'): Plant
    {
        return Plant::query()->create([
            'name' => $name,
            'slug' => $slug,
            'category' => 'sayur_buah',
            'altitude_zone' => 'keduanya',
            'ideal_season' => 'sepanjang_tahun',
            'soil_ph' => '5,5-6,8',
            'spacing_cm' => '50 x 60 cm',
            'sunlight' => 'Sinar matahari penuh',
            'summary' => 'Komoditas hortikultura unggulan Bali.',
            'bali_tips' => 'Gunakan mulsa perak saat musim hujan.',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/login')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/tanaman-induk')->assertRedirect('/login');
        $this->get('/admin/varietas')->assertRedirect('/login');
        $this->get('/admin/pengaturan-musim')->assertRedirect('/login');
    }

    public function test_admin_can_login_with_validation_and_logout(): void
    {
        $admin = $this->createAdmin();

        $this->get('/login')->assertOk()->assertSee('Masuk Panel Admin');

        $this->post('/login', [
            'email' => '',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'salah-banget',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'sulurtani123',
        ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('success');

        $this->assertAuthenticatedAs($admin);

        // Admin yang sudah login diarahkan langsung ke dashboard saat membuka /login.
        $this->get('/login')->assertRedirect('/admin/dashboard');

        $this->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionHas('success');

        $this->assertGuest();
    }

    public function test_dashboard_displays_real_kpis_and_shortcuts(): void
    {
        $admin = $this->createAdmin();
        $plant = $this->seedPlant();

        SeedVariety::query()->create([
            'plant_id' => $plant->id,
            'variety_name' => 'Rawit Hibrida',
            'slug' => 'rawit-hibrida',
            'days_to_harvest' => 75,
            'water_need' => 'Sedang',
            'rain_tolerance' => 'Baik (tahan hujan)',
            'difficulty' => 'Mudah',
            'yield_estimate' => '10 ton/ha',
            'pros' => 'Tahan penyakit',
            'cons' => 'Harga benih lebih tinggi',
        ]);

        $stage = GrowthStage::query()->create([
            'plant_id' => $plant->id,
            'stage_order' => 1,
            'stage_name' => 'Persemaian',
            'stage_key' => 'semai',
            'start_day' => 1,
            'end_day' => 14,
            'care_guide' => 'Jaga kelembapan media semai.',
            'common_issues' => ['Rebah semai'],
        ]);

        StageFertilizer::query()->create([
            'stage_id' => $stage->id,
            'fertilizer_name' => 'Kompos Halus',
            'type' => 'organik',
            'trigger_day' => 3,
            'dosage' => '1 genggam/tray',
            'application_method' => 'Dicampur merata ke media semai.',
        ]);

        SeasonSetting::query()->create([
            'current_season' => 'kemarau',
            'rainy_months' => [11, 12, 1, 2, 3],
            'dry_months' => [4, 5, 6, 7, 8, 9, 10],
            'rainy_message' => 'Pesan hujan.',
            'dry_message' => 'Pesan kemarau.',
            'reference_note' => 'BMKG Bali Uji',
            'auto_detect' => false,
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Total Tanaman Induk')
            ->assertSee('Total Varietas Terdaftar')
            ->assertSee('Total Fase & Pupuk')
            ->assertSee('1 jadwal pupuk terdaftar')
            ->assertSee('Musim Kemarau')
            ->assertSee('BMKG Bali Uji')
            ->assertSee('Pintasan Cepat');
    }

    public function test_admin_can_crud_plants_with_unique_slug_and_image_upload(): void
    {
        $admin = $this->createAdmin();
        $this->seedPlant('Tomat', 'tomat');

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $image = UploadedFile::fake()->createWithContent('tomat-uji.png', $tinyPng);

        $this->actingAs($admin)
            ->post('/admin/tanaman-induk', [
                'name' => 'Tomat',
                'category' => 'sayur_buah',
                'altitude_zone' => 'keduanya',
                'ideal_season' => 'kemarau',
                'soil_ph' => '6,0-6,8',
                'spacing_cm' => '50 x 60 cm',
                'sunlight' => 'Penuh',
                'summary' => 'Tomat segar dataran rendah.',
                'bali_tips' => 'Pasang ajir sejak dini.',
                'image' => $image,
            ])
            ->assertRedirect('/admin/tanaman-induk')
            ->assertSessionHas('success');

        $created = Plant::query()->where('slug', 'tomat-2')->firstOrFail();
        $this->assertNotNull($created->image_path);
        $this->assertStringStartsWith('images/plants/tomat-2-', $created->image_path);
        $uploadedFullPath = public_path($created->image_path);
        $this->assertFileExists($uploadedFullPath);

        try {
            $this->actingAs($admin)
                ->get('/admin/tanaman-induk?q=Tomat&kategori=sayur')
                ->assertOk()
                ->assertSee('Tomat');

            $this->actingAs($admin)
                ->put("/admin/tanaman-induk/{$created->id}", [
                    'name' => 'Tomat Ceri Bali',
                    'category' => 'sayur_buah',
                    'altitude_zone' => 'tinggi',
                    'ideal_season' => 'kemarau',
                    'soil_ph' => '6,0-6,8',
                    'spacing_cm' => '50 x 60 cm',
                    'sunlight' => 'Penuh',
                    'summary' => 'Tomat ceri manis.',
                    'bali_tips' => 'Cocok untuk Bedugul.',
                    'remove_image' => '1',
                ])
                ->assertRedirect('/admin/tanaman-induk')
                ->assertSessionHas('success');

            $created->refresh();
            $this->assertSame('tomat-ceri-bali', $created->slug);
            $this->assertNull($created->image_path);
            $this->assertFileDoesNotExist($uploadedFullPath);

            $this->actingAs($admin)
                ->delete("/admin/tanaman-induk/{$created->id}")
                ->assertRedirect('/admin/tanaman-induk')
                ->assertSessionHas('success');

            $this->assertDatabaseMissing('plants', ['id' => $created->id]);
        } finally {
            if (is_file($uploadedFullPath)) {
                File::delete($uploadedFullPath);
            }
        }
    }

    public function test_admin_can_crud_varieties(): void
    {
        $admin = $this->createAdmin();
        $plant = $this->seedPlant();

        $this->actingAs($admin)
            ->post('/admin/varietas', [
                'plant_id' => $plant->id,
                'variety_name' => 'Rawit Bali',
                'days_to_harvest' => 80,
                'water_need' => 'Sedang',
                'rain_tolerance' => 'Baik',
                'difficulty' => 'Mudah',
                'yield_estimate' => '9 ton/ha',
                'pros' => 'Pedas kuat',
                'cons' => 'Perlu pemangkasan rutin',
            ])
            ->assertRedirect('/admin/varietas')
            ->assertSessionHas('success');

        $variety = SeedVariety::query()->firstOrFail();
        $this->assertSame('rawit-bali', $variety->slug);

        $this->actingAs($admin)
            ->get("/admin/varietas?plant_id={$plant->id}&q=Rawit")
            ->assertOk()
            ->assertSee('Rawit Bali');

        $this->actingAs($admin)
            ->put("/admin/varietas/{$variety->id}", [
                'plant_id' => $plant->id,
                'variety_name' => 'Rawit Bali Super',
                'days_to_harvest' => 75,
                'water_need' => 'Sedang',
                'rain_tolerance' => 'Baik',
                'difficulty' => 'Mudah',
                'yield_estimate' => '10 ton/ha',
                'pros' => 'Cepat panen',
                'cons' => 'Sensitif genangan',
            ])
            ->assertRedirect('/admin/varietas')
            ->assertSessionHas('success');

        $variety->refresh();
        $this->assertSame('rawit-bali-super', $variety->slug);
        $this->assertSame(75, $variety->days_to_harvest);

        $this->actingAs($admin)
            ->delete("/admin/varietas/{$variety->id}")
            ->assertRedirect('/admin/varietas')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('seed_varieties', ['id' => $variety->id]);
    }

    public function test_admin_can_crud_growth_stages_and_fertilizers_preserving_ids(): void
    {
        $admin = $this->createAdmin();
        $plant = $this->seedPlant();

        $this->actingAs($admin)
            ->get("/admin/varietas/fase/create?tanaman={$plant->id}")
            ->assertOk()
            ->assertSee('fertilizers[', false)
            ->assertSee("][fertilizer_name]", false);

        // Simpan fase dengan dua baris pupuk (validasi struktur array seperti form bracket notation).
        $this->actingAs($admin)
            ->post('/admin/varietas/fase', [
                'plant_id' => $plant->id,
                'stage_order' => 1,
                'stage_name' => 'Persemaian',
                'stage_key' => 'semai',
                'start_day' => 1,
                'end_day' => 14,
                'care_guide' => 'Siram pagi dan sore menggunakan sprayer halus.',
                'common_issues_text' => "Rebah semai\nSemut\n\nRebah semai",
                'fertilizers' => [
                    [
                        'fertilizer_name' => 'Kompos Halus',
                        'type' => 'organik',
                        'trigger_day' => 3,
                        'dosage' => '1 genggam/tray',
                        'application_method' => 'Campurkan ke media semai.',
                    ],
                    [
                        'fertilizer_name' => 'POC Sayur',
                        'type' => 'organik',
                        'trigger_day' => 10,
                        'dosage' => '5 ml/liter',
                        'application_method' => 'Dikocor tipis ke akar.',
                    ],
                ],
            ])
            ->assertRedirect("/admin/varietas?tab=fase&tanaman={$plant->id}")
            ->assertSessionHas('success');

        $stage = GrowthStage::query()->with('fertilizers')->firstOrFail();
        $this->assertSame(['Rebah semai', 'Semut'], $stage->common_issues);
        $this->assertCount(2, $stage->fertilizers);

        $firstFert = $stage->fertilizers->firstWhere('fertilizer_name', 'Kompos Halus');
        $secondFert = $stage->fertilizers->firstWhere('fertilizer_name', 'POC Sayur');

        // Validasi penolakan duplikat urutan/kunci fase & end_day < start_day.
        $this->actingAs($admin)
            ->post('/admin/varietas/fase', [
                'plant_id' => $plant->id,
                'stage_order' => 1,
                'stage_name' => 'Duplikat',
                'stage_key' => 'semai',
                'start_day' => 10,
                'end_day' => 5,
                'care_guide' => 'Salah.',
            ])
            ->assertSessionHasErrors(['stage_order', 'stage_key', 'end_day']);

        // Update: pertahankan ID pupuk pertama, hapus kedua, tambah pupuk ketiga.
        $this->actingAs($admin)
            ->put("/admin/varietas/fase/{$stage->id}", [
                'plant_id' => $plant->id,
                'stage_order' => 1,
                'stage_name' => 'Persemaian Awal',
                'stage_key' => 'semai',
                'start_day' => 1,
                'end_day' => 16,
                'care_guide' => 'Panduan diperbarui.',
                'common_issues_text' => 'Kutu kebul',
                'fertilizers' => [
                    [
                        'id' => $firstFert->id,
                        'fertilizer_name' => 'Kompos Matang',
                        'type' => 'organik',
                        'trigger_day' => 4,
                        'dosage' => '2 genggam/tray',
                        'application_method' => 'Ditabur rata.',
                    ],
                    [
                        'fertilizer_name' => 'NPK Cair',
                        'type' => 'anorganik',
                        'trigger_day' => 12,
                        'dosage' => '2 gram/liter',
                        'application_method' => 'Dikocor pagi hari.',
                    ],
                ],
            ])
            ->assertRedirect("/admin/varietas?tab=fase&tanaman={$plant->id}")
            ->assertSessionHas('success');

        $stage->refresh()->load('fertilizers');
        $this->assertSame('Persemaian Awal', $stage->stage_name);
        $this->assertCount(2, $stage->fertilizers);
        $this->assertTrue($stage->fertilizers->contains('id', $firstFert->id));
        $this->assertDatabaseMissing('stage_fertilizers', ['id' => $secondFert->id]);
        $this->assertDatabaseHas('stage_fertilizers', ['id' => $firstFert->id, 'fertilizer_name' => 'Kompos Matang']);
        $this->assertDatabaseHas('stage_fertilizers', ['stage_id' => $stage->id, 'fertilizer_name' => 'NPK Cair']);

        $this->actingAs($admin)
            ->delete("/admin/varietas/fase/{$stage->id}")
            ->assertRedirect("/admin/varietas?tab=fase&tanaman={$plant->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('growth_stages', ['id' => $stage->id]);
        $this->assertDatabaseCount('stage_fertilizers', 0);
    }

    public function test_admin_can_update_season_settings_and_public_pages_reflect_changes(): void
    {
        $admin = $this->createAdmin();
        $this->seedPlant();

        // Tolak bulan yang tumpang tindih.
        $this->actingAs($admin)
            ->put('/admin/pengaturan-musim', [
                'auto_detect' => '1',
                'current_season' => 'hujan',
                'rainy_months' => [11, 12, 1, 2, 3, 4],
                'dry_months' => [4, 5, 6, 7, 8, 9, 10],
                'rainy_message' => 'Hujan.',
                'dry_message' => 'Kemarau.',
            ])
            ->assertSessionHasErrors(['dry_months']);

        $this->actingAs($admin)
            ->put('/admin/pengaturan-musim', [
                'auto_detect' => '0',
                'current_season' => 'kemarau',
                'rainy_months' => [10, 11, 12, 1, 2, 3],
                'dry_months' => [4, 5, 6, 7, 8, 9],
                'rainy_message' => 'Waspada hujan lebat di Bali.',
                'dry_message' => 'Siram pagi dan sore selama kemarau Bali.',
                'reference_note' => 'BMKG Bali Desember 2026',
            ])
            ->assertRedirect('/admin/pengaturan-musim')
            ->assertSessionHas('success');

        // Beranda langsung menampilkan musim manual dan pesan baru.
        $this->get('/')
            ->assertOk()
            ->assertSee('Musim Kemarau di Bali')
            ->assertSee('Musim aktif manual')
            ->assertSee('Siram pagi dan sore selama kemarau Bali.');

        // Kalender publik memuat data musim yang sudah diperbarui.
        $this->get('/kalender')
            ->assertOk()
            ->assertSee('Waspada hujan lebat di Bali.')
            ->assertSee('Siram pagi dan sore selama kemarau Bali.')
            ->assertSee('BMKG Bali Desember 2026');
    }
}
