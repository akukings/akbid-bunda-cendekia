<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramCourseRequest;
use App\Models\StudyProgram;
use App\Models\StudyProgramCourse;
use Illuminate\Http\RedirectResponse;

class StudyProgramCourseController extends Controller
{
    public function store(StudyProgramCourseRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->safe()->except(['form']);

        $studyProgram->courses()->create($data);

        return redirect()
            ->route('admin.study-programs.edit', $studyProgram)
            ->with('success', 'Mata kuliah "'.$data['name'].'" berhasil ditambahkan.');
    }

    public function update(StudyProgramCourseRequest $request, StudyProgram $studyProgram, StudyProgramCourse $course): RedirectResponse
    {
        abort_unless((int) $course->study_program_id === (int) $studyProgram->id, 404);

        $data = $request->safe()->except(['form']);

        $course->update($data);

        return redirect()
            ->route('admin.study-programs.edit', $studyProgram)
            ->with('success', 'Mata kuliah "'.$course->name.'" berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram, StudyProgramCourse $course): RedirectResponse
    {
        abort_unless((int) $course->study_program_id === (int) $studyProgram->id, 404);

        $name = $course->name;
        $course->delete();

        return redirect()
            ->route('admin.study-programs.edit', $studyProgram)
            ->with('success', 'Mata kuliah "'.$name.'" berhasil dihapus.');
    }
}
