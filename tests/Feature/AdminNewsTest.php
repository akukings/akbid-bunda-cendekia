<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\FakesSupabaseStorage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use FakesSupabaseStorage;
    use RefreshDatabase;

    private function fakePng(string $name = 'artikel.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    /**
     * @return array<string, mixed>
     */
    private function validNewsPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Workshop Asuhan Persalinan Terbaru 2027',
            'category' => 'Berita',
            'published_at' => '2027-01-10',
            'status' => 'published',
            'body' => 'Kegiatan workshop ini membahas pembaruan standar asuhan persalinan bagi mahasiswa dan dosen kebidanan.',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function validAnnouncementPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Pengumuman Libur Akademik Semester Genap',
            'category' => 'Akademik',
            'published_at' => '2027-01-12',
            'status' => 'published',
            'body' => 'Kegiatan perkuliahan diliburkan selama satu pekan dalam rangka evaluasi tengah semester ganjil.',
        ], $overrides);
    }

    public function test_editor_dapat_melihat_daftar_gabungan_dan_form_berita(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $editor = User::query()->where('role', User::ROLE_EDITOR)->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin/news')
            ->assertOk()
            ->assertSee('Kelola Berita &amp; Pengumuman', false)
            ->assertSee('Menampilkan')
            ->assertSee('Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%')
            ->assertSee('Jadwal Pengisian KRS Semester Ganjil 2026/2027')
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 7 && $articles->perPage() === 10);

        $this->actingAs($editor)->get('/admin/news/create')->assertOk()->assertSee('Tambah Berita Kampus');
        $this->actingAs($editor)->get('/admin/announcements/create')->assertOk()->assertSee('Tambah Pengumuman Akademik');
    }

    public function test_filter_kategori_dan_pencarian_pada_daftar_gabungan(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $editor = User::query()->where('role', User::ROLE_EDITOR)->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin/news?kategori=pengumuman')
            ->assertOk()
            ->assertSee('Jadwal Pengisian KRS Semester Ganjil 2026/2027')
            ->assertDontSee('Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%')
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 4);

        $this->actingAs($editor)
            ->get('/admin/news?kategori=prestasi')
            ->assertOk()
            ->assertSee('Mahasiswa D-III Kebidanan Gelar Pemeriksaan Kesehatan Gratis')
            ->assertDontSee('Kerja Sama Praktik Klinik dengan RSUD Sleman')
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 1);

        $this->actingAs($editor)
            ->get('/admin/news?q=kerjasama-tidak-ada')
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 0);
    }

    public function test_daftar_gabungan_dipaginasi_sepuluh_artikel(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        for ($i = 1; $i <= 8; $i++) {
            News::query()->create([
                'title' => 'Berita Uji '.$i,
                'category' => 'Berita',
                'published_at' => '2027-01-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'status' => 'published',
                'body' => 'Isi berita uji nomor '.$i.' yang cukup panjang untuk validasi.',
                'user_id' => $editor->id,
            ]);
        }

        for ($i = 1; $i <= 6; $i++) {
            Announcement::query()->create([
                'title' => 'Pengumuman Uji '.$i,
                'category' => 'Akademik',
                'published_at' => '2027-02-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'status' => 'published',
                'body' => 'Isi pengumuman uji nomor '.$i.' yang cukup panjang untuk validasi.',
            ]);
        }

        $this->actingAs($editor)
            ->get('/admin/news')
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->count() === 10 && $articles->total() === 14);

        $this->actingAs($editor)
            ->get('/admin/news?page=2')
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->count() === 4 && $articles->currentPage() === 2);
    }

    public function test_editor_dapat_membuat_mengubah_menghapus_berita_dengan_upload_gambar(): void
    {
        $this->fakeSupabaseStorage();
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/news', $this->validNewsPayload(['image' => $this->fakePng()]))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news = News::query()->firstOrFail();
        $this->assertSame('workshop-asuhan-persalinan-terbaru-2027', $news->slug);
        $this->assertSame($editor->id, $news->user_id);
        $this->assertStringStartsWith('news/', $news->image);
        $this->assertSupabaseFileUploaded($news->image);

        $firstImage = $news->image;

        $this->actingAs($editor)
            ->put('/admin/news/'.$news->id, $this->validNewsPayload([
                'title' => 'Workshop Asuhan Persalinan Terbaru 2027 (Revisi)',
                'category' => 'Prestasi',
                'status' => 'draft',
                'image' => $this->fakePng('baru.png'),
            ]))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news->refresh();
        $this->assertSame('draft', $news->status);
        $this->assertSame('Prestasi', $news->category);
        $this->assertSame('workshop-asuhan-persalinan-terbaru-2027-revisi', $news->slug);
        $this->assertSupabaseFileDeleted($firstImage);
        $this->assertSupabaseFileUploaded($news->image);

        $secondImage = $news->image;

        $this->actingAs($editor)
            ->delete('/admin/news/'.$news->id)
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        $this->assertSupabaseFileDeleted($secondImage);
    }

    public function test_admin_dapat_menghapus_foto_berita_tanpa_menghapus_artikel(): void
    {
        $this->fakeSupabaseStorage();
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/news', $this->validNewsPayload(['image' => $this->fakePng()]))
            ->assertRedirect(route('admin.news.index'));

        $news = News::query()->firstOrFail();
        $image = $news->image;
        $this->assertSupabaseFileUploaded($image);

        $this->actingAs($editor)
            ->get('/admin/news/'.$news->id.'/edit')
            ->assertOk()
            ->assertSee('Hapus foto saat ini')
            ->assertSee('name="remove_image"', false);

        $this->actingAs($editor)
            ->put('/admin/news/'.$news->id, $this->validNewsPayload(['remove_image' => '1']))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news->refresh();
        $this->assertNull($news->image);
        $this->assertSupabaseFileDeleted($image);
        $this->assertDatabaseHas('news', ['id' => $news->id]);
    }

    public function test_unggah_foto_baru_berita_menggantikan_foto_lama_meski_remove_image_dikirim(): void
    {
        $this->fakeSupabaseStorage();
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/news', $this->validNewsPayload(['image' => $this->fakePng('awal.png')]))
            ->assertRedirect(route('admin.news.index'));

        $news = News::query()->firstOrFail();
        $oldImage = $news->image;

        $this->actingAs($editor)
            ->put('/admin/news/'.$news->id, $this->validNewsPayload([
                'remove_image' => '1',
                'image' => $this->fakePng('pengganti.png'),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertNotNull($news->image);
        $this->assertNotSame($oldImage, $news->image);
        $this->assertSupabaseFileDeleted($oldImage);
        $this->assertSupabaseFileUploaded($news->image);
    }

    public function test_daftar_admin_bisa_difilter_status_dicari_di_isi_dan_menautkan_halaman_publik(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $editor = User::query()->where('role', User::ROLE_EDITOR)->firstOrFail();
        $publishedNews = News::query()->where('status', 'published')->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin/news?status=draft')
            ->assertOk()
            ->assertSee('Pendaftaran Beasiswa Yayasan Bunda Cendekia')
            ->assertDontSee('Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%')
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 1);

        $this->actingAs($editor)
            ->get('/admin/news?status=published')
            ->assertOk()
            ->assertSee(route('news.show', $publishedNews->slug), false)
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 6);

        $this->actingAs($editor)
            ->get('/admin/news?q=OSCE')
            ->assertOk()
            ->assertSee('Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%')
            ->assertDontSee('Kerja Sama Praktik Klinik dengan RSUD Sleman')
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 1);
    }

    public function test_validasi_server_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->from('/admin/news/create')
            ->post('/admin/news', [
                'title' => '',
                'category' => 'Tidak Valid',
                'published_at' => 'bukan-tanggal',
                'status' => 'arsip',
                'body' => 'pendek',
                'image' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
            ])
            ->assertRedirect('/admin/news/create')
            ->assertSessionHasErrors(['title', 'category', 'published_at', 'status', 'body', 'image']);

        $this->assertDatabaseCount('news', 0);

        $this->actingAs($editor)
            ->from('/admin/announcements/create')
            ->post('/admin/announcements', [
                'title' => '',
                'category' => 'Tidak Valid',
                'published_at' => 'bukan-tanggal',
                'status' => 'arsip',
                'body' => 'pendek',
                'image' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
            ])
            ->assertRedirect('/admin/announcements/create')
            ->assertSessionHasErrors(['title', 'category', 'published_at', 'status', 'body', 'image']);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_editor_dapat_mengelola_pengumuman(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/announcements', $this->validAnnouncementPayload())
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $announcement = Announcement::query()->firstOrFail();
        $this->assertSame('pengumuman-libur-akademik-semester-genap', $announcement->slug);
        $this->assertSame($editor->id, $announcement->user_id);

        $this->actingAs($editor)
            ->get('/admin/announcements/'.$announcement->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Pengumuman Akademik');

        $this->actingAs($editor)
            ->put('/admin/announcements/'.$announcement->id, $this->validAnnouncementPayload([
                'title' => 'Pengumuman Libur Akademik Semester Genap (Revisi)',
                'status' => 'draft',
            ]))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('draft', $announcement->status);
        $this->assertSame('pengumuman-libur-akademik-semester-genap-revisi', $announcement->slug);

        $this->actingAs($editor)
            ->delete('/admin/announcements/'.$announcement->id)
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_author_pengumuman_dan_berita_mengikuti_pengguna_yang_menambah_dan_mengedit(): void
    {
        $firstEditor = User::factory()->create(['name' => 'Editor Pertama', 'role' => User::ROLE_EDITOR]);
        $secondEditor = User::factory()->create(['name' => 'Editor Kedua', 'role' => User::ROLE_EDITOR]);

        $this->actingAs($firstEditor)
            ->post('/admin/announcements', $this->validAnnouncementPayload([
                'published_at' => now()->subDay()->toDateString(),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $announcement = Announcement::query()->firstOrFail();
        $this->assertSame($firstEditor->id, $announcement->user_id);

        $this->actingAs($firstEditor)
            ->get('/admin/news')
            ->assertOk()
            ->assertSee('Editor Pertama')
            ->assertDontSee('Sekretariat Kampus');

        $this->actingAs($secondEditor)
            ->put('/admin/announcements/'.$announcement->id, $this->validAnnouncementPayload([
                'title' => 'Pengumuman Libur Akademik Semester Genap (Edited)',
                'published_at' => now()->subDay()->toDateString(),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $announcement->refresh();
        $this->assertSame($secondEditor->id, $announcement->user_id);

        $this->actingAs($secondEditor)
            ->get('/admin/news?kategori=pengumuman')
            ->assertOk()
            ->assertSee('Editor Kedua')
            ->assertDontSee('Editor Pertama');

        $this->get('/pengumuman/'.$announcement->slug)
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee('Editor Kedua');

        $this->actingAs($firstEditor)
            ->post('/admin/news', $this->validNewsPayload())
            ->assertRedirect(route('admin.news.index'));

        $news = News::query()->firstOrFail();
        $this->assertSame($firstEditor->id, $news->user_id);

        $this->actingAs($secondEditor)
            ->put('/admin/news/'.$news->id, $this->validNewsPayload([
                'title' => 'Workshop Asuhan Persalinan Terbaru 2027 (Edited)',
            ]))
            ->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame($secondEditor->id, $news->user_id);
    }

    public function test_editor_dapat_menambah_mengganti_dan_menghapus_foto_pengumuman(): void
    {
        $this->fakeSupabaseStorage();
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/announcements', $this->validAnnouncementPayload([
                'image' => $this->fakePng('pengumuman.png'),
            ]))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $announcement = Announcement::query()->firstOrFail();
        $this->assertStringStartsWith('announcements/', $announcement->image);
        $this->assertSupabaseFileUploaded($announcement->image);
        $firstImage = $announcement->image;

        $this->actingAs($editor)
            ->get('/admin/announcements/'.$announcement->id.'/edit')
            ->assertOk()
            ->assertDontSee('Foto Pengumuman')
            ->assertDontSee('name="image"', false)
            ->assertDontSee('name="remove_image"', false);

        $this->actingAs($editor)
            ->put('/admin/announcements/'.$announcement->id, $this->validAnnouncementPayload([
                'image' => $this->fakePng('pengumuman-baru.png'),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $announcement->refresh();
        $this->assertNotSame($firstImage, $announcement->image);
        $this->assertSupabaseFileDeleted($firstImage);
        $this->assertSupabaseFileUploaded($announcement->image);
        $secondImage = $announcement->image;

        $this->actingAs($editor)
            ->put('/admin/announcements/'.$announcement->id, $this->validAnnouncementPayload([
                'remove_image' => '1',
            ]))
            ->assertRedirect(route('admin.news.index'));

        $announcement->refresh();
        $this->assertNull($announcement->image);
        $this->assertSupabaseFileDeleted($secondImage);
        $this->assertDatabaseHas('announcements', ['id' => $announcement->id]);

        $this->actingAs($editor)
            ->put('/admin/announcements/'.$announcement->id, $this->validAnnouncementPayload([
                'image' => $this->fakePng('pengumuman-hapus.png'),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $announcement->refresh();
        $thirdImage = $announcement->image;

        $this->actingAs($editor)
            ->delete('/admin/announcements/'.$announcement->id)
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        $this->assertSupabaseFileDeleted($thirdImage);
    }

    public function test_berita_dan_pengumuman_draf_tidak_tampil_di_beranda_publik(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        News::query()->create([
            'title' => 'Berita Draf Internal',
            'category' => 'Berita',
            'published_at' => now(),
            'status' => 'draft',
            'body' => 'Berita ini masih berstatus draf dan belum boleh tampil pada portal publik.',
            'user_id' => User::query()->where('role', User::ROLE_ADMIN)->value('id'),
        ]);

        Announcement::query()->create([
            'title' => 'Pengumuman Draf Internal',
            'category' => 'Penting',
            'published_at' => now(),
            'status' => 'draft',
            'body' => 'Pengumuman ini masih berstatus draf dan belum boleh tampil pada portal publik.',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Berita Draf Internal');
        $response->assertDontSee('Pengumuman Draf Internal');
        $response->assertDontSee('Pendaftaran Beasiswa Yayasan Bunda Cendekia');
    }
}
