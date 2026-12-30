<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\FakesSupabaseStorage;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
{
    use FakesSupabaseStorage;
    use RefreshDatabase;

    private function fakePng(string $name = 'fasilitas.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laboratorium Keterampilan Kebidanan (OSCE)',
            'code' => 'LAB-02',
            'status' => 'ready',
            'capacity' => 24,
            'description' => 'Dilengkapi manekin persalinan elektrik, inkubator bayi, dan enam bilik praktik terstandar.',
        ], $overrides);
    }

    public function test_admin_dapat_melihat_grid_fasilitas_dan_form_tambah(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/facilities')
            ->assertOk()
            ->assertSee('Kelola Fasilitas &amp; Laboratorium', false)
            ->assertSee('LAB-01')
            ->assertSee('PERPUS-01')
            ->assertSee('KLINIK-02')
            ->assertSee('Siap Pakai')
            ->assertSee('Kalibrasi Alat')
            ->assertSee('Kapasitas: 24 Mahasiswa')
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertViewHas('facilities', fn ($facilities): bool => $facilities->total() === 3);

        $this->actingAs($admin)
            ->get('/admin/facilities/create')
            ->assertOk()
            ->assertSee('Tambah Fasilitas Kampus');
    }

    public function test_admin_dapat_membuat_mengubah_menghapus_fasilitas_dengan_upload_gambar(): void
    {
        $this->fakeSupabaseStorage();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post('/admin/facilities', $this->validPayload(['image' => $this->fakePng()]))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::query()->firstOrFail();
        $this->assertSame('LAB-02', $facility->code);
        $this->assertSame(24, $facility->capacity);
        $this->assertStringStartsWith('facilities/', $facility->image);
        $this->assertSupabaseFileUploaded($facility->image);

        $firstImage = $facility->image;

        $this->actingAs($admin)
            ->get('/admin/facilities/'.$facility->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Fasilitas Kampus');

        $this->actingAs($admin)
            ->put('/admin/facilities/'.$facility->id, $this->validPayload([
                'name' => 'Laboratorium OSCE Terpadu',
                'code' => 'LAB-03',
                'status' => 'calibration',
                'capacity' => 30,
                'image' => $this->fakePng('baru.png'),
            ]))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility->refresh();
        $this->assertSame('Laboratorium OSCE Terpadu', $facility->name);
        $this->assertSame('calibration', $facility->status);
        $this->assertSame(30, $facility->capacity);
        $this->assertSupabaseFileDeleted($firstImage);
        $this->assertSupabaseFileUploaded($facility->image);

        $secondImage = $facility->image;

        $this->actingAs($admin)
            ->delete('/admin/facilities/'.$facility->id)
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        $this->assertSupabaseFileDeleted($secondImage);
    }

    public function test_validasi_server_fasilitas_termasuk_kode_unik(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/facilities/create')
            ->post('/admin/facilities', [
                'name' => '',
                'code' => 'LAB-01',
                'status' => 'rusak',
                'capacity' => 'banyak',
                'description' => 'pendek',
                'image' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
            ])
            ->assertRedirect('/admin/facilities/create')
            ->assertSessionHasErrors(['name', 'code', 'status', 'capacity', 'description', 'image']);

        $this->assertDatabaseCount('facilities', 3);
    }

    public function test_daftar_fasilitas_dipaginasi_sepuluh_kartu(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        for ($i = 1; $i <= 12; $i++) {
            Facility::query()->create([
                'name' => 'Fasilitas Uji '.$i,
                'code' => 'UJI-'.$i,
                'status' => 'ready',
                'capacity' => 10 + $i,
                'description' => 'Deskripsi fasilitas uji nomor '.$i.' yang lengkap untuk pengujian.',
            ]);
        }

        $this->actingAs($admin)
            ->get('/admin/facilities')
            ->assertOk()
            ->assertViewHas('facilities', fn ($facilities): bool => $facilities->count() === 10
                && $facilities->total() === 12
                && $facilities->lastPage() === 2);
    }
}
