<?php

namespace Tests\Feature\Api\V1;

use App\Models\Dataset;
use App\Models\DatasetValue;
use App\Models\Opd;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SatuDataApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_themes_and_opds(): void
    {
        $theme = Theme::create([
            'name' => 'Kesehatan',
            'slug' => 'kesehatan',
            'icon' => 'heart',
        ]);

        $opd = Opd::create([
            'name' => 'Dinas Kesehatan',
            'slug' => 'dinas-kesehatan',
            'short_name' => 'Dinkes',
        ]);

        Dataset::create([
            'theme_id' => $theme->id,
            'opd_id' => $opd->id,
            'title' => 'Jumlah Puskesmas',
            'slug' => 'jumlah-puskesmas',
            'unit' => 'Unit',
            'release_year' => 2025,
        ]);

        $this->getJson('/api/v1/themes')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'slug', 'icon', 'datasets_count'],
                ],
            ])
            ->assertJsonFragment([
                'slug' => 'kesehatan',
                'datasets_count' => 1,
            ]);

        $this->getJson('/api/v1/opds')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'slug', 'short_name', 'datasets_count'],
                ],
            ])
            ->assertJsonFragment([
                'slug' => 'dinas-kesehatan',
                'datasets_count' => 1,
            ]);
    }

    public function test_can_fetch_dataset_list_with_search_and_filters(): void
    {
        $kesehatan = Theme::create(['name' => 'Kesehatan', 'slug' => 'kesehatan']);
        $pendidikan = Theme::create(['name' => 'Pendidikan', 'slug' => 'pendidikan']);

        $dinkes = Opd::create(['name' => 'Dinas Kesehatan', 'slug' => 'dinas-kesehatan', 'short_name' => 'Dinkes']);
        $disdik = Opd::create(['name' => 'Dinas Pendidikan', 'slug' => 'dinas-pendidikan', 'short_name' => 'Disdik']);

        Dataset::create([
            'theme_id' => $kesehatan->id,
            'opd_id' => $dinkes->id,
            'title' => 'Jumlah Puskesmas Kota Pontianak',
            'slug' => 'jumlah-puskesmas-kota-pontianak',
            'description' => 'Data fasilitas kesehatan tingkat pertama.',
            'unit' => 'Unit',
            'release_year' => 2025,
        ]);

        Dataset::create([
            'theme_id' => $pendidikan->id,
            'opd_id' => $disdik->id,
            'title' => 'Jumlah Sekolah Dasar',
            'slug' => 'jumlah-sekolah-dasar',
            'description' => 'Data satuan pendidikan dasar.',
            'unit' => 'Unit',
            'release_year' => 2024,
        ]);

        $this->getJson('/api/v1/datasets')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/v1/datasets?search=Puskesmas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['slug' => 'jumlah-puskesmas-kota-pontianak']);

        $this->getJson('/api/v1/datasets?theme=pendidikan')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['slug' => 'jumlah-sekolah-dasar']);

        $this->getJson('/api/v1/datasets?opd=dinas-kesehatan')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['slug' => 'jumlah-puskesmas-kota-pontianak']);
    }

    public function test_can_fetch_dataset_detail_and_returns_404_when_not_found(): void
    {
        $theme = Theme::create(['name' => 'Kependudukan', 'slug' => 'kependudukan']);
        $opd = Opd::create(['name' => 'Disdukcapil', 'slug' => 'disdukcapil']);

        $dataset = Dataset::create([
            'theme_id' => $theme->id,
            'opd_id' => $opd->id,
            'title' => 'Jumlah Penduduk',
            'slug' => 'jumlah-penduduk',
            'unit' => 'Jiwa',
            'release_year' => 2025,
        ]);

        DatasetValue::create([
            'dataset_id' => $dataset->id,
            'label' => 'Pontianak Kota',
            'year' => 2025,
            'value' => 129850,
        ]);

        DatasetValue::create([
            'dataset_id' => $dataset->id,
            'label' => 'Pontianak Barat',
            'year' => 2025,
            'value' => 153640,
        ]);

        $this->getJson('/api/v1/datasets/jumlah-penduduk')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'slug',
                    'unit',
                    'theme' => ['id', 'name', 'slug'],
                    'opd' => ['id', 'name', 'slug'],
                    'values' => [
                        ['id', 'label', 'year', 'value'],
                    ],
                ],
            ])
            ->assertJsonCount(2, 'data.values');

        $this->getJson('/api/v1/datasets/slug-tidak-ditemukan')
            ->assertNotFound();
    }

    public function test_can_export_dataset_to_csv_and_download_template(): void
    {
        $theme = Theme::create(['name' => 'Ekonomi', 'slug' => 'ekonomi']);
        $opd = Opd::create(['name' => 'Diskumdag', 'slug' => 'diskumdag']);

        $dataset = Dataset::create([
            'theme_id' => $theme->id,
            'opd_id' => $opd->id,
            'title' => 'Jumlah UMKM',
            'slug' => 'jumlah-umkm',
            'unit' => 'Unit',
            'release_year' => 2025,
        ]);

        DatasetValue::create([
            'dataset_id' => $dataset->id,
            'label' => 'Pontianak Kota',
            'year' => 2025,
            'value' => 7340,
        ]);

        $exportResponse = $this->get('/api/v1/datasets/jumlah-umkm/export/csv');
        $exportResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $exportResponse->headers->get('Content-Type'));

        $templateResponse = $this->get('/api/v1/datasets/template/csv');
        $templateResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $templateResponse->headers->get('Content-Type'));
    }

    public function test_user_can_login_with_valid_credentials_and_fails_with_invalid(): void
    {
        User::factory()->create([
            'email' => 'admin@pontianak.go.id',
            'password' => Hash::make('PasswordKuat123!'),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@pontianak.go.id',
            'password' => 'PasswordKuat123!',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in_minutes',
                'user' => ['id', 'name', 'email'],
            ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@pontianak.go.id',
            'password' => 'salah-password',
        ])->assertUnauthorized();
    }

    public function test_authenticated_user_can_logout_and_revoke_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_guest_cannot_store_dataset(): void
    {
        $this->postJson('/api/v1/datasets', [
            'title' => 'Dataset Tanpa Auth',
        ])->assertUnauthorized();
    }

    public function test_authenticated_user_can_store_dataset_via_manual_json(): void
    {
        $user = User::factory()->create();
        $theme = Theme::create(['name' => 'Infrastruktur', 'slug' => 'infrastruktur']);
        $opd = Opd::create(['name' => 'DPUPR', 'slug' => 'dpupr']);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/datasets', [
            'theme_id' => $theme->id,
            'opd_id' => $opd->id,
            'title' => 'Panjang Jalan Kondisi Baik',
            'description' => 'Data panjang ruas jalan kota.',
            'unit' => 'Km',
            'release_year' => 2025,
            'values' => [
                ['label' => 'Pontianak Kota', 'year' => 2025, 'value' => 71.20],
                ['label' => 'Pontianak Barat', 'year' => 2025, 'value' => 64.85],
            ],
        ])
            ->assertCreated()
            ->assertJsonFragment(['title' => 'Panjang Jalan Kondisi Baik'])
            ->assertJsonCount(2, 'data.values');

        $this->assertDatabaseHas('datasets', [
            'title' => 'Panjang Jalan Kondisi Baik',
            'unit' => 'Km',
        ]);

        $this->assertDatabaseHas('dataset_values', [
            'label' => 'Pontianak Kota',
            'year' => 2025,
            'value' => 71.20,
        ]);
    }

    public function test_authenticated_user_can_store_dataset_via_csv_upload(): void
    {
        $user = User::factory()->create();
        $theme = Theme::create(['name' => 'Pendidikan', 'slug' => 'pendidikan']);
        $opd = Opd::create(['name' => 'Disdikbud', 'slug' => 'disdikbud']);

        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->createWithContent(
            'data.csv',
            "label,tahun,nilai\nPontianak Kota,2025,150\nPontianak Barat,2025,200"
        );

        $this->postJson('/api/v1/datasets', [
            'theme_id' => $theme->id,
            'opd_id' => $opd->id,
            'title' => 'Jumlah Ruang Kelas Baru',
            'unit' => 'Unit',
            'release_year' => 2025,
            'file' => $file,
        ])
            ->assertCreated()
            ->assertJsonCount(2, 'data.values');

        $this->assertDatabaseHas('datasets', [
            'title' => 'Jumlah Ruang Kelas Baru',
        ]);

        $this->assertDatabaseCount('dataset_values', 2);
    }

    public function test_store_dataset_returns_422_on_invalid_payload(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/datasets', [])
            ->assertUnprocessable();
    }
}

