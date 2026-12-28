<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dan_editor_dapat_membuka_dashboard_dengan_ringkasan_data(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Portal Akademik')
            ->assertSee('Total Pengabdian')
            ->assertSee('Kegiatan Pengabdian Terbaru')
            ->assertSee('Berita &amp; Info Terkini', false)
            ->assertViewHas('totalServices', 18)
            ->assertViewHas('studentCount', 248)
            ->assertViewHas('facilityCount', 3)
            ->assertViewHas('totalArticles', 7);

        $editor = User::query()->where('role', User::ROLE_EDITOR)->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Portal Akademik')
            ->assertSee('Kegiatan Pengabdian Terbaru');
    }

    public function test_admin_lppm_dapat_membuka_dashboard_saat_database_baru_berisi_admin_saja(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'lppm@bundacendekia.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Portal Akademik')
            ->assertViewHas('totalServices', 0);
    }

    public function test_editor_tidak_melihat_menu_admin_khusus_di_sidebar(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Berita &amp; Info', false)
            ->assertDontSee('Program Studi')
            ->assertDontSee('Profil Kampus');
    }

    public function test_editor_mendapat_403_pada_modul_khusus_admin(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/study-programs/create')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities/create')->assertForbidden();
        $this->actingAs($editor)->get('/admin/campus-profile/edit')->assertForbidden();
        $this->actingAs($editor)->put('/admin/campus-profile', [])->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [])->assertForbidden();
    }
}
