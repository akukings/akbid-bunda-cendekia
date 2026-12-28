<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('pages.auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->validated(),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('reset_success', 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru Anda.');
        }

        $message = match ($status) {
            Password::INVALID_TOKEN => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            Password::INVALID_USER => 'Email institusi tidak ditemukan. Pastikan alamat email sesuai dengan yang terdaftar.',
            default => 'Kata sandi gagal diatur ulang. Silakan coba lagi.',
        };

        return redirect()
            ->route('password.reset', [
                'token' => (string) $request->validated('token'),
                'email' => (string) $request->validated('email'),
            ])
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message], 'resetPassword');
    }
}
