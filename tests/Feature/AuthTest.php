<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login_saat_mengakses_panel_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/community-services')->assertRedirect('/login');
        $this->get('/admin/community-services/create')->assertRedirect('/login');
        $this->get('/admin/news')->assertRedirect('/login');
        $this->get('/admin/facilities')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');

        $this->get('/login')->assertOk()->assertSee('Masuk ke Panel Admin');
    }

    public function test_admin_dan_editor_dapat_masuk_ke_panel_admin(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $this->post('/login', [
            'email' => 'lppm@bundacendekia.ac.id',
            'password' => 'BundaCendekia2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_ADMIN, auth()->user()->role);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'akademik@bundacendekia.ac.id',
            'password' => 'BundaCendekia2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_EDITOR, auth()->user()->role);
    }

    public function test_login_ditolak_bila_kata_sandi_salah_atau_isian_tidak_valid(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);

        $this->from('/login')
            ->post('/login', [
                'email' => 'lppm@bundacendekia.ac.id',
                'password' => 'sandi-salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->from('/login')
            ->post('/login', [
                'email' => '',
                'password' => '',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_masuk_diarahkan_dari_halaman_login(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get('/login')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
