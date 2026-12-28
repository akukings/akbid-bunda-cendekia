<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_default_hanya_membuat_akun_admin_lppm_tanpa_konten(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'name' => 'Admin LPPM',
            'email' => 'lppm@bundacendekia.ac.id',
            'role' => User::ROLE_ADMIN,
        ]);

        foreach (['campus_profiles', 'study_programs', 'study_program_courses', 'facilities', 'news', 'announcements', 'community_services'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }
}
