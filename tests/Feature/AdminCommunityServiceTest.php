<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\FakesSupabaseStorage;
use Tests\TestCase;

class AdminCommunityServiceTest extends TestCase
{
    use FakesSupabaseStorage;
    use RefreshDatabase;

    private function fakePng(string $name = 'dokumentasi.png'): UploadedFile
    {
        // PNG 1x1 piksel yang valid, tidak memerlukan ekstensi GD.
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Penyuluhan Kesehatan Gigi Ibu Hamil',
            'code' => '',
            'activity_date' => '2027-01-15',
            'status' => 'upcoming',
            'category' => 'Kesehatan Ibu & Anak',
            'location' => 'Posyandu Melati, Desa Sukamaju',
            'partner' => 'Puskesmas Depok II',
            'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
            'contact_phone' => '0812-3456-7890',
            'description' => 'Kegiatan ini memberikan edukasi kesehatan gigi dan mulut bagi ibu hamil untuk mencegah komplikasi kehamilan.',
        ], $overrides);
    }

    public function test_editor_dapat_melihat_daftar_dan_form_tambah_pengabdian(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->get('/admin/community-services')
            ->assertOk()
            ->assertSee('Kelola Pengabdian Masyarakat')
            ->assertSee('Tambah Kegiatan');

        $this->actingAs($editor)
            ->get('/admin/community-services/create')
            ->assertOk()
            ->assertSee('Tambah Kegiatan Pengabdian Masyarakat')
            ->assertSee('Foto Dokumentasi Utama');
    }

    public function test_editor_dapat_menyimpan_kegiatan_dengan_kode_otomatis_dan_slug_unik(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/community-services', $this->validPayload())
            ->assertRedirect(route('admin.community-services.index'))
            ->assertSessionHas('success');

        $first = CommunityService::query()->firstOrFail();

        $this->assertSame('PKM-2027-01', $first->code);
        $this->assertSame('penyuluhan-kesehatan-gigi-ibu-hamil', $first->slug);
        $this->assertSame('upcoming', $first->status);
        $this->assertSame('0812-3456-7890', $first->contact_phone);
        $this->assertSame('6281234567890', $first->whatsapp_number);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $first->whatsapp_url);
        $this->assertDatabaseHas('community_services', [
            'title' => 'Penyuluhan Kesehatan Gigi Ibu Hamil',
            'code' => 'PKM-2027-01',
        ]);

        $this->actingAs($editor)
            ->post('/admin/community-services', $this->validPayload())
            ->assertRedirect(route('admin.community-services.index'));

        $second = CommunityService::query()->where('code', 'PKM-2027-02')->firstOrFail();

        $this->assertSame('penyuluhan-kesehatan-gigi-ibu-hamil-2', $second->slug);
    }

    public function test_validasi_server_menolak_isian_tidak_valid(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from('/admin/community-services/create')
            ->post('/admin/community-services', [
                'title' => '',
                'activity_date' => 'bukan-tanggal',
                'status' => 'berlangsung',
                'location' => '',
                'person_in_charge' => '',
                'contact_phone' => 'bukan-nomor',
                'description' => 'pendek',
                'image' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
            ])
            ->assertRedirect('/admin/community-services/create')
            ->assertSessionHasErrors([
                'title',
                'activity_date',
                'status',
                'location',
                'person_in_charge',
                'contact_phone',
                'description',
                'image',
            ]);

        $this->assertDatabaseCount('community_services', 0);
    }

    public function test_upload_gambar_dan_penggantian_serta_penghapusan_berkas_lama(): void
    {
        $this->fakeSupabaseStorage();
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->post('/admin/community-services', $this->validPayload([
                'image' => $this->fakePng('foto-awal.png'),
            ]))
            ->assertRedirect(route('admin.community-services.index'));

        $service = CommunityService::query()->firstOrFail();
        $firstImage = $service->image;

        $this->assertNotNull($firstImage);
        $this->assertStringStartsWith('community-services/', $firstImage);
        $this->assertSupabaseFileUploaded($firstImage);

        $this->actingAs($editor)
            ->get('/admin/community-services/'.$service->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Kegiatan Pengabdian Masyarakat')
            ->assertSee('Simpan Perubahan');

        $this->actingAs($editor)
            ->put('/admin/community-services/'.$service->id, $this->validPayload([
                'title' => 'Penyuluhan Kesehatan Gigi Ibu Hamil (Revisi)',
                'status' => 'done',
                'image' => $this->fakePng('foto-baru.png'),
            ]))
            ->assertRedirect(route('admin.community-services.index'))
            ->assertSessionHas('success');

        $service->refresh();
        $secondImage = $service->image;

        $this->assertNotSame($firstImage, $secondImage);
        $this->assertSame('done', $service->status);
        $this->assertSame('penyuluhan-kesehatan-gigi-ibu-hamil-revisi', $service->slug);
        $this->assertSupabaseFileDeleted($firstImage);
        $this->assertSupabaseFileUploaded($secondImage);

        $this->actingAs($editor)
            ->delete('/admin/community-services/'.$service->id)
            ->assertRedirect(route('admin.community-services.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('community_services', ['id' => $service->id]);
        $this->assertSupabaseFileDeleted($secondImage);
    }

    public function test_role_selain_admin_dan_editor_mendapat_403(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)->get('/admin/community-services')->assertForbidden();
        $this->actingAs($student)->get('/admin/community-services/create')->assertForbidden();
        $this->actingAs($student)->post('/admin/community-services', $this->validPayload())->assertForbidden();
    }

    public function test_daftar_admin_dipaginasi_sepuluh_baris(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        for ($i = 1; $i <= 12; $i++) {
            CommunityService::query()->create([
                'title' => 'Kegiatan Pengabdian Nomor '.$i,
                'activity_date' => '2027-01-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'location' => 'Desa Binaan '.$i,
                'person_in_charge' => 'Bdn. Penguji '.$i,
                'status' => $i % 2 === 0 ? 'done' : 'upcoming',
                'description' => 'Deskripsi kegiatan pengabdian masyarakat nomor '.$i.' yang lengkap untuk pengujian.',
            ]);
        }

        $this->actingAs($admin)
            ->get('/admin/community-services')
            ->assertOk()
            ->assertViewHas('services', fn ($services): bool => $services->count() === 10
                && $services->total() === 12
                && $services->lastPage() === 2);

        $this->actingAs($admin)
            ->get('/admin/community-services?page=2')
            ->assertOk()
            ->assertViewHas('services', fn ($services): bool => $services->count() === 2
                && $services->currentPage() === 2);
    }
}
