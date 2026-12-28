<?php

namespace App\Http\Requests\Admin;

use App\Models\CommunityService;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommunityServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole([User::ROLE_ADMIN, User::ROLE_EDITOR]) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $service = $this->route('communityService');
        $serviceId = is_object($service) ? $service->getKey() : $service;

        return [
            'title' => ['required', 'string', 'max:180'],
            'code' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('community_services', 'code')->ignore($serviceId),
            ],
            'activity_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(array_keys(CommunityService::statusOptions()))],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'partner' => ['nullable', 'string', 'max:255'],
            'person_in_charge' => ['required', 'string', 'max:255'],
            'contact_phone' => [
                'nullable',
                'string',
                'max:30',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $digits = preg_replace('/\D+/', '', (string) $value) ?? '';
                    $length = strlen($digits);

                    if ($length < 8 || $length > 15) {
                        $fail('Nomor kontak harus berisi 8 sampai 15 digit angka.');
                    }
                },
            ],
            'description' => ['required', 'string', 'min:20', 'max:20000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'title.max' => 'Judul kegiatan maksimal 180 karakter.',
            'code.unique' => 'Kode kegiatan sudah digunakan.',
            'activity_date.required' => 'Tanggal pelaksanaan wajib diisi.',
            'activity_date.date' => 'Tanggal pelaksanaan tidak valid.',
            'status.required' => 'Status pelaksanaan wajib dipilih.',
            'status.in' => 'Status pelaksanaan tidak valid.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'latitude.numeric' => 'Titik peta tidak valid.',
            'latitude.between' => 'Titik peta tidak valid.',
            'longitude.numeric' => 'Titik peta tidak valid.',
            'longitude.between' => 'Titik peta tidak valid.',
            'person_in_charge.required' => 'Ketua tim pelaksana wajib diisi.',
            'contact_phone.max' => 'Nomor kontak maksimal 30 karakter.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'description.min' => 'Deskripsi kegiatan minimal 20 karakter.',
            'description.max' => 'Deskripsi kegiatan terlalu panjang.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul kegiatan',
            'code' => 'kode kegiatan',
            'activity_date' => 'tanggal pelaksanaan',
            'status' => 'status pelaksanaan',
            'category' => 'kategori',
            'location' => 'lokasi',
            'partner' => 'mitra sasaran',
            'person_in_charge' => 'ketua tim pelaksana',
            'contact_phone' => 'nomor kontak',
            'description' => 'deskripsi kegiatan',
            'image' => 'foto dokumentasi',
            'remove_image' => 'hapus foto dokumentasi',
        ];
    }
}
