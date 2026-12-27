@extends('layouts.public')

@section('title', 'Berita & Pengumuman - Akademi Kebidanan Bunda Cendekia')
@section('meta_description', 'Info terkini seputar berita kampus, prestasi mahasiswa, dan pengumuman resmi Akademi Kebidanan Bunda Cendekia.')

@section('content')
    @php
        $filterUrl = fn (string $categoryValue = '') => route('news.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'kategori' => $categoryValue !== '' ? $categoryValue : null,
        ]));

        $filterChips = [
            ['value' => '', 'label' => 'Semua', 'count' => $counts['all']],
            ['value' => 'berita', 'label' => 'Berita', 'count' => $counts['berita']],
            ['value' => 'prestasi', 'label' => 'Prestasi', 'count' => $counts['prestasi']],
        ];
    @endphp

    <div class="mx-auto max-w-[1240px] px-4 py-10 lg:px-6 lg:py-16">
        <div class="flex flex-col gap-6 lg:gap-8">
            <div class="flex flex-col gap-1.5 border-b border-outline-variant pb-5 lg:pb-6">
                <span class="font-label text-label-md text-primary">Kabar &amp; Informasi Resmi</span>
                <h1 class="font-headline text-display-md-mobile text-on-surface lg:text-display-md">Berita &amp; Pengumuman Kampus</h1>
                <p class="max-w-2xl font-body text-body-md text-on-surface-variant lg:text-body-lg">
                    Informasi akademik, prestasi mahasiswa, kerja sama mitra kesehatan, serta pengumuman resmi Akademi Kebidanan Bunda Cendekia.
                </p>
            </div>

            <form method="GET" action="{{ route('news.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:flex-row lg:flex-wrap lg:items-center lg:justify-between lg:gap-4" role="search">
                <div class="relative flex w-full items-center lg:max-w-md lg:flex-1">
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 text-[20px] text-on-surface-variant" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari berita atau pengumuman..."
                        aria-label="Cari berita atau pengumuman"
                        class="w-full rounded-[8px] border border-outline-variant bg-surface py-2.5 pl-10 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                    @if ($category !== '')
                        <input type="hidden" name="kategori" value="{{ $category }}">
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori berita">
                    @foreach ($filterChips as $chip)
                        <a
                            href="{{ $filterUrl($chip['value']) }}"
                            @if ($category === $chip['value']) aria-current="page" @endif
                            @class([
                                'shrink-0 whitespace-nowrap rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2',
                                'bg-primary text-on-primary' => $category === $chip['value'],
                                'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:border-primary hover:text-primary' => $category !== $chip['value'],
                            ])
                        >
                            {{ $chip['label'] }} ({{ $chip['count'] }})
                        </a>
                    @endforeach

                    <a
                        href="{{ route('announcements.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                        class="shrink-0 whitespace-nowrap rounded-full border border-outline-variant bg-surface-container-low px-3.5 py-1.5 font-label text-label-md text-on-surface-variant transition-colors duration-150 hover:border-primary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    >
                        Pengumuman ({{ $counts['announcements'] }})
                    </a>
                </div>
            </form>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
                <div class="flex flex-col gap-5 lg:col-span-8 lg:gap-6">
                    @if ($news->isEmpty())
                        <div class="flex flex-col items-center justify-center gap-3 rounded-lg border border-dashed border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-primary">
                                <x-icon name="search_off" class="text-[24px]" />
                            </div>
                            <h2 class="font-headline text-headline-sm text-on-surface">Berita tidak ditemukan</h2>
                            <p class="max-w-md font-body text-body-md text-on-surface-variant">
                                Coba gunakan kata kunci lain atau ubah filter kategori berita.
                            </p>
                            <a href="{{ route('news.index') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <x-icon name="restart_alt" class="text-[18px]" />
                                <span>Reset Pencarian</span>
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:gap-6">
                            @foreach ($news as $item)
                                <article class="flex h-full flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest transition-colors duration-150 hover:border-primary/50">
                                    @if ($item->image_url)
                                        <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary" tabindex="-1" aria-hidden="true">
                                            <img src="{{ $item->image_url }}" alt="Foto artikel {{ $item->title }}" class="h-44 w-full object-cover">
                                        </a>
                                    @else
                                        <div class="flex h-44 w-full items-center justify-center overflow-hidden bg-primary-container text-on-primary-container" aria-label="Berita tanpa gambar">
                                            <x-icon name="image" class="text-[44px]" />
                                        </div>
                                    @endif

                                    <div class="flex flex-1 flex-col gap-3 p-5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $item->category_badge_class }}">{{ $item->category ?: 'Berita' }}</span>
                                            <span class="font-label text-label-sm text-on-surface-variant">{{ $item->published_at?->translatedFormat('j F Y') }}</span>
                                        </div>

                                        <h2 class="font-headline text-headline-sm text-on-surface">
                                            <a href="{{ route('news.show', $item->slug) }}" class="rounded-sm transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $item->title }}</a>
                                        </h2>

                                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->summary, 150) }}</p>
                                    </div>

                                    <footer class="flex items-center justify-between gap-2 border-t border-outline-variant px-5 py-3.5">
                                        <span class="font-label text-label-sm text-on-surface-variant">{{ $item->author?->name ?? 'Redaksi Kampus' }}</span>
                                        <a href="{{ route('news.show', $item->slug) }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                            <span>Baca Selengkapnya</span>
                                            <x-icon name="arrow_forward" class="text-[18px]" />
                                        </a>
                                    </footer>
                                </article>
                            @endforeach
                        </div>

                        @include('partials.pagination', ['paginator' => $news, 'noun' => 'berita'])
                    @endif
                </div>

                <aside class="flex flex-col gap-5 lg:col-span-4 lg:gap-6">
                    <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 lg:p-6">
                        <div class="flex items-center justify-between gap-2 border-b border-outline-variant pb-3">
                            <h2 class="font-headline text-headline-sm text-on-surface">Pengumuman Resmi</h2>
                            <x-icon name="campaign" class="text-[22px] text-secondary" />
                        </div>

                        @forelse ($announcements as $announcement)
                            <a href="{{ route('announcements.show', $announcement->slug) }}" class="flex flex-col gap-1.5 rounded-[8px] p-2.5 transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $announcement->badge_class }}">{{ $announcement->category }}</span>
                                    <span class="font-label text-label-sm text-on-surface-variant">{{ $announcement->published_at?->translatedFormat('j M Y') }}</span>
                                </div>
                                <h3 class="font-label text-label-lg text-on-surface">{{ $announcement->title }}</h3>
                                <span class="inline-flex items-center gap-1 font-label text-label-sm text-on-surface-variant">
                                    <x-icon name="person" class="text-[14px] text-primary" />
                                    {{ $announcement->author?->name ?? 'Redaksi Kampus' }}
                                </span>
                            </a>
                        @empty
                            <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru.</p>
                        @endforelse

                        <a href="{{ route('announcements.index') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span>Lihat Semua Pengumuman</span>
                            <x-icon name="arrow_forward" class="text-[18px]" />
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
