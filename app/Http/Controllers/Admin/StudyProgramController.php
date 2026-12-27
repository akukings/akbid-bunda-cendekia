<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudyProgramController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $program = StudyProgram::query()
            ->with(['courses' => fn ($query) => $query->orderBy('semester')->orderBy('code')])
            ->orderBy('id')
            ->first();

        if (! $program) {
            return redirect()
                ->route('admin.study-programs.create')
                ->with('success', 'Belum ada program studi. Silakan tambahkan program studi pertama.');
        }

        return view('pages.admin.study-programs.edit', [
            'program' => $program,
            'courses' => $program->courses,
            'programs' => StudyProgram::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.study-programs.create', [
            'program' => new StudyProgram,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $program = StudyProgram::query()->create($request->validated());

        return redirect()
            ->route('admin.study-programs.edit', $program)
            ->with('success', 'Program studi "'.$program->name.'" berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $studyProgram->load(['courses' => fn ($query) => $query->orderBy('semester')->orderBy('code')]);

        return view('pages.admin.study-programs.edit', [
            'program' => $studyProgram,
            'courses' => $studyProgram->courses,
            'programs' => StudyProgram::query()->orderBy('id')->get(),
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()
            ->route('admin.study-programs.edit', $studyProgram)
            ->with('success', 'Profil program studi "'.$studyProgram->name.'" berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $name = $studyProgram->name;
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi "'.$name.'" berhasil dihapus.');
    }
}
