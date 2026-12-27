<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CampusProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hero_badge' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['nullable', 'string', 'max:220'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_primary_label' => ['nullable', 'string', 'max:120'],
            'hero_secondary_label' => ['nullable', 'string', 'max:120'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'greeting_label' => ['required', 'string', 'max:120'],
            'greeting_title' => ['required', 'string', 'max:180'],
            'greeting' => ['required', 'string', 'max:3000'],
            'greeting_extra' => ['nullable', 'string', 'max:2000'],
            'director_name' => ['required', 'string', 'max:180'],
            'director_role' => ['required', 'string', 'max:180'],
            'director_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_director_photo' => ['nullable', 'boolean'],
            'vision' => ['required', 'string', 'max:1000'],
            'vision_summary' => ['nullable', 'string', 'max:1000'],
            'mission' => ['required', 'string', 'max:5000'],
            'mission_title' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'office_hours' => ['required', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'greeting_label.required' => 'Label sambutan wajib diisi.',
            'hero_image.mimes' => 'Format foto hero harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran foto hero maksimal 2 MB.',
            'hero_image.uploaded' => 'Foto hero gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
            'greeting_title.required' => 'Judul sambutan wajib diisi.',
            'greeting.required' => 'Teks sambutan direktur wajib diisi.',
            'greeting.max' => 'Teks sambutan direktur terlalu panjang.',
            'greeting_extra.max' => 'Teks di bawah sambutan terlalu panjang.',
            'director_name.required' => 'Nama direktur wajib diisi.',
            'director_role.required' => 'Jabatan direktur wajib diisi.',
            'director_photo.mimes' => 'Format foto direktur harus JPG, PNG, atau WebP.',
            'director_photo.max' => 'Ukuran foto direktur maksimal 2 MB.',
            'director_photo.uploaded' => 'Foto direktur gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
            'vision.required' => 'Visi institusi wajib diisi.',
            'vision_summary.max' => 'Penjelasan visi terlalu panjang.',
            'mission.required' => 'Misi institusi wajib diisi.',
            'mission_title.required' => 'Judul misi wajib diisi.',
            'address.required' => 'Alamat kampus wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email resmi belum benar.',
            'office_hours.required' => 'Jam layanan wajib diisi.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hero_badge' => 'label hero',
            'hero_title' => 'judul hero',
            'hero_description' => 'deskripsi hero',
            'hero_primary_label' => 'label tombol utama hero',
            'hero_secondary_label' => 'label tombol kedua hero',
            'hero_image' => 'foto hero',
            'greeting_label' => 'label sambutan',
            'greeting_title' => 'judul sambutan',
            'greeting' => 'sambutan direktur',
            'greeting_extra' => 'teks di bawah sambutan',
            'director_name' => 'nama direktur',
            'director_role' => 'jabatan direktur',
            'director_photo' => 'foto direktur',
            'vision' => 'visi institusi',
            'vision_summary' => 'penjelasan visi',
            'mission' => 'misi institusi',
            'mission_title' => 'judul misi',
            'address' => 'alamat kampus',
            'phone' => 'nomor telepon',
            'email' => 'email resmi',
            'office_hours' => 'jam layanan',
        ];
    }
}
