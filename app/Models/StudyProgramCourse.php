<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyProgramCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_program_id',
        'code',
        'name',
        'semester',
        'credits',
        'credit_breakdown',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'credits' => 'integer',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function getCreditLabelAttribute(): string
    {
        $label = $this->credits.' SKS';

        return filled($this->credit_breakdown)
            ? $label.' ('.$this->credit_breakdown.')'
            : $label;
    }
}
