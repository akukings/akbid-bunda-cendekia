@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Panel Admin')

@section('mobile_title', 'Pengguna')

@section('mobile_action')
    <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <x-icon name="add" class="text-[16px]" />
        <span>Tambah</span>
    </a>
@endsection

@section('content')
    @php
        $currentUser = auth()->user();
        $roleOptions = ['' => 'Semua Peran'] + \App\Models\User::roleOptions();
        $filterUrl = fn (string $roleValue = '') => route('admin.users.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'role' => $roleValue !== '' ? $roleValue : null,
        ]));
    @endphp

    <div class="flex flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola Pengguna</h1>
                <p class="font-body text-body-md text-on-surface-variant">Atur akun admin dan editor yang dapat masuk serta mengelola konten portal.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <x-icon name="person_add" class="text-[18px]" />
                <span>Tambah Pengguna</span>
            </a>
        </div>

        {{-- Pencarian & filter --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:flex-row lg:items-center lg:justify-between lg:gap-4" role="search">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row lg:items-center lg:gap-3">
                <div class="relative flex w-full items-center lg:max-w-sm lg:flex-1">
                    <x-icon name="search" class="pointer-events-none absolute left-3 text-[18px] text-on-surface-variant" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama atau email pengguna..."
                        aria-label="Cari pengguna"
                        class="w-full rounded-[8px] border border-outline-variant bg-surface py-2 pl-9 pr-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                    @if ($role !== '')
                        <input type="hidden" name="role" value="{{ $role }}">
                    @endif
                </div>

                <div class="flex items-center gap-2" role="group" aria-label="Filter peran pengguna">
                    @foreach ($roleOptions as $value => $label)
                        <a
                            href="{{ $filterUrl($value) }}"
                            @if ($role === $value) aria-current="page" @endif
                            @class([
                                'shrink-0 whitespace-nowrap rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2',
                                'bg-primary text-on-primary' => $role === $value,
                                'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:border-primary hover:text-primary' => $role !== $value,
                            ])
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums">Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna</span>
        </form>

        {{-- Tabel pengguna --}}
        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant">Nama Pengguna</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Peran</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Terdaftar</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-label text-label-md text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($users as $user)
                            <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary-container font-label text-label-md text-on-secondary-container">
                                            {{ $user->initials }}
                                        </span>
                                        <div class="flex min-w-0 flex-col">
                                            <span class="font-label text-label-lg text-on-surface">
                                                {{ $user->name }}
                                                @if ($user->is($currentUser))
                                                    <span class="ml-1 rounded-full bg-surface-container px-2 py-0.5 font-label text-label-sm text-on-surface-variant">Akun Anda</span>
                                                @endif
                                            </span>
                                            <span class="font-body text-body-md text-on-surface-variant">{{ $user->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {{ $user->role_badge_class }}">{{ $user->role_label }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-body text-body-md text-on-surface-variant tabular-nums">{{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}" aria-label="Ubah pengguna {{ $user->name }}" title="Ubah pengguna" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            <x-icon name="edit" class="text-[16px]" />
                                        </a>
                                        @if (! $user->is($currentUser))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus pengguna {{ $user->name }}" title="Hapus pengguna" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                                    <x-icon name="delete" class="text-[16px]" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex max-w-md flex-col items-center gap-2">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                                            <x-icon name="search_off" class="text-[22px]" />
                                        </div>
                                        <p class="font-label text-label-lg text-on-surface">Pengguna tidak ditemukan</p>
                                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter peran untuk melihat pengguna lainnya.</p>
                                        <a href="{{ route('admin.users.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="flex flex-col gap-3 p-4 lg:hidden">
                @forelse ($users as $user)
                    <article class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-secondary-container font-label text-label-md text-on-secondary-container">
                                {{ $user->initials }}
                            </span>
                            <div class="flex min-w-0 flex-1 flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $user->name }}</span>
                                <span class="truncate font-body text-body-md text-on-surface-variant">{{ $user->email }}</span>
                            </div>
                            <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $user->role_badge_class }}">{{ $user->role_label }}</span>
                        </div>
                        <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}</p>
                        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-outline-variant pt-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                Edit
                            </a>
                            @if (! $user->is($currentUser))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-[8px] border border-outline-variant bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-outline-variant p-8 text-center">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                            <x-icon name="search_off" class="text-[22px]" />
                        </div>
                        <p class="font-label text-label-lg text-on-surface">Pengguna tidak ditemukan</p>
                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter peran untuk melihat pengguna lainnya.</p>
                        <a href="{{ route('admin.users.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            @if ($users->total() > 0)
                <div class="border-t border-outline-variant bg-surface-container-low px-4 py-3.5">
                    @include('partials.pagination', ['paginator' => $users, 'noun' => 'pengguna', 'flush' => true])
                </div>
            @endif
        </div>
    </div>
@endsection
