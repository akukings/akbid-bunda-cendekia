<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Siti Aminah, S.Kom.',
            'email' => 'siti@bundacendekia.ac.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'RahasiaKampus2027!',
            'password_confirmation' => 'RahasiaKampus2027!',
        ], $overrides);
    }

    public function test_admin_dapat_melihat_daftar_dan_form_pengguna(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Kelola Pengguna')
            ->assertSee('lppm@bundacendekia.ac.id')
            ->assertSee('akademik@bundacendekia.ac.id')
            ->assertSee('Tambah Pengguna')
            ->assertViewHas('users', fn ($users): bool => $users->total() === 2);

        $this->actingAs($admin)
            ->get('/admin/users/create')
            ->assertOk()
            ->assertSee('Tambah Pengguna Baru');
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_pengguna(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/users', $this->validPayload())
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $user = User::query()->where('email', 'siti@bundacendekia.ac.id')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $user->role);
        $this->assertTrue(Hash::check('RahasiaKampus2027!', $user->password));

        $this->actingAs($admin)
            ->get('/admin/users/'.$user->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Pengguna');

        $this->actingAs($admin)
            ->put('/admin/users/'.$user->id, $this->validPayload([
                'name' => 'Siti Aminah, M.Kom.',
                'email' => 'siti.aminah@bundacendekia.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => '',
                'password_confirmation' => '',
            ]))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Siti Aminah, M.Kom.', $user->name);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertTrue(Hash::check('RahasiaKampus2027!', $user->password));

        $this->actingAs($admin)
            ->put('/admin/users/'.$user->id, $this->validPayload([
                'email' => 'siti.aminah@bundacendekia.ac.id',
                'password' => 'SandiBaru2027!',
                'password_confirmation' => 'SandiBaru2027!',
            ]))
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertTrue(Hash::check('SandiBaru2027!', $user->password));

        $this->actingAs($admin)
            ->delete('/admin/users/'.$user->id)
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_validasi_server_pengguna(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/users/create')
            ->post('/admin/users', [
                'name' => '',
                'email' => 'lppm@bundacendekia.ac.id',
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ])
            ->assertRedirect('/admin/users/create')
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_tidak_dapat_menghapus_atau_menurunkan_peran_akun_sendiri(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->delete('/admin/users/'.$admin->id)
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->put('/admin/users/'.$admin->id, $this->validPayload([
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_EDITOR,
                'password' => '',
                'password_confirmation' => '',
            ]))
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHas('error');

        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
    }

    public function test_admin_terakhir_tidak_dapat_dihapus_atau_diturunkan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $secondAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Admin kedua menurunkan admin pertama saat masih ada dua admin: diizinkan.
        $this->actingAs($secondAdmin)
            ->put('/admin/users/'.$admin->id, $this->validPayload([
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_EDITOR,
                'password' => '',
                'password_confirmation' => '',
            ]))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame(User::ROLE_EDITOR, $admin->fresh()->role);

        // Sekarang hanya tersisa satu admin; akun itu tidak dapat dihapus admin lain (tidak ada admin lain),
        // sehingga diuji lewat akun admin yang mencoba menghapus dirinya sendiri sudah dicegah.
        $this->actingAs($secondAdmin)
            ->delete('/admin/users/'.$secondAdmin->id)
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $secondAdmin->id, 'role' => User::ROLE_ADMIN]);
    }

    public function test_pencarian_dan_filter_peran_pengguna(): void
    {
        $this->seed(\Database\Seeders\DemoContentSeeder::class);
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/users?role=editor')
            ->assertOk()
            ->assertSee('akademik@bundacendekia.ac.id')
            ->assertViewHas('users', fn ($users): bool => $users->total() === 1
                && $users->first()?->email === 'akademik@bundacendekia.ac.id');

        $this->actingAs($admin)
            ->get('/admin/users?q=akademik')
            ->assertOk()
            ->assertSee('akademik@bundacendekia.ac.id')
            ->assertViewHas('users', fn ($users): bool => $users->total() === 1
                && $users->first()?->email === 'akademik@bundacendekia.ac.id');
    }
}
