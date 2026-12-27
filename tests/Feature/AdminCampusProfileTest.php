<?php

namespace Tests\Feature;

use App\Models\CampusProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminCampusProfileTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'direktur.png'): UploadedFile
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
            'greeting_label' => 'Sambutan Direktur Akademi Kebidanan',
            'greeting_title' => 'Menjaga Tradisi, Merawat Masa Depan Ibu dan Anak',
            'greeting' => 'Sambutan baru direktur untuk seluruh mahasiswa dan mitra kampus.',
            'greeting_extra' => 'Penjelasan tambahan di bawah sambutan yang tampil pada beranda.',
            'director_name' => 'Dr. Hj. Siti Rahmawati, S.SiT., M.Keb.',
            'director_role' => 'Direktur Utama Akademi Kebidanan Bunda Cendekia',
            'vision' => 'Menjadi Akademi Kebidanan Unggul tingkat nasional pada Tahun 2035.',
            'vision_summary' => 'Mencetak bidan vokasi yang kompeten dan berempati pada masyarakat.',
            'mission' => "Menyelenggarakan pendidikan kebidanan bermutu.\nMengembangkan riset kesehatan ibu dan anak.",
            'mission_title' => 'Lima Program Prioritas Akademi',
            'address' => 'Jl. Kebidanan Baru No. 1, Sleman, DIY',
            'phone' => '(0274) 555-1234',
            'email' => 'sekretariat@bundacendekia.ac.id',
            'office_hours' => 'Senin–Sabtu, 08.00–15.00 WIB',
        ], $overrides);
    }

    public function test_admin_dapat_melihat_dan_memperbarui_profil_kampus(): void
    {
        $this->seed();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/campus-profile/edit')
            ->assertOk()
            ->assertSee('Kelola Profil Kampus')
            ->assertSee('Sambutan Direktur')
            ->assertSee('Foto Direktur')
            ->assertSee('Label Sambutan')
            ->assertSee('Judul Sambutan')
            ->assertSee('Teks di Bawah Sambutan')
            ->assertSee('Penjelasan Visi')
            ->assertSee('Judul Misi')
            ->assertSee('Jam Layanan')
            ->assertSee('Visi &amp; Misi Institusi', false)
            ->assertSee('Informasi Kontak Kampus')
            ->assertSee('Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb.')
            ->assertSee('Mendidik dengan Ilmu, Melayani dengan Ketulusan Hati')
            ->assertSee('Melalui kurikulum terpadu dan program pengabdian masyarakat berkelanjutan di desa binaan, mahasiswa dibekali pengalaman lapangan yang matang sejak semester awal.')
            ->assertSee('Senin–Jumat, 08.00–16.00 WIB');

        $this->actingAs($admin)
            ->put('/admin/campus-profile', $this->validPayload())
            ->assertRedirect(route('admin.campus-profile.edit'))
            ->assertSessionHas('success');

        $profile = CampusProfile::query()->firstOrFail();
        $this->assertSame('Sambutan Direktur Akademi Kebidanan', $profile->greeting_label);
        $this->assertSame('Menjaga Tradisi, Merawat Masa Depan Ibu dan Anak', $profile->greeting_title);
        $this->assertSame('Penjelasan tambahan di bawah sambutan yang tampil pada beranda.', $profile->greeting_extra);
        $this->assertSame('Dr. Hj. Siti Rahmawati, S.SiT., M.Keb.', $profile->director_name);
        $this->assertSame('Direktur Utama Akademi Kebidanan Bunda Cendekia', $profile->director_role);
        $this->assertSame('Menjadi Akademi Kebidanan Unggul tingkat nasional pada Tahun 2035.', $profile->vision);
        $this->assertSame('Mencetak bidan vokasi yang kompeten dan berempati pada masyarakat.', $profile->vision_summary);
        $this->assertSame('Lima Program Prioritas Akademi', $profile->mission_title);
        $this->assertSame('Senin–Sabtu, 08.00–15.00 WIB', $profile->office_hours);
        $this->assertCount(2, $profile->mission_items);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sambutan Direktur Akademi Kebidanan')
            ->assertSee('Menjaga Tradisi, Merawat Masa Depan Ibu dan Anak')
            ->assertSee('Sambutan baru direktur untuk seluruh mahasiswa dan mitra kampus.')
            ->assertSee('Penjelasan tambahan di bawah sambutan yang tampil pada beranda.')
            ->assertSee('Direktur Utama Akademi Kebidanan Bunda Cendekia')
            ->assertSee('Menjadi Akademi Kebidanan Unggul tingkat nasional pada Tahun 2035.')
            ->assertSee('Mencetak bidan vokasi yang kompeten dan berempati pada masyarakat.')
            ->assertSee('Lima Program Prioritas Akademi')
            ->assertSee('Mengembangkan riset kesehatan ibu dan anak.')
            ->assertSee('Senin–Sabtu, 08.00–15.00 WIB');
    }

    public function test_admin_dapat_mengunggah_mengganti_dan_menghapus_foto_direktur(): void
    {
        Storage::fake('public');
        $this->seed();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/campus-profile', $this->validPayload([
                'director_photo' => $this->fakePng('direktur-baru.png'),
            ]))
            ->assertRedirect(route('admin.campus-profile.edit'))
            ->assertSessionHas('success');

        $profile = CampusProfile::query()->firstOrFail();
        $firstPhoto = $profile->director_photo;

        $this->assertStringStartsWith('campus-profile/', $firstPhoto);
        Storage::disk('public')->assertExists($firstPhoto);
        $this->assertTrue($profile->hasUploadedDirectorPhoto());

        URL::forceRootUrl('http://localhost/akbid-bunda-cendekia/public');
        $this->assertSame(
            'http://localhost/akbid-bunda-cendekia/public/storage/'.$firstPhoto,
            $profile->director_photo_url,
        );
        URL::forceRootUrl(null);

        $expectedPhotoUrl = asset('storage/'.$firstPhoto);

        $this->get('/')
            ->assertOk()
            ->assertSee($expectedPhotoUrl, false);

        $this->actingAs($admin)
            ->get('/admin/campus-profile/edit')
            ->assertOk()
            ->assertSee(str_replace('/', '\/', $expectedPhotoUrl), false)
            ->assertSee('Hapus foto kustom dan gunakan foto bawaan kampus');

        $this->actingAs($admin)
            ->put('/admin/campus-profile', $this->validPayload([
                'director_photo' => $this->fakePng('direktur-kedua.png'),
            ]))
            ->assertRedirect(route('admin.campus-profile.edit'));

        $profile->refresh();
        $secondPhoto = $profile->director_photo;

        $this->assertNotSame($firstPhoto, $secondPhoto);
        Storage::disk('public')->assertMissing($firstPhoto);
        Storage::disk('public')->assertExists($secondPhoto);

        $this->actingAs($admin)
            ->put('/admin/campus-profile', $this->validPayload([
                'remove_director_photo' => '1',
            ]))
            ->assertRedirect(route('admin.campus-profile.edit'));

        $profile->refresh();
        $this->assertNull($profile->director_photo);
        $this->assertFalse($profile->hasUploadedDirectorPhoto());
        Storage::disk('public')->assertMissing($secondPhoto);
        $this->assertStringEndsWith('images/direktur_potret.jpg', $profile->director_photo_url);
    }

    public function test_validasi_server_profil_kampus(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from('/admin/campus-profile/edit')
            ->put('/admin/campus-profile', [
                'greeting_label' => '',
                'greeting_title' => '',
                'greeting' => '',
                'director_name' => '',
                'director_role' => '',
                'director_photo' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
                'vision' => '',
                'mission' => '',
                'mission_title' => '',
                'address' => '',
                'phone' => '',
                'email' => 'bukan-email',
                'office_hours' => '',
            ])
            ->assertRedirect('/admin/campus-profile/edit')
            ->assertSessionHasErrors([
                'greeting_label',
                'greeting_title',
                'greeting',
                'director_name',
                'director_role',
                'director_photo',
                'vision',
                'mission',
                'mission_title',
                'address',
                'phone',
                'email',
                'office_hours',
            ]);
    }
}
