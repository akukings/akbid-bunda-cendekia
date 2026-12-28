@extends('layouts.auth')

@section('title', 'Masuk Panel Admin — Akademi Kebidanan Bunda Cendekia')

@section('content')
    @php
        $slides = [
            [
                'image' => 'images/hero_kampus_kebidanan.jpg',
                'alt' => 'Lingkungan kampus Akademi Kebidanan Bunda Cendekia',
                'eyebrow' => 'Portal Pengelola Akademik & LPPM',
                'title' => 'Mencetak Bidan Profesional, Humanis, dan Berdaya Saing',
                'desc' => 'Kelola publikasi kegiatan pengabdian masyarakat, berita akademik, kurikulum D-III Kebidanan, dan sarana laboratorium terpadu dalam satu sistem.',
                'tab' => 'Kampus Utama',
            ],
            [
                'image' => 'images/fasilitas_lab_kebidanan.jpg',
                'alt' => 'Laboratorium keterampilan kebidanan Akademi Kebidanan Bunda Cendekia',
                'eyebrow' => 'Fasilitas Laboratorium Terstandar OSCE',
                'title' => 'Simulasi Praktik Klinik Kebidanan Modern & Terukur',
                'desc' => 'Pantau kesiapan alat persalinan, jadwal praktik mahasiswa, dan dokumentasi fasilitas pembelajaran D-III Kebidanan.',
                'tab' => 'Lab Kebidanan',
            ],
            [
                'image' => 'images/pengabdian_posyandu.jpg',
                'alt' => 'Kegiatan pengabdian masyarakat di posyandu binaan',
                'eyebrow' => 'Tri Dharma Perguruan Tinggi',
                'title' => 'Pengabdian Nyata untuk Kesehatan Ibu & Anak',
                'desc' => 'Catat, perbarui, dan publikasikan laporan kegiatan dosen serta mahasiswa di posyandu dan desa binaan secara terukur.',
                'tab' => 'Posyandu Binaan',
            ],
        ];
    @endphp

    <div
        class="min-h-screen lg:grid lg:grid-cols-12"
        x-data="{ activeSlide: 0, showPassword: false, showForgot: @js($errors->forgotPassword->any() || session()->has('reset_status') || old('reset_email') !== null) }"
    >
        {{-- Panel kiri: showcase kampus (desktop) --}}
        <aside class="relative hidden min-h-screen flex-col justify-between overflow-hidden bg-primary p-8 text-on-primary lg:col-span-7 lg:flex">
            <div class="absolute inset-0">
                @foreach ($slides as $slide)
                    <div @if ($loop->index > 0) x-show="activeSlide === {{ $loop->index }}" x-cloak x-transition.opacity.duration.300ms @endif class="absolute inset-0">
                        <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-b from-primary/90 via-primary/80 to-primary"></div>
                    </div>
                @endforeach
            </div>

            <div class="relative z-10 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] bg-surface-container-lowest text-primary">
                        <x-icon name="health_and_safety" class="text-[24px]" />
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-headline-sm leading-tight text-on-primary">Akademi Kebidanan</span>
                        <span class="font-label text-label-md text-on-primary/90">Bunda Cendekia</span>
                    </span>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-label-sm text-on-primary-container">
                    <x-icon name="verified" class="text-[16px]" />
                    <span>Terakreditasi Baik Sekali</span>
                </span>
            </div>

            <div class="relative z-10 flex max-w-2xl flex-col gap-6">
                <div class="relative min-h-[190px]">
                    @foreach ($slides as $slide)
                        <div @if ($loop->index > 0) x-show="activeSlide === {{ $loop->index }}" x-cloak x-transition.opacity.duration.200ms @endif class="flex flex-col gap-3">
                            <span class="font-label text-label-md text-on-primary">{{ $slide['eyebrow'] }}</span>
                            <h2 class="font-headline text-display-md leading-tight text-on-primary">{{ $slide['title'] }}</h2>
                            <p class="font-body text-body-lg text-on-primary/95">{{ $slide['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-3 gap-4 border-t border-on-primary/20 pt-4">
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-lg tabular-nums text-on-primary">18</span>
                        <span class="font-label text-label-sm text-primary-container">Program Pengabdian</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-lg tabular-nums text-on-primary">24+</span>
                        <span class="font-label text-label-sm text-primary-container">Mitra RS &amp; Puskesmas</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-lg tabular-nums text-on-primary">98,4%</span>
                        <span class="font-label text-label-sm text-primary-container">Kelulusan UKOM</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-2" role="tablist" aria-label="Pilih sorotan kampus">
                    @foreach ($slides as $slide)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeSlide === {{ $loop->index }}).toString()"
                            @click="activeSlide = {{ $loop->index }}"
                            :class="activeSlide === {{ $loop->index }}
                                ? 'bg-surface-container-lowest text-primary'
                                : 'bg-on-primary/15 text-on-primary hover:bg-on-primary/25'"
                            class="rounded-full px-3 py-1.5 font-label text-label-sm transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary"
                        >
                            {{ $slide['tab'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Panel kanan: formulir login --}}
        <main class="flex min-h-screen flex-col justify-between bg-surface px-4 py-6 lg:col-span-5 lg:border-l lg:border-outline-variant lg:bg-surface-container-lowest lg:p-8">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="arrow_back" class="text-[18px]" />
                    <span class="lg:hidden">Beranda</span>
                    <span class="hidden lg:inline">Kembali ke Beranda</span>
                </a>
                <span class="rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-sm text-on-secondary-container">
                    Akses Pengelola
                </span>
            </div>

            <div class="mx-auto my-6 flex w-full max-w-[400px] flex-col gap-5 lg:my-8 lg:gap-6">
                <div class="flex w-full flex-col gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-6 lg:gap-6 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <div class="flex flex-col gap-1.5">
                        <div class="mb-1 flex flex-col items-center gap-1.5 text-center lg:hidden">
                            <span class="flex h-11 w-11 items-center justify-center rounded-[8px] bg-primary text-on-primary">
                                <x-icon name="health_and_safety" class="text-[24px]" />
                            </span>
                            <span class="font-label text-label-sm text-secondary">Akademi Kebidanan Bunda Cendekia</span>
                        </div>
                        <span class="hidden font-label text-label-md text-secondary lg:inline">Selamat Datang Kembali</span>
                        <h1 class="text-center font-headline text-headline-md text-on-surface lg:text-left lg:text-headline-lg">Masuk ke Panel Admin</h1>
                        <p class="text-center font-body text-body-md text-on-surface-variant lg:text-left">
                            Gunakan email institusi terdaftar untuk mengelola data portal Akademi Kebidanan Bunda Cendekia.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="flex items-start gap-2 rounded-[8px] bg-error-container p-3 text-on-error-container">
                            <x-icon name="error" class="mt-0.5 shrink-0 text-[18px]" />
                            <p class="font-body text-body-md">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    @if (session('reset_success'))
                        <div role="status" class="flex items-start gap-2 rounded-[8px] bg-success-container p-3 text-on-success-container">
                            <x-icon name="check_circle" class="mt-0.5 shrink-0 text-[18px]" />
                            <p class="font-body text-body-md">{{ session('reset_success') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf

                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                            <div class="relative flex items-center">
                                <x-icon name="mail" class="pointer-events-none absolute left-3.5 text-[18px] text-on-surface-variant" />
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="lppm@bundacendekia.ac.id"
                                    autocomplete="username"
                                    required
                                    autofocus
                                    @class([
                                        'w-full rounded-[8px] border bg-surface py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20',
                                        'border-error' => $errors->has('email'),
                                        'border-outline-variant' => ! $errors->has('email'),
                                    ])
                                >
                            </div>
                        </label>

                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                            <div class="relative flex items-center">
                                <x-icon name="lock" class="pointer-events-none absolute left-3.5 text-[18px] text-on-surface-variant" />
                                <input
                                    type="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    placeholder="Masukkan kata sandi"
                                    autocomplete="current-password"
                                    required
                                    @class([
                                        'w-full rounded-[8px] border bg-surface py-2.5 pl-10 pr-10 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20',
                                        'border-error' => $errors->has('password'),
                                        'border-outline-variant' => ! $errors->has('password'),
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

                        <div class="flex items-center justify-between gap-2 pt-0.5">
                            <label class="inline-flex cursor-pointer items-center gap-2">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-outline-variant accent-primary focus:ring-primary">
                                <span class="font-body text-body-md text-on-surface-variant">Ingat sesi saya</span>
                            </label>
                            <button type="button" @click="showForgot = !showForgot" class="rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                                Lupa kata sandi?
                            </button>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer"
                        >
                            <x-icon name="login" class="text-[18px]" />
                            <span x-text="submitting ? 'Memproses...' : 'Masuk ke Panel Admin'">Masuk ke Panel Admin</span>
                        </button>
                    </form>

                    <div x-show="showForgot" x-cloak x-transition.origin.top.duration.200ms class="flex flex-col gap-2.5 rounded-lg border border-outline-variant bg-surface-container-low p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-label text-label-lg text-on-surface">Atur Ulang Kata Sandi</span>
                            <button type="button" @click="showForgot = false" aria-label="Tutup panel lupa kata sandi" class="rounded-sm text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                                <x-icon name="close" class="text-[18px]" />
                            </button>
                        </div>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Masukkan email institusi Anda untuk menerima tautan atur ulang kata sandi melalui email.
                        </p>
                        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-2">
                            @csrf
                            <div class="flex items-center gap-2">
                                <input
                                    type="email"
                                    name="reset_email"
                                    value="{{ old('reset_email') }}"
                                    required
                                    placeholder="nama@bundacendekia.ac.id"
                                    aria-label="Email institusi untuk pemulihan kata sandi"
                                    @class([
                                        'min-w-0 flex-1 rounded-[8px] border bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20',
                                        'border-error' => $errors->forgotPassword->has('reset_email'),
                                        'border-outline-variant' => ! $errors->forgotPassword->has('reset_email'),
                                    ])
                                >
                                <button type="submit" class="shrink-0 rounded-[8px] bg-secondary px-3.5 py-2 font-label text-label-md text-on-secondary transition-colors duration-150 hover:bg-secondary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 cursor-pointer">
                                    Kirim
                                </button>
                            </div>
                            @if ($errors->forgotPassword->has('reset_email'))
                                <p role="alert" class="font-label text-label-sm text-error">{{ $errors->forgotPassword->first('reset_email') }}</p>
                            @endif
                        </form>
                        @if (session('reset_status'))
                            <p role="status" class="flex items-start gap-1.5 font-label text-label-sm text-success">
                                <x-icon name="check_circle" class="shrink-0 text-[16px]" />
                                <span>{{ session('reset_status') }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                @if (app()->environment('local'))
                    <details class="rounded-lg border border-outline-variant bg-surface-container-low px-4 py-3 lg:bg-surface-container-low">
                        <summary class="cursor-pointer font-label text-label-md text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            Lihat akun demo lokal
                        </summary>
                        <div class="mt-2 flex flex-col gap-1 font-body text-body-md text-on-surface-variant">
                            <p>Admin: <span class="font-mono text-mono-sm text-on-surface">lppm@bundacendekia.ac.id</span></p>
                            <p>Editor: <span class="font-mono text-mono-sm text-on-surface">akademik@bundacendekia.ac.id</span></p>
                            <p>Kata sandi: <span class="font-mono text-mono-sm text-on-surface">BundaCendekia2026!</span></p>
                        </div>
                    </details>
                @endif
            </div>

            <footer class="text-center font-label text-label-sm text-on-surface-variant">
                © {{ date('Y') }} Akademi Kebidanan Bunda Cendekia • Sistem Informasi Akademik
            </footer>
        </main>
    </div>
@endsection
