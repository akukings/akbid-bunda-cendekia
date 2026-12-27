<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampusProfileRequest;
use App\Models\CampusProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CampusProfileController extends Controller
{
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

        unset($data['director_photo'], $data['remove_director_photo']);

        $oldPhoto = $profile->director_photo;
        $photoChanged = false;

        if ($request->hasFile('director_photo')) {
            $data['director_photo'] = $request->file('director_photo')->store('campus-profile', 'public');
            $photoChanged = true;
        } elseif ($removePhoto) {
            $data['director_photo'] = null;
            $photoChanged = true;
        }

        $profile->update($data);

        if ($photoChanged && filled($oldPhoto) && ! str_starts_with($oldPhoto, 'images/')) {
            Storage::disk('public')->delete($oldPhoto);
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
