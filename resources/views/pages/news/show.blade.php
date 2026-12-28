@extends('layouts.public')

@section('title', $news->title.' - Berita - Akademi Kebidanan Bunda Cendekia')
@section('meta_description', \Illuminate\Support\Str::limit($news->summary, 155))

@section('mobile_header')
    <header class="sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest lg:hidden">
        <div class="flex h-16 items-center justify-between gap-2 px-4">
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <x-icon name="arrow_back" class="text-[20px]" />
                <span>Berita Kampus</span>
            </a>
            <span class="font-label text-label-sm text-on-surface-variant">Detail Berita</span>
        </div>
    </header>
@endsection

@section('content')
    @php
        $paragraphs = $news->bodyParagraphs();
        $points = $news->bodyPoints();
    @endphp

    <div class="mx-auto max-w-[1240px] px-4 py-10 lg:px-6 lg:py-16">
        <div class="flex flex-col gap-6 lg:gap-8">
            <div class="hidden items-center justify-between gap-4 lg:flex">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="arrow_back" class="text-[18px]" />
                    <span>Kembali ke Berita &amp; Pengumuman</span>
                </a>
                <span class="font-label text-label-md text-on-surface-variant">{{ $news->published_at?->translatedFormat('j F Y') }}</span>
            </div>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
                <article class="flex flex-col gap-5 lg:col-span-8 lg:gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $news->category_badge_class }}">{{ $news->category ?: 'Berita' }}</span>
                            <span class="font-label text-label-sm text-on-surface-variant">{{ $news->published_at?->translatedFormat('j F Y') }}</span>
                        </div>
                        <h1 class="font-headline text-display-md-mobile text-on-surface text-balance lg:text-display-md">
                            {{ $news->title }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-2 font-body text-body-md text-on-surface-variant">
                            <x-icon name="person" class="text-[18px] text-primary" />
                            <span>{{ $news->author?->name ?? 'Redaksi Kampus' }}</span>
                        </div>
                    </div>

                    @if ($news->image_url)
                        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest lg:rounded-xl">
                            <img
                                src="{{ $news->image_url }}"
                                alt="Foto artikel {{ $news->title }}"
                                class="aspect-video w-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8">
                        @include('partials.article-body', [
                            'paragraphs' => $paragraphs,
                            'points' => $points,
                            'pointsTitle' => 'Rincian Informasi',
                            'fallback' => $news->body,
                        ])
                    </div>

                    {{-- Kartu bagikan khusus mobile: tepat di bawah isi artikel --}}
                    <x-share-card
                        title="Bagikan Berita"
                        description="Bagikan berita ini kepada keluarga, rekan mahasiswa, atau mitra kampus."
                        button-label="Bagikan Berita"
                        class="lg:hidden"
                    />
                </article>

                <aside class="flex flex-col gap-5 lg:col-span-4 lg:gap-6">
                    <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 lg:p-6">
                        <h2 class="border-b border-outline-variant pb-3 font-headline text-headline-sm text-on-surface">Berita Lainnya</h2>

                        @forelse ($relatedNews as $related)
                            <a href="{{ route('news.show', $related->slug) }}" class="flex flex-col gap-1 rounded-[8px] p-2.5 transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <span class="font-label text-label-sm text-on-surface-variant">{{ $related->published_at?->translatedFormat('j F Y') }}</span>
                                <span class="font-label text-label-lg text-on-surface">{{ $related->title }}</span>
                            </a>
                        @empty
                            <p class="font-body text-body-md text-on-surface-variant">Belum ada berita lainnya.</p>
                        @endforelse
                    </div>

                    <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-5 lg:p-6">
                        <h2 class="border-b border-outline-variant pb-3 font-headline text-headline-sm text-on-surface">Pengumuman Terbaru</h2>

                        @forelse ($announcements as $announcement)
                            <a href="{{ route('announcements.show', $announcement->slug) }}" class="flex flex-col gap-1.5 rounded-[8px] p-2.5 transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $announcement->badge_class }}">{{ $announcement->category }}</span>
                                    <span class="font-label text-label-sm text-on-surface-variant">{{ $announcement->published_at?->translatedFormat('j M Y') }}</span>
                                </div>
                                <span class="font-label text-label-md text-on-surface">{{ $announcement->title }}</span>
                                <span class="inline-flex items-center gap-1 font-label text-label-sm text-on-surface-variant">
                                    <x-icon name="person" class="text-[14px] text-primary" />
                                    {{ $announcement->author?->name ?? 'Redaksi Kampus' }}
                                </span>
                            </a>
                        @empty
                            <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru.</p>
                        @endforelse
                    </div>

                    <div class="hidden flex-col gap-3 rounded-xl border border-outline-variant bg-surface-container-low p-5 lg:flex lg:p-6">
                        <h3 class="font-headline text-headline-sm text-on-surface">Bagikan Berita</h3>
                        <p class="font-body text-body-md text-on-surface-variant">Bagikan berita ini kepada keluarga, rekan mahasiswa, atau mitra kampus.</p>
                        <div class="pt-1">
                            <button
                                type="button"
                                x-data="{ copied: false, async share() { if (await window.sharePage()) { this.copied = true; setTimeout(() => this.copied = false, 2200); } } }"
                                @click="share()"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer"
                            >
                                <x-icon name="share" x-show="!copied" class="text-[18px]" />
                                <x-icon name="check" x-show="copied" x-cloak class="text-[18px]" />
                                <span x-text="copied ? 'Tautan Disalin' : 'Bagikan Berita'">Bagikan Berita</span>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
