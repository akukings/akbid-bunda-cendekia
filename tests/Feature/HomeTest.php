<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_seluruh_bagian_portal(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Mencetak Bidan Profesional, Hangat, dan Berintegritas');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Kegiatan Pengabdian Masyarakat');
        $response->assertSee('Visi Institusi');
        $response->assertSee('Program Studi D-III Kebidanan');
        $response->assertSee('Fasilitas Kampus');
        $response->assertSee('Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%');
        $response->assertSee('Jadwal Pengisian KRS Semester Ganjil 2026/2027');
        $response->assertSee('PKM-2026-18');
    }

    public function test_beranda_menampilkan_konten_kartu_program_studi_dari_database(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        \App\Models\StudyProgram::query()->firstOrFail()->update([
            'program_label' => 'Program Studi Terakreditasi',
            'head_label' => 'Koordinator Program Studi',
            'courses_title' => 'Mata Kuliah Wajib',
            'stat_1_value' => '8 Sem',
            'stat_1_label' => 'Masa Studi Baru',
            'stat_3_value' => '99,1%',
            'stat_3_label' => 'Kelulusan UKOM Nasional',
            'stat_4_value' => '32+',
            'stat_4_label' => 'Mitra Praktik Baru',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Program Studi Terakreditasi');
        $response->assertSee('Koordinator Program Studi');
        $response->assertSee('Mata Kuliah Wajib');
        $response->assertSee('8 Sem');
        $response->assertSee('Masa Studi Baru');
        $response->assertSee('99,1%');
        $response->assertSee('Kelulusan UKOM Nasional');
        $response->assertSee('32+');
        $response->assertSee('Mitra Praktik Baru');
    }

    public function test_beranda_tetap_tampil_saat_konten_database_masih_kosong(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Mencetak Bidan Profesional, Hangat, dan Berintegritas');
        $response->assertSee('Program Studi D-III Kebidanan');
    }

    public function test_beranda_menampilkan_badge_status_yang_sesuai(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        CommunityService::query()->where('code', 'PKM-2026-18')->update(['status' => 'done']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Akan Datang');
        $response->assertSee('Selesai');
    }
}
