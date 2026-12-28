<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\StudyProgramCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudyProgramTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validProfilePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Program Studi D-III Kebidanan',
            'level' => 'Diploma Tiga',
            'accreditation' => 'Baik Sekali (SK No. 0412/LAM-PTKes/Akr/Dip/VIII/2025)',
            'head_name' => 'Bdn. Ratna Dewi Puspitasari, S.ST., M.Keb.',
            'study_load' => '110 SKS • 6 Semester (3 Tahun)',
            'student_count' => 248,
            'description' => 'Ditempuh dalam 6 semester dengan proporsi praktik laboratorium dan klinik yang kuat.',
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
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function validCoursePayload(array $overrides = []): array
    {
        return array_merge([
            'form' => 'create',
            'code' => 'BD-404',
            'name' => 'Asuhan Kebidanan Komunitas',
            'semester' => 6,
            'credits' => 3,
            'credit_breakdown' => '1T / 2P',
        ], $overrides);
    }

    public function test_admin_dapat_melihat_form_prodi_dan_daftar_mata_kuliah(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/study-programs')
            ->assertOk()
            ->assertSee('Kelola Program Studi D-III Kebidanan')
            ->assertSee('Informasi Umum Program Studi')
            ->assertSee('Konten Kartu Program Studi di Beranda')
            ->assertSee('Label Program Unggulan')
            ->assertSee('Label Ketua Program Studi')
            ->assertSee('Judul Daftar Mata Kuliah')
            ->assertSee('Kelulusan UKOM')
            ->assertSee('Struktur Kurikulum &amp; Mata Kuliah Inti', false)
            ->assertSee('Baik Sekali (SK No. 0412/LAM-PTKes/Akr/Dip/VIII/2025)')
            ->assertSee('BD-104')
            ->assertSee('4 SKS (2T / 2P)')
            ->assertSee('Tambah Mata Kuliah')
            ->assertViewHas('courses', fn ($courses): bool => $courses->count() === 3);
    }

    public function test_admin_dapat_memperbarui_profil_program_studi(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/study-programs/'.$program->id, $this->validProfilePayload([
                'accreditation' => 'Unggul',
                'student_count' => 260,
                'program_label' => 'Program Studi Terakreditasi',
                'head_label' => 'Koordinator Program Studi',
                'courses_title' => 'Mata Kuliah Wajib',
                'stat_3_value' => '99,1%',
                'stat_3_label' => 'Kelulusan UKOM Nasional',
                'stat_4_value' => '32+',
                'stat_4_label' => 'Mitra Praktik',
            ]))
            ->assertRedirect(route('admin.study-programs.edit', $program))
            ->assertSessionHas('success');

        $program->refresh();
        $this->assertSame('Unggul', $program->accreditation);
        $this->assertSame(260, $program->student_count);
        $this->assertSame('Program Studi Terakreditasi', $program->program_label);
        $this->assertSame('Koordinator Program Studi', $program->head_label);
        $this->assertSame('Mata Kuliah Wajib', $program->courses_title);
        $this->assertSame('99,1%', $program->stat_3_value);
        $this->assertSame('Kelulusan UKOM Nasional', $program->stat_3_label);
        $this->assertSame('32+', $program->stat_4_value);
        $this->assertSame('Mitra Praktik', $program->stat_4_label);
    }

    public function test_validasi_konten_kartu_program_studi(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from('/admin/study-programs/create')
            ->post('/admin/study-programs', $this->validProfilePayload([
                'program_label' => str_repeat('a', 81),
                'stat_3_value' => str_repeat('9', 41),
            ]))
            ->assertRedirect('/admin/study-programs/create')
            ->assertSessionHasErrors(['program_label', 'stat_3_value']);
    }

    public function test_validasi_server_program_studi(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from('/admin/study-programs/create')
            ->post('/admin/study-programs', [
                'name' => '',
                'level' => '',
                'student_count' => 'banyak',
                'description' => 'pendek',
            ])
            ->assertRedirect('/admin/study-programs/create')
            ->assertSessionHasErrors(['name', 'level', 'student_count', 'description']);
    }

    public function test_admin_dapat_menambah_mengubah_menghapus_mata_kuliah(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/study-programs/'.$program->id.'/courses', $this->validCoursePayload())
            ->assertRedirect(route('admin.study-programs.edit', $program))
            ->assertSessionHas('success');

        $course = StudyProgramCourse::query()->where('code', 'BD-404')->firstOrFail();
        $this->assertSame($program->id, $course->study_program_id);
        $this->assertSame('3 SKS (1T / 2P)', $course->credit_label);

        $this->actingAs($admin)
            ->put('/admin/study-programs/'.$program->id.'/courses/'.$course->id, $this->validCoursePayload([
                'form' => 'edit-'.$course->id,
                'code' => 'BD-405',
                'name' => 'Asuhan Kebidanan Komunitas Lanjut',
                'semester' => 6,
                'credits' => 4,
            ]))
            ->assertRedirect(route('admin.study-programs.edit', $program))
            ->assertSessionHas('success');

        $course->refresh();
        $this->assertSame('BD-405', $course->code);
        $this->assertSame(4, $course->credits);

        $this->actingAs($admin)
            ->delete('/admin/study-programs/'.$program->id.'/courses/'.$course->id)
            ->assertRedirect(route('admin.study-programs.edit', $program))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('study_program_courses', ['id' => $course->id]);
    }

    public function test_validasi_mata_kuliah_kode_unik_per_prodi_dan_semester(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/study-programs/'.$program->id.'/edit')
            ->post('/admin/study-programs/'.$program->id.'/courses', $this->validCoursePayload([
                'code' => 'BD-104',
                'name' => '',
                'semester' => 9,
                'credits' => 12,
            ]))
            ->assertRedirect('/admin/study-programs/'.$program->id.'/edit')
            ->assertSessionHasErrors(['code', 'name', 'semester', 'credits']);

        $this->assertDatabaseCount('study_program_courses', 3);
    }

    public function test_mata_kuliah_tidak_boleh_diubah_melalui_prodi_lain(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();

        $other = StudyProgram::query()->create([
            'name' => 'Program Studi D-IV Kebidanan',
            'level' => 'Sarjana Terapan',
            'description' => 'Program studi lain untuk menguji kepemilikan mata kuliah.',
        ]);

        $course = $program->courses()->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/study-programs/'.$other->id.'/courses/'.$course->id, $this->validCoursePayload([
                'form' => 'edit-'.$course->id,
                'code' => 'BD-104',
            ]))
            ->assertNotFound();

        $this->actingAs($admin)
            ->delete('/admin/study-programs/'.$other->id.'/courses/'.$course->id)
            ->assertNotFound();
    }
}
