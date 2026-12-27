<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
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
        $facility = $this->route('facility');
        $facilityId = is_object($facility) ? $facility->getKey() : $facility;

        return [
            'name' => ['required', 'string', 'max:180'],
            'code' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('facilities', 'code')->ignore($facilityId),
            ],
            'status' => ['required', 'string', Rule::in(array_keys(Facility::statusOptions()))],
            'capacity' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 180 karakter.',
            'code.unique' => 'Kode fasilitas sudah digunakan.',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Status ketersediaan tidak valid.',
            'capacity.integer' => 'Kapasitas harus berupa angka.',
            'capacity.min' => 'Kapasitas tidak boleh kurang dari 0.',
            'capacity.max' => 'Kapasitas terlalu besar.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'description.min' => 'Deskripsi fasilitas minimal 20 karakter.',
            'description.max' => 'Deskripsi fasilitas terlalu panjang.',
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
            'name' => 'nama fasilitas',
            'code' => 'kode fasilitas',
            'status' => 'status ketersediaan',
            'capacity' => 'kapasitas',
            'description' => 'deskripsi fasilitas',
            'image' => 'foto fasilitas',
        ];
    }
}
