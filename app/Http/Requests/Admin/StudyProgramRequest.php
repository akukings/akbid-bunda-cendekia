<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:180'],
            'level' => ['required', 'string', 'max:60'],
            'accreditation' => ['nullable', 'string', 'max:180'],
            'head_name' => ['nullable', 'string', 'max:180'],
            'study_load' => ['nullable', 'string', 'max:100'],
            'student_count' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'program_label' => ['nullable', 'string', 'max:80'],
            'head_label' => ['nullable', 'string', 'max:80'],
            'courses_title' => ['nullable', 'string', 'max:80'],
            'stat_1_value' => ['nullable', 'string', 'max:40'],
            'stat_1_label' => ['nullable', 'string', 'max:80'],
            'stat_2_value' => ['nullable', 'string', 'max:40'],
            'stat_2_label' => ['nullable', 'string', 'max:80'],
            'stat_3_value' => ['nullable', 'string', 'max:40'],
            'stat_3_label' => ['nullable', 'string', 'max:80'],
            'stat_4_value' => ['nullable', 'string', 'max:40'],
            'stat_4_label' => ['nullable', 'string', 'max:80'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal 180 karakter.',
            'level.required' => 'Jenjang pendidikan wajib diisi.',
            'level.max' => 'Jenjang pendidikan maksimal 60 karakter.',
            'accreditation.max' => 'Status akreditasi maksimal 180 karakter.',
            'head_name.max' => 'Nama ketua program studi maksimal 180 karakter.',
            'study_load.max' => 'Keterangan beban studi maksimal 100 karakter.',
            'student_count.integer' => 'Jumlah mahasiswa harus berupa angka.',
            'student_count.min' => 'Jumlah mahasiswa tidak boleh kurang dari 0.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'description.min' => 'Deskripsi program studi minimal 20 karakter.',
            'description.max' => 'Deskripsi program studi terlalu panjang.',
            'program_label.max' => 'Label program unggulan maksimal 80 karakter.',
            'head_label.max' => 'Label ketua program studi maksimal 80 karakter.',
            'courses_title.max' => 'Judul daftar mata kuliah maksimal 80 karakter.',
            'stat_1_value.max' => 'Nilai kartu statistik 1 maksimal 40 karakter.',
            'stat_1_label.max' => 'Label kartu statistik 1 maksimal 80 karakter.',
            'stat_2_value.max' => 'Nilai kartu statistik 2 maksimal 40 karakter.',
            'stat_2_label.max' => 'Label kartu statistik 2 maksimal 80 karakter.',
            'stat_3_value.max' => 'Nilai kartu statistik 3 maksimal 40 karakter.',
            'stat_3_label.max' => 'Label kartu statistik 3 maksimal 80 karakter.',
            'stat_4_value.max' => 'Nilai kartu statistik 4 maksimal 40 karakter.',
            'stat_4_label.max' => 'Label kartu statistik 4 maksimal 80 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'level' => 'jenjang pendidikan',
            'accreditation' => 'status akreditasi',
            'head_name' => 'ketua program studi',
            'study_load' => 'beban studi',
            'student_count' => 'jumlah mahasiswa',
            'description' => 'deskripsi program studi',
            'program_label' => 'label program unggulan',
            'head_label' => 'label ketua program studi',
            'courses_title' => 'judul daftar mata kuliah',
            'stat_1_value' => 'nilai statistik 1',
            'stat_1_label' => 'label statistik 1',
            'stat_2_value' => 'nilai statistik 2',
            'stat_2_label' => 'label statistik 2',
            'stat_3_value' => 'nilai statistik 3',
            'stat_3_label' => 'label statistik 3',
            'stat_4_value' => 'nilai statistik 4',
            'stat_4_label' => 'label statistik 4',
        ];
    }
}
