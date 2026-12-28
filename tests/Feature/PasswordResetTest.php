<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_permintaan_reset_mengirim_email_berisi_tautan_atur_ulang(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Admin Pengujian',
            'email' => 'admin@bundacendekia.ac.id',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->from('/login')
            ->post('/forgot-password', [
                'reset_email' => 'Admin@Bundacendekia.ac.id',
            ])
            ->assertRedirect('/login')
            ->assertSessionHas('reset_status');

        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user): bool {
            $html = $notification->toMail($user)->render();

            return str_contains($html, '/reset-password/'.$notification->token)
                && str_contains($html, 'Atur Ulang Kata Sandi');
        });

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'admin@bundacendekia.ac.id',
        ]);
    }

    public function test_email_tidak_terdaftar_menampilkan_pesan_kesalahan(): void
    {
        Notification::fake();

        $this->from('/login')
            ->post('/forgot-password', [
                'reset_email' => 'tidakada@bundacendekia.ac.id',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('reset_email', null, 'forgotPassword');

        Notification::assertNothingSent();
    }

    public function test_email_tidak_valid_ditolak_validasi_server(): void
    {
        $this->from('/login')
            ->post('/forgot-password', [
                'reset_email' => 'bukan-email',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('reset_email', null, 'forgotPassword');
    }

    public function test_pengguna_dapat_mengatur_ulang_kata_sandi_dengan_token_valid(): void
    {
        $user = User::factory()->create([
            'email' => 'editor@bundacendekia.ac.id',
            'password' => 'SandiLama2026!',
            'role' => User::ROLE_EDITOR,
        ]);

        $token = Password::createToken($user);

        $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))
            ->assertOk()
            ->assertSee('Atur Ulang Kata Sandi')
            ->assertSee('Simpan Kata Sandi Baru');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'SandiBaru2026!',
            'password_confirmation' => 'SandiBaru2026!',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('reset_success');

        $this->assertTrue(Hash::check('SandiBaru2026!', $user->fresh()->password));

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SandiBaru2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_token_tidak_valid_ditolak_dan_kata_sandi_tidak_berubah(): void
    {
        $user = User::factory()->create([
            'email' => 'editor@bundacendekia.ac.id',
            'password' => 'SandiLama2026!',
        ]);

        $this->from('/reset-password/token-salah')
            ->post('/reset-password', [
                'token' => 'token-salah',
                'email' => $user->email,
                'password' => 'SandiBaru2026!',
                'password_confirmation' => 'SandiBaru2026!',
            ])
            ->assertSessionHasErrors('email', null, 'resetPassword');

        $this->assertTrue(Hash::check('SandiLama2026!', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_konfirmasi_kata_sandi_tidak_cocok_ditolak(): void
    {
        $user = User::factory()->create([
            'email' => 'editor@bundacendekia.ac.id',
        ]);

        $token = Password::createToken($user);

        $this->from('/reset-password/'.$token)
            ->post('/reset-password', [
                'token' => $token,
                'email' => $user->email,
                'password' => 'SandiBaru2026!',
                'password_confirmation' => 'Berbeda2026!',
            ])
            ->assertSessionHasErrors('password', null, 'resetPassword');
    }
}
