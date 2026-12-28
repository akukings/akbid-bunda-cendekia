<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink([
            'email' => (string) $request->validated('reset_email'),
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()
                ->route('login')
                ->with('reset_status', 'Tautan atur ulang kata sandi telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return redirect()
                ->route('login')
                ->withInput($request->only('reset_email'))
                ->withErrors([
                    'reset_email' => 'Tautan atur ulang baru saja dikirim. Silakan tunggu sebentar sebelum meminta tautan baru.',
                ], 'forgotPassword');
        }

        $message = $status === Password::INVALID_USER
            ? 'Email institusi tidak terdaftar. Pastikan alamat email sudah benar.'
            : 'Permintaan atur ulang kata sandi gagal diproses. Silakan coba lagi.';

        return redirect()
            ->route('login')
            ->withInput($request->only('reset_email'))
            ->withErrors(['reset_email' => $message], 'forgotPassword');
    }
}
