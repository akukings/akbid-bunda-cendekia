<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsAnnouncementPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menautkan_kartu_berita_dan_pengumuman_ke_halaman_detail(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $news = News::query()->where('status', 'published')->firstOrFail();
        $announcement = Announcement::query()->where('status', 'published')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee(route('news.show', $news->slug), false)
            ->assertSee(route('announcements.show', $announcement->slug), false)
            ->assertSee(route('news.index'), false)
            ->assertSee(route('announcements.index'), false);
    }

    public function test_daftar_berita_berpaginasi_bisa_dicari_dan_difilter(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $author = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        for ($i = 1; $i <= 5; $i++) {
            News::query()->create([
                'title' => 'Berita Tambahan '.$i,
                'category' => 'Berita',
                'published_at' => '2026-11-0'.$i.' 09:00:00',
                'status' => 'published',
                'body' => 'Isi berita tambahan nomor '.$i.' untuk menguji paginasi daftar berita.',
                'user_id' => $author->id,
            ]);
        }

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita &amp; Pengumuman Kampus', false)
            ->assertViewHas('news', function ($news): bool {
                return $news->count() === 6
                    && $news->total() === 8
                    && $news->perPage() === 6
                    && $news->lastPage() === 2;
            });

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertViewHas('news', fn ($news): bool => $news->currentPage() === 2 && $news->count() === 2);

        $this->get('/berita?q=RSUD')
            ->assertOk()
            ->assertSee('Kerja Sama Praktik Klinik dengan RSUD Sleman')
            ->assertDontSee('Berita Tambahan 1')
            ->assertViewHas('news', fn ($news): bool => $news->total() === 1);

        $this->get('/berita?kategori=prestasi')
            ->assertOk()
            ->assertSee('Mahasiswa D-III Kebidanan Gelar Pemeriksaan Kesehatan Gratis')
            ->assertDontSee('Kerja Sama Praktik Klinik dengan RSUD Sleman')
            ->assertViewHas('news', fn ($news): bool => $news->total() === 1);
    }

    public function test_daftar_pengumuman_berpaginasi_bisa_dicari_dan_difilter(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Resmi')
            ->assertSee('Jadwal Pengisian KRS Semester Ganjil 2026/2027')
            ->assertDontSee('Pendaftaran Beasiswa Yayasan Bunda Cendekia')
            ->assertViewHas('announcements', fn ($announcements): bool => $announcements->total() === 3);

        $this->get('/pengumuman?kategori=Penting')
            ->assertOk()
            ->assertSee('Jadwal Pengisian KRS Semester Ganjil 2026/2027')
            ->assertDontSee('Pembekalan Praktik Kebidanan Komunitas')
            ->assertViewHas('announcements', fn ($announcements): bool => $announcements->total() === 1);

        $this->get('/pengumuman?q=logbook')
            ->assertOk()
            ->assertSee('Pembekalan Praktik Kebidanan Komunitas')
            ->assertViewHas('announcements', fn ($announcements): bool => $announcements->total() === 1);
    }

    public function test_halaman_detail_berita_menampilkan_isi_lengkap_dan_menolak_draf(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $author = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $news = News::query()->where('title', 'Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%')->firstOrFail();

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee($news->title)
            ->assertSee('Sebanyak 62 lulusan angkatan XVII dinyatakan kompeten pada UKOM Nasional periode September 2026.')
            ->assertSee($author->name)
            ->assertSee('Kembali ke Berita &amp; Pengumuman', false);

        $withPoints = News::query()->create([
            'title' => 'Berita Dengan Poin Rincian',
            'category' => 'Berita',
            'published_at' => now()->subDay(),
            'status' => 'published',
            'body' => "Paragraf pembuka berita yang cukup panjang untuk ditampilkan.\n- Poin pertama yang perlu diketahui\n- Poin kedua yang perlu diketahui",
            'user_id' => $author->id,
        ]);

        $this->get('/berita/'.$withPoints->slug)
            ->assertOk()
            ->assertSee('Berita Dengan Poin Rincian')
            ->assertSee('Rincian Informasi')
            ->assertSee('Poin pertama yang perlu diketahui')
            ->assertSee('Paragraf pembuka berita yang cukup panjang untuk ditampilkan.')
            ->assertDontSee("Paragraf pembuka berita yang cukup panjang untuk ditampilkan.\n- Poin pertama", false);

        News::query()->create([
            'title' => 'Berita Draf Detail',
            'category' => 'Berita',
            'published_at' => now()->subDay(),
            'status' => 'draft',
            'body' => 'Berita draf ini tidak boleh dapat diakses melalui halaman detail publik.',
            'user_id' => $author->id,
        ]);

        $this->get('/berita/berita-draf-detail')->assertNotFound();
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_halaman_detail_pengumuman_menampilkan_isi_lengkap_dan_menolak_draf(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $announcement = Announcement::query()
            ->where('title', 'Jadwal Pengisian KRS Semester Ganjil 2026/2027')
            ->firstOrFail();
        $this->assertNotNull($announcement->author);

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee($announcement->author->name)
            ->assertDontSee('hero_kampus_kebidanan.jpg', false);

        $this->get('/pengumuman/'.$announcement->slug)
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($announcement->body)
            ->assertSee($announcement->author->name)
            ->assertDontSee('hero_kampus_kebidanan.jpg', false)
            ->assertSee('Kembali ke Daftar Pengumuman');

        $this->get('/pengumuman/pendaftaran-beasiswa-yayasan-bunda-cendekia')->assertNotFound();
        $this->get('/pengumuman/slug-yang-tidak-ada')->assertNotFound();
    }
}
