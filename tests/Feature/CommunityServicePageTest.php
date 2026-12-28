<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityServicePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_pengabdian_menampilkan_enam_kegiatan_per_halaman(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $response = $this->get('/pengabdian');

        $response->assertOk();
        $response->assertViewHas('services', function ($services): bool {
            return $services->count() === 6
                && $services->total() === 18
                && $services->perPage() === 6
                && $services->lastPage() === 3;
        });

        $response->assertSee('Daftar Pengabdian Masyarakat');

        $secondPage = $this->get('/pengabdian?page=2');
        $secondPage->assertOk();
        $secondPage->assertViewHas('services', fn ($services): bool => $services->currentPage() === 2
            && $services->count() === 6);
    }

    public function test_pencarian_dan_filter_status_bekerja_serta_mempertahankan_query(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $search = $this->get('/pengabdian?q=stunting');
        $search->assertOk();
        $search->assertViewHas('services', fn ($services): bool => $services->total() === 2);
        $search->assertSee('Edukasi Gizi Ibu Hamil &amp; Pencegahan Stunting di Desa Sukamaju', false);

        $doneCount = CommunityService::query()->done()->count();
        $filtered = $this->get('/pengabdian?status=done');
        $filtered->assertOk();
        $filtered->assertViewHas('services', fn ($services): bool => $services->total() === $doneCount
            && $services->every(fn (CommunityService $service): bool => $service->status === 'done'));

        $combined = $this->get('/pengabdian?q=Posyandu&status=upcoming');
        $combined->assertOk();
        $combined->assertViewHas('services', function ($services): bool {
            return $services->total() > 0
                && $services->every(fn (CommunityService $service): bool => $service->status === 'upcoming');
        });

        $empty = $this->get('/pengabdian?q=zzz-tidak-ada');
        $empty->assertOk();
        $empty->assertSee('Kegiatan tidak ditemukan');
    }

    public function test_halaman_detail_pengabdian_tampil_berdasarkan_slug_dan_404_untuk_slug_tidak_ada(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $service = CommunityService::query()->where('code', 'PKM-2026-04')->firstOrFail();

        $response = $this->get('/pengabdian/'.$service->slug);

        $response->assertOk();
        $response->assertSee($service->title);
        $response->assertSee('Informasi Pelaksanaan');
        $response->assertSee('Latar Belakang &amp; Tujuan', false);
        $response->assertSee('Rangkaian Kegiatan');
        $response->assertSee('Skrining antropometri, tekanan darah, dan kadar hemoglobin bagi 45 ibu hamil.');
        $response->assertSee($service->person_in_charge);

        $this->get('/pengabdian/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_detail_pengabdian_menampilkan_nomor_kontak_yang_terhubung_ke_whatsapp(): void
    {
        $service = CommunityService::query()->create([
            'title' => 'Edukasi Kesehatan Ibu Hamil',
            'activity_date' => '2026-12-30',
            'location' => 'Posyandu Melati, Sleman',
            'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
            'contact_phone' => '0812-3456-7890',
            'status' => CommunityService::STATUS_UPCOMING,
            'description' => 'Kegiatan edukasi kesehatan ibu hamil yang lengkap untuk pengujian halaman publik.',
        ]);

        $expectedUrl = 'https://wa.me/6281234567890?text='.rawurlencode('Halo, saya ingin bertanya tentang kegiatan pengabdian masyarakat "'.$service->title.'".');

        $response = $this->get('/pengabdian/'.$service->slug);

        $response->assertOk();
        $response->assertSee('Informasi Pelaksanaan');
        $response->assertSee('Nomor Kontak');
        $response->assertSee('0812-3456-7890');
        $response->assertSee($expectedUrl, false);
        $response->assertSee('target="_blank"', false);
        $response->assertSee('rel="noopener"', false);
    }
}
