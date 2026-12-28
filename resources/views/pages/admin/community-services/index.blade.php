@extends('layouts.admin')

@section('title', 'Kelola Pengabdian Masyarakat — Panel Admin')

@section('mobile_title', 'Pengabdian')

@section('mobile_action')
    <a href="{{ route('admin.community-services.create') }}" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <x-icon name="add" class="text-[16px]" />
        <span>Tambah Kegiatan</span>
    </a>
@endsection

@section('content')
    @php
        $adminChips = [
            ['value' => '', 'label' => 'Semua'],
            ['value' => 'upcoming', 'label' => 'Akan Datang'],
            ['value' => 'ongoing', 'label' => 'Berlangsung'],
            ['value' => 'done', 'label' => 'Selesai'],
        ];

        $adminFilterUrl = fn (string $statusValue = '') => route('admin.community-services.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'status' => $statusValue !== '' ? $statusValue : null,
        ]));
    @endphp

    <div class="flex flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola Pengabdian Masyarakat</h1>
                <p class="font-body text-body-md text-on-surface-variant">Tambah, perbarui, atau arsipkan data kegiatan pengabdian sivitas akademika.</p>
            </div>
            <a href="{{ route('admin.community-services.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <x-icon name="add" class="text-[18px]" />
                <span>Tambah Kegiatan</span>
            </a>
        </div>

        {{-- Header mobile --}}
        <div class="flex items-center justify-between gap-3 lg:hidden">
            <h1 class="font-headline text-headline-md text-on-surface">Kelola Pengabdian</h1>
            <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $counts['all'] }} data</span>
        </div>

        {{-- Pencarian & filter --}}
        <form method="GET" action="{{ route('admin.community-services.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:flex-row lg:items-center lg:justify-between lg:gap-4" role="search">
            <div class="relative flex w-full items-center lg:w-80">
                <x-icon name="search" class="pointer-events-none absolute left-3 text-[18px] text-on-surface-variant" />
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode, judul, atau lokasi..."
                    aria-label="Cari kegiatan di tabel admin"
                    class="w-full rounded-[8px] border border-outline-variant bg-surface py-2 pl-9 pr-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
            </div>

            <div class="scrollbar-none flex items-center gap-2 overflow-x-auto pb-1 lg:flex-wrap lg:overflow-visible lg:pb-0" role="group" aria-label="Filter status kegiatan">
                @foreach ($adminChips as $chip)
                    <a
                        href="{{ $adminFilterUrl($chip['value']) }}"
                        @if ($status === $chip['value']) aria-current="page" @endif
                        @class([
                            'shrink-0 whitespace-nowrap rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2',
                            'bg-primary text-on-primary' => $status === $chip['value'],
                            'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:border-primary hover:text-primary' => $status !== $chip['value'],
                        ])
                    >
                        {{ $chip['label'] }}
                    </a>
                @endforeach
            </div>
        </form>

        {{-- Tabel CRUD --}}
        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Kode</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Foto</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Judul Kegiatan</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Lokasi</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Ketua Tim</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Tanggal</th>
                            <th scope="col" class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-variant">Status</th>
                            <th scope="col" class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($services as $service)
                            <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                                <td class="whitespace-nowrap px-4 py-3.5 font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</td>
                                <td>
                                    @if ($service->image_url)
                                            <img src="{{ $service->image_url }}" alt="Foto {{ $service->title }}" class="h-12 w-16 shrink-0 rounded-[8px] border border-outline-variant object-cover">
                                        @else
                                            <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-[8px] border border-outline-variant bg-primary-container text-on-primary-container" aria-label="Kegiatan tanpa foto">
                                                <x-icon name="image" class="text-[20px]" />
                                            </div>
                                        @endif
                                </td>
                                <td class="max-w-[340px] px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        
                                        <a href="{{ route('admin.community-services.edit', $service) }}" class="rounded-sm font-label text-label-lg text-on-surface transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            {{ $service->title }}
                                        </a>
                                    </div>
                                </td>
                                <td class="max-w-[210px] px-4 py-3.5 font-body text-body-md text-on-surface-variant">{{ $service->location }}</td>
                                <td class="max-w-[200px] px-4 py-3.5 font-body text-body-md text-on-surface-variant">{{ $service->person_in_charge }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface-variant tabular-nums">{{ $service->activity_date?->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5">
                                    <x-status-badge :status="$service->status" />
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('community-services.show', $service->slug) }}" target="_blank" rel="noopener" aria-label="Lihat detail {{ $service->title }}" title="Lihat di portal publik" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            <x-icon name="open_in_new" class="text-[16px]" />
                                        </a>
                                        <a href="{{ route('admin.community-services.edit', $service) }}" aria-label="Ubah kegiatan {{ $service->title }}" title="Ubah kegiatan" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            <x-icon name="edit" class="text-[16px]" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.community-services.destroy', $service) }}" onsubmit="return confirm('Hapus kegiatan ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus kegiatan {{ $service->title }}" title="Hapus kegiatan" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                                <x-icon name="delete" class="text-[16px]" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <div class="mx-auto flex max-w-md flex-col items-center gap-2">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                                            <x-icon name="search_off" class="text-[22px]" />
                                        </div>
                                        <p class="font-label text-label-lg text-on-surface">Kegiatan tidak ditemukan</p>
                                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter status untuk melihat data lainnya.</p>
                                        <a href="{{ route('admin.community-services.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Daftar kartu mobile --}}
            <div class="flex flex-col gap-3 p-4 lg:hidden">
                @forelse ($services as $service)
                    <article class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="Foto {{ $service->title }}" class="h-36 w-full rounded-[8px] border border-outline-variant object-cover">
                        @else
                            <div class="flex h-36 w-full items-center justify-center rounded-[8px] border border-outline-variant bg-primary-container text-on-primary-container" aria-label="Kegiatan tanpa foto">
                                <x-icon name="image" class="text-[36px]" />
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</span>
                            <x-status-badge :status="$service->status" />
                        </div>
                        <h2 class="font-label text-label-lg text-on-surface">{{ $service->title }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $service->location }} • {{ $service->activity_date?->translatedFormat('d M Y') }}</p>
                        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-outline-variant pt-3">
                            <a href="{{ route('community-services.show', $service->slug) }}" target="_blank" rel="noopener" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-on-surface-variant transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                Lihat
                            </a>
                            <a href="{{ route('admin.community-services.edit', $service) }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                Ubah
                            </a>
                            <form method="POST" action="{{ route('admin.community-services.destroy', $service) }}" onsubmit="return confirm('Hapus kegiatan ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-[8px] bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-outline-variant p-8 text-center">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                            <x-icon name="search_off" class="text-[22px]" />
                        </div>
                        <p class="font-label text-label-lg text-on-surface">Kegiatan tidak ditemukan</p>
                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter status untuk melihat data lainnya.</p>
                        <a href="{{ route('admin.community-services.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            @if ($services->total() > 0)
                <div class="border-t border-outline-variant bg-surface-container-low px-4 py-3.5">
                    @include('partials.pagination', ['paginator' => $services, 'noun' => 'kegiatan', 'flush' => true])
                </div>
            @endif
        </div>
    </div>
@endsection
