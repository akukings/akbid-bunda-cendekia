@extends('layouts.admin')

@section('title', 'Ubah Pengguna — Panel Admin')

@section('mobile_header')
    <div class="flex h-16 items-center justify-between gap-2 px-4">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <x-icon name="arrow_back" class="text-[20px]" />
            <span>Ubah Pengguna</span>
        </a>
        <span class="font-label text-label-sm text-on-surface-variant">Panel Admin</span>
    </div>
@endsection

@section('content')
    @php
        $isSelf = $user->is(auth()->user());
    @endphp

    <div class="flex w-full max-w-4xl flex-col gap-4 lg:gap-6">
        <div class="flex flex-col gap-2">
            <a href="{{ route('admin.users.index') }}" class="hidden w-fit items-center gap-1.5 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:inline-flex">
                <x-icon name="arrow_back" class="text-[18px]" />
                <span>Kembali ke Daftar Pengguna</span>
            </a>
            <div class="flex flex-col gap-1.5">
                <span class="font-mono text-mono-sm text-on-surface-variant">{{ $user->role_label }} • Terdaftar {{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}</span>
                <h1 class="font-headline text-headline-md text-on-surface lg:text-headline-lg">Ubah Pengguna</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Perbarui identitas, peran, atau kata sandi pengguna panel admin.
                </p>
            </div>
        </div>

        @include('pages.admin.users._form', [
            'user' => $user,
            'action' => route('admin.users.update', $user),
        ])

        @if (! $isSelf)
            <div class="flex flex-col gap-3 rounded-lg border border-error/20 bg-surface-container-lowest p-4 lg:flex-row lg:items-center lg:justify-between lg:p-5">
                <div class="flex flex-col gap-0.5">
                    <h2 class="font-label text-label-lg text-on-surface">Hapus pengguna ini</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Pengguna akan kehilangan akses ke panel admin secara permanen.</p>
                </div>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] border border-error/30 bg-error-container px-4 py-2 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error lg:w-auto cursor-pointer">
                        <x-icon name="delete" class="text-[18px]" />
                        <span>Hapus Pengguna</span>
                    </button>
                </form>
            </div>
        @else
            <p class="rounded-lg border border-outline-variant bg-surface-container-low p-4 font-body text-body-md text-on-surface-variant">
                Ini adalah akun Anda sendiri. Akun yang sedang digunakan tidak dapat dihapus atau diturunkan perannya.
            </p>
        @endif
    </div>
@endsection
