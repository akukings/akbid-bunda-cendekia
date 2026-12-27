<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', Rule::in(News::categoryOptions())],
            'published_at' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(array_keys(News::statusOptions()))],
            'body' => ['required', 'string', 'min:20', 'max:20000'],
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
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 180 karakter.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori tidak valid.',
            'published_at.required' => 'Tanggal terbit wajib diisi.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
            'body.required' => 'Isi artikel wajib diisi.',
            'body.min' => 'Isi artikel minimal 20 karakter.',
            'body.max' => 'Isi artikel terlalu panjang.',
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
            'title' => 'judul artikel',
            'category' => 'kategori',
            'published_at' => 'tanggal terbit',
            'status' => 'status publikasi',
            'body' => 'isi artikel',
            'image' => 'foto artikel',
            'remove_image' => 'hapus foto artikel',
        ];
    }
}
