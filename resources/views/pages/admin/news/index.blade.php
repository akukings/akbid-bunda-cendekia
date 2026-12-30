@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman — Panel Admin')

@section('mobile_title', 'Berita & Info')

@section('mobile_action')
    <div class="flex shrink-0 items-center gap-1">
        <a href="{{ route('admin.announcements.create') }}" aria-label="Tambah Pengumuman" title="Tambah Pengumuman" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-2 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <x-icon name="add" class="text-[16px]" />
            <span>Pengumuman</span>
        </a>
        <a href="{{ route('admin.news.create') }}" aria-label="Tambah Berita" title="Tambah Berita" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-2 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
            <x-icon name="add" class="text-[16px]" />
            <span>Berita</span>
        </a>
    </div>
@endsection

@section('content')
    @php
        $categoryOptions = [
            '' => 'Semua Kategori',
            'berita' => 'Berita',
            'pengumuman' => 'Pengumuman',
            'prestasi' => 'Prestasi',
        ];

        $statusOptions = [
            '' => 'Semua Status',
            'published' => 'Terbit',
            'draft' => 'Draf',
        ];
    @endphp

    <div class="flex flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola Berita &amp; Pengumuman</h1>
                <p class="font-body text-body-md text-on-surface-variant">Publikasikan berita kampus, pengumuman akademik, dan jadwal penting bagi mahasiswa.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('news.index') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Lihat Halaman Publik
                </a>
                <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] border border-primary bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <x-icon name="add" class="text-[18px]" />
                    <span>Tambah Pengumuman</span>
                </a>
                <a href="{{ route('admin.news.create') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <x-icon name="add" class="text-[18px]" />
                    <span>Tambah Berita</span>
                </a>
            </div>
        </div>

        {{-- Filter & pencarian --}}
        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:flex-row lg:items-center lg:justify-between lg:gap-4" role="search">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row lg:items-center lg:gap-3">
                <div class="relative flex w-full items-center lg:max-w-sm lg:flex-1">
                    <x-icon name="search" class="pointer-events-none absolute left-3 text-[18px] text-on-surface-variant" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul berita atau pengumuman..."
                        aria-label="Cari judul berita atau pengumuman"
                        class="w-full rounded-[8px] border border-outline-variant bg-surface py-2 pl-9 pr-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                </div>
                <select
                    name="kategori"
                    onchange="this.form.submit()"
                    aria-label="Filter kategori"
                    class="w-full rounded-[8px] border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 lg:w-auto"
                >
                    @foreach ($categoryOptions as $value => $label)
                        <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select
                    name="status"
                    onchange="this.form.submit()"
                    aria-label="Filter status publikasi"
                    class="w-full rounded-[8px] border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 lg:w-auto"
                >
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums">Menampilkan {{ $articles->count() }} dari {{ $articles->total() }} artikel</span>
        </form>

        {{-- Daftar artikel --}}
        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant">Judul Artikel</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Tanggal Terbit</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-label text-label-md text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($articles as $article)
                            <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                                <td class="max-w-[420px] px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if (! empty($article['image_url']))
                                            <img src="{{ $article['image_url'] }}" alt="" class="h-11 w-11 shrink-0 rounded-[8px] border border-outline-variant object-cover">
                                        @else
                                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] bg-surface-container text-on-surface-variant">
                                                <x-icon name="newspaper" class="text-[20px]" />
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ $article['edit_url'] }}" class="rounded-sm font-label text-label-lg text-on-surface transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $article['title'] }}</a>
                                            <p class="font-body text-body-md text-on-surface-variant">{{ $article['author'] }} • {{ $article['published_at']?->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {{ $article['category_class'] }}">{{ $article['category_label'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $article['published_at']?->format('d/m/Y') ?? '—' }}</td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {{ $article['status_class'] }}">{{ $article['status_label'] }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (! empty($article['view_url']))
                                            <a href="{{ $article['view_url'] }}" target="_blank" rel="noopener" aria-label="Lihat artikel {{ $article['title'] }} di portal publik" title="Lihat di portal publik" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                                <x-icon name="open_in_new" class="text-[16px]" />
                                            </a>
                                        @endif
                                        <a href="{{ $article['edit_url'] }}" aria-label="Ubah artikel {{ $article['title'] }}" title="Ubah artikel" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            <x-icon name="edit" class="text-[16px]" />
                                        </a>
                                        <form method="POST" action="{{ $article['destroy_url'] }}" onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus artikel {{ $article['title'] }}" title="Hapus artikel" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                                <x-icon name="delete" class="text-[16px]" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex max-w-md flex-col items-center gap-2">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                                            <x-icon name="search_off" class="text-[22px]" />
                                        </div>
                                        <p class="font-label text-label-lg text-on-surface">Artikel tidak ditemukan</p>
                                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter kategori untuk melihat artikel lainnya.</p>
                                        <a href="{{ route('admin.news.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="flex flex-col gap-3 p-4 lg:hidden">
                @forelse ($articles as $article)
                    <article class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $article['category_class'] }}">{{ $article['category_label'] }}</span>
                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $article['status_class'] }}">{{ $article['status_label'] }}</span>
                        </div>
                        <a href="{{ $article['edit_url'] }}" class="rounded-sm font-label text-label-lg text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $article['title'] }}</a>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $article['author'] }} &middot; {{ $article['published_at']?->translatedFormat('d M Y') }}</p>
                        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-outline-variant pt-3">
                            @if (! empty($article['view_url']))
                                <a href="{{ $article['view_url'] }}" target="_blank" rel="noopener" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-on-surface-variant transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    Lihat
                                </a>
                            @endif
                            <a href="{{ $article['edit_url'] }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                Edit
                            </a>
                            <form method="POST" action="{{ $article['destroy_url'] }}" onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-[8px] border border-outline-variant bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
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
                        <p class="font-label text-label-lg text-on-surface">Artikel tidak ditemukan</p>
                        <p class="font-body text-body-md text-on-surface-variant">Ubah kata kunci atau filter kategori untuk melihat artikel lainnya.</p>
                        <a href="{{ route('admin.news.index') }}" class="mt-1 rounded-[8px] border border-outline-variant px-3.5 py-2 font-label text-label-md text-primary hover:bg-primary-container">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            @if ($articles->total() > 0)
                <div class="border-t border-outline-variant bg-surface-container-low px-4 py-3.5">
                    @include('partials.pagination', ['paginator' => $articles, 'noun' => 'artikel', 'flush' => true])
                </div>
            @endif
        </div>
    </div>
@endsection
