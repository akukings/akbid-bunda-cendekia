<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;
    use HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'level',
        'accreditation',
        'head_name',
        'study_load',
        'student_count',
        'description',
        'program_label',
        'head_label',
        'courses_title',
        'stat_1_value',
        'stat_1_label',
        'stat_2_value',
        'stat_2_label',
        'stat_3_value',
        'stat_3_label',
        'stat_4_value',
        'stat_4_label',
    ];

    protected $attributes = [
        'program_label' => 'Program Unggulan',
        'head_label' => 'Ketua Program Studi',
        'courses_title' => 'Mata Kuliah Inti',
        'stat_1_value' => '6 Sem',
        'stat_1_label' => 'Masa Studi Efektif',
        'stat_2_value' => '60%',
        'stat_2_label' => 'Porsi Praktik Klinik',
        'stat_3_value' => '98,4%',
        'stat_3_label' => 'Kelulusan UKOM',
        'stat_4_value' => '24+',
        'stat_4_label' => 'Mitra RS & Puskesmas',
    ];

    protected function casts(): array
    {
        return [
            'student_count' => 'integer',
        ];
    }

    public function courses(): HasMany
    {
        return $this->hasMany(StudyProgramCourse::class);
    }
}
