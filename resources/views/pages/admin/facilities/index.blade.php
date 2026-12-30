@extends('layouts.admin')

@section('title', 'Kelola Fasilitas & Laboratorium — Panel Admin')

@section('mobile_title', 'Fasilitas')

@section('mobile_action')
    <a href="{{ route('admin.facilities.create') }}" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <x-icon name="add" class="text-[16px]" />
        <span>Tambah</span>
    </a>
@endsection

@section('content')
    <div class="flex flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola Fasilitas &amp; Laboratorium</h1>
                <p class="font-body text-body-md text-on-surface-variant">Atur daftar laboratorium kebidanan, kapasitas ruangan, dan status ketersediaan sarana kampus.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('home') }}#fasilitas" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Lihat Halaman Publik
                </a>
                <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <x-icon name="add" class="text-[18px]" />
                    <span>Tambah Fasilitas</span>
                </a>
            </div>
        </div>

        {{-- Ringkasan mobile --}}
        <p class="font-body text-body-md text-on-surface-variant tabular-nums lg:hidden">{{ $total }} fasilitas terdaftar</p>

        @if ($facilities->total() > 0)
            <section class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6" aria-label="Daftar fasilitas kampus">
                @foreach ($facilities as $facility)
                    <article class="flex flex-col justify-between overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
                        <div class="flex flex-col">
                            @if ($facility->image_url)
                                <img
                                    src="{{ $facility->image_url }}"
                                    alt="Foto {{ $facility->name }}"
                                    class="h-40 w-full object-cover lg:h-44"
                                >
                            @else
                                <div class="flex h-40 w-full items-center justify-center bg-primary-container text-on-primary-container lg:h-44">
                                    <x-icon name="apartment" class="text-[44px]" />
                                </div>
                            @endif
                            <div class="flex flex-col gap-2 p-4 lg:p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-mono-sm text-primary">{{ $facility->code_label }}</span>
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $facility->status_badge_class }}">{{ $facility->status_label }}</span>
                                </div>
                                <h2 class="font-headline text-headline-sm text-on-surface">{{ $facility->name }}</h2>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 border-t border-outline-variant bg-surface-container-low px-4 py-3 lg:flex-row lg:items-center lg:justify-between lg:px-6">
                            @if ($facility->capacity !== null)
                                <span class="font-label text-label-md text-on-surface-variant tabular-nums">Kapasitas: {{ $facility->capacity }} Mahasiswa</span>
                            @else
                                <span class="font-label text-label-md text-on-surface-variant">Kapasitas belum diisi</span>
                            @endif
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-[8px] border border-outline-variant bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <div>
                @include('partials.pagination', ['paginator' => $facilities, 'noun' => 'fasilitas'])
            </div>
        @else
            <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-outline-variant bg-surface-container-lowest p-10 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-primary">
                    <x-icon name="apartment" class="text-[24px]" />
                </div>
                <p class="font-label text-label-lg text-on-surface">Belum ada data fasilitas</p>
                <p class="font-body text-body-md text-on-surface-variant">Tambahkan laboratorium, perpustakaan, atau klinik praktik pertama kampus.</p>
                <a href="{{ route('admin.facilities.create') }}" class="mt-2 inline-flex items-center gap-1.5 rounded-[8px] bg-primary px-4 py-2 font-label text-label-md text-on-primary hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <x-icon name="add" class="text-[16px]" />
                    <span>Tambah Fasilitas</span>
                </a>
            </div>
        @endif
    </div>
@endsection
