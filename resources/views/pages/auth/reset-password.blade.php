@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi — Akademi Kebidanan Bunda Cendekia')

@section('content')
    @php
        $inputBase = 'w-full rounded-[8px] border bg-surface py-2.5 pl-10 pr-10 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
        $resetErrors = $errors->resetPassword;
    @endphp

    <div
        class="flex min-h-screen flex-col justify-between bg-surface px-4 py-6 lg:items-center lg:bg-surface-container-lowest lg:p-8"
        x-data="{ showPassword: false, showPasswordConfirmation: false, submitting: false }"
    >
        <div class="mx-auto flex w-full max-w-[400px] items-center justify-between gap-2 lg:mx-0 lg:max-w-4xl">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <x-icon name="arrow_back" class="text-[18px]" />
                <span>Kembali ke Halaman Masuk</span>
            </a>
            <span class="rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-sm text-on-secondary-container">
                Akses Pengelola
            </span>
        </div>

        <div class="mx-auto my-6 flex w-full max-w-[400px] flex-col gap-5 lg:my-8 lg:gap-6">
            <div class="flex w-full flex-col gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-6 lg:gap-6">
                <div class="flex flex-col gap-1.5">
                    <div class="mb-1 flex flex-col items-center gap-1.5 text-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-[8px] bg-primary text-on-primary">
                            <x-icon name="lock_reset" class="text-[24px]" />
                        </span>
                        <span class="font-label text-label-sm text-secondary">Akademi Kebidanan Bunda Cendekia</span>
                    </div>
                    <h1 class="text-center font-headline text-headline-md text-on-surface">Atur Ulang Kata Sandi</h1>
                    <p class="text-center font-body text-body-md text-on-surface-variant">
                        Masukkan kata sandi baru untuk akun panel admin Anda. Kata sandi minimal 8 karakter.
                    </p>
                </div>

                @if ($resetErrors->any())
                    <div role="alert" class="flex items-start gap-2 rounded-[8px] bg-error-container p-3 text-on-error-container">
                        <x-icon name="error" class="mt-0.5 shrink-0 text-[18px]" />
                        <p class="font-body text-body-md">{{ $resetErrors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-4" @submit="submitting = true" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ old('token', $token) }}">

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                        <div class="relative flex items-center">
                            <x-icon name="mail" class="pointer-events-none absolute left-3.5 text-[18px] text-on-surface-variant" />
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $email) }}"
                                placeholder="lppm@bundacendekia.ac.id"
                                autocomplete="username"
                                required
                                @class([
                                    $inputBase,
                                    'border-error' => $resetErrors->has('email'),
                                    'border-outline-variant' => ! $resetErrors->has('email'),
                                ])
                            >
                        </div>
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface">Kata Sandi Baru</span>
                        <div class="relative flex items-center">
                            <x-icon name="lock" class="pointer-events-none absolute left-3.5 text-[18px] text-on-surface-variant" />
                            <input
                                type="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                                autofocus
                                @class([
                                    $inputBase,
                                    'border-error' => $resetErrors->has('password'),
                                    'border-outline-variant' => ! $resetErrors->has('password'),
                                ])
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                aria-label="Tampilkan kata sandi"
                                class="absolute right-3 rounded-sm text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                <x-icon name="visibility" x-show="!showPassword" class="text-[18px] cursor-pointer" />
                                <x-icon name="visibility_off" x-show="showPassword" x-cloak class="text-[18px] cursor-pointer" />
                            </button>
                        </div>
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface">Konfirmasi Kata Sandi Baru</span>
                        <div class="relative flex items-center">
                            <x-icon name="lock" class="pointer-events-none absolute left-3.5 text-[18px] text-on-surface-variant" />
                            <input
                                type="password"
                                name="password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                placeholder="Ulangi kata sandi baru"
                                autocomplete="new-password"
                                required
                                class="{{ $inputBase }} border-outline-variant"
                            >
                            <button
                                type="button"
                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                                :aria-label="showPasswordConfirmation ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute right-3 rounded-sm text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                <x-icon name="visibility" x-show="!showPasswordConfirmation" class="text-[18px] cursor-pointer" />
                                <x-icon name="visibility_off" x-show="showPasswordConfirmation" x-cloak class="text-[18px] cursor-pointer" />
                            </button>
                        </div>
                    </label>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer"
                    >
                        <x-icon name="lock_reset" class="text-[18px]" />
                        <span x-text="submitting ? 'Memproses...' : 'Simpan Kata Sandi Baru'">Simpan Kata Sandi Baru</span>
                    </button>
                </form>
            </div>
        </div>

        <footer class="text-center font-label text-label-sm text-on-surface-variant">
            © {{ date('Y') }} Akademi Kebidanan Bunda Cendekia • Sistem Informasi Akademik
        </footer>
    </div>
@endsection
