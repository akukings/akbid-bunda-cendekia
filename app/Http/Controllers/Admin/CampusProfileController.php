<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampusProfileRequest;
use App\Models\CampusProfile;
use App\Support\SupabaseStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CampusProfileController extends Controller
{
    public function __construct(private readonly SupabaseStorage $storage) {}

    public function edit(): View
    {
        return view('pages.admin.campus-profile.edit', [
            'profile' => $this->profile(),
        ]);
    }

    public function update(CampusProfileRequest $request): RedirectResponse
    {
        $profile = $this->profile();
        $data = $request->validated();
        $removePhoto = $request->boolean('remove_director_photo');
        $removeHeroImage = $request->boolean('remove_hero_image');

        unset($data['director_photo'], $data['remove_director_photo'], $data['hero_image'], $data['remove_hero_image']);

        $oldPhoto = $profile->director_photo;
        $photoChanged = false;

        if ($request->hasFile('director_photo')) {
            $data['director_photo'] = $this->storage->upload($request->file('director_photo'), 'campus-profile');
            $photoChanged = true;
        } elseif ($removePhoto) {
            $data['director_photo'] = null;
            $photoChanged = true;
        }

        $oldHeroImage = $profile->hero_image;
        $heroImageChanged = false;

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $this->storage->upload($request->file('hero_image'), 'campus-profile');
            $heroImageChanged = true;
        } elseif ($removeHeroImage) {
            $data['hero_image'] = null;
            $heroImageChanged = true;
        }

        $profile->update($data);

        if ($photoChanged && filled($oldPhoto) && ! str_starts_with($oldPhoto, 'images/')) {
            $this->storage->delete($oldPhoto);
        }

        if ($heroImageChanged && filled($oldHeroImage) && ! str_starts_with($oldHeroImage, 'images/')) {
            $this->storage->delete($oldHeroImage);
        }

        return redirect()
            ->route('admin.campus-profile.edit')
            ->with('success', 'Profil kampus berhasil diperbarui.');
    }

    private function profile(): CampusProfile
    {
        return CampusProfile::query()->firstOrCreate(
            ['id' => 1],
            [
                'hero_badge' => 'Terakreditasi Baik Sekali • PMB 2026/2027',
                'hero_title' => 'Mencetak Bidan Profesional, Hangat, dan Berintegritas',
                'hero_description' => 'Akademi Kebidanan Bunda Cendekia menghadirkan pendidikan vokasi D-III Kebidanan berbasis praktik klinis modern dan pengabdian nyata bagi kesehatan ibu dan anak di Indonesia.',
                'hero_primary_label' => 'Jelajahi Program D-III',
                'hero_secondary_label' => 'Lihat Pengabdian Masyarakat',
                'greeting_label' => 'Sambutan Direktur Akademi',
                'greeting_title' => 'Mendidik dengan Ilmu, Melayani dengan Ketulusan Hati',
                'greeting' => 'Selamat datang di portal resmi Akademi Kebidanan Bunda Cendekia.',
                'greeting_extra' => 'Melalui kurikulum terpadu dan program pengabdian masyarakat berkelanjutan di desa binaan, mahasiswa dibekali pengalaman lapangan yang matang sejak semester awal.',
                'director_name' => 'Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb.',
                'director_role' => 'Direktur Akademi Kebidanan Bunda Cendekia',
                'vision' => 'Menjadi Akademi Kebidanan Unggul dalam Asuhan Kebidanan Komunitas pada Tahun 2030.',
                'vision_summary' => 'Menghasilkan lulusan bidan vokasi yang terampil secara klinis, berempati tinggi, dan aktif berkontribusi dalam penurunan angka kematian ibu dan bayi.',
                'mission' => "Menyelenggarakan pendidikan vokasi D-III Kebidanan yang adaptif.\nMelaksanakan penelitian terapan di bidang kesehatan ibu dan anak.",
                'mission_title' => 'Empat Pilar Penyelenggaraan Pendidikan',
                'address' => 'Jl. Pendidikan Kesehatan No. 45, Sleman, Daerah Istimewa Yogyakarta 55281',
                'phone' => '(0274) 558-2190',
                'email' => 'info@bundacendekia.ac.id',
                'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            ],
        );
    }
}
