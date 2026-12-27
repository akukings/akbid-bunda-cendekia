<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramCourseRequest extends FormRequest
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
        $program = $this->route('studyProgram');
        $programId = is_object($program) ? $program->getKey() : $program;
        $course = $this->route('course');
        $courseId = is_object($course) ? $course->getKey() : $course;

        return [
            'form' => ['nullable', 'string', 'max:60'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('study_program_courses', 'code')
                    ->where(fn ($query) => $query->where('study_program_id', $programId))
                    ->ignore($courseId),
            ],
            'name' => ['required', 'string', 'max:180'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'credits' => ['required', 'integer', 'min:1', 'max:8'],
            'credit_breakdown' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode mata kuliah wajib diisi.',
            'code.max' => 'Kode mata kuliah maksimal 30 karakter.',
            'code.unique' => 'Kode mata kuliah sudah digunakan pada program studi ini.',
            'name.required' => 'Nama mata kuliah wajib diisi.',
            'name.max' => 'Nama mata kuliah maksimal 180 karakter.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 8.',
            'credits.required' => 'Bobot SKS wajib diisi.',
            'credits.integer' => 'Bobot SKS harus berupa angka.',
            'credits.min' => 'Bobot SKS minimal 1.',
            'credits.max' => 'Bobot SKS maksimal 8.',
            'credit_breakdown.max' => 'Rincian teori/praktik maksimal 50 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'kode mata kuliah',
            'name' => 'nama mata kuliah',
            'semester' => 'semester',
            'credits' => 'bobot SKS',
            'credit_breakdown' => 'rincian teori/praktik',
        ];
    }
}
