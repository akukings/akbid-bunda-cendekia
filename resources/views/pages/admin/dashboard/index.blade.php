@extends('layouts.admin')

@section('title', 'Dashboard — Panel Admin')

@section('mobile_title', 'Dashboard')

@section('mobile_action')
    <a href="{{ route('admin.community-services.create') }}" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <x-icon name="add" class="text-[16px]" />
        <span>Kegiatan</span>
    </a>
@endsection

@section('content')
    @php
        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $accreditationShort = $accreditation ? \Illuminate\Support\Str::before($accreditation, ' (') : null;
        $facilitySummary = $facilityCount > 0 && $readyFacilities === $facilityCount
            ? 'Semua fasilitas siap pakai'
            : $readyFacilities.' dari '.$facilityCount.' fasilitas siap pakai';
        $serviceSummary = $upcomingServices > 0
            ? $upcomingServices.' kegiatan akan datang'
            : $doneServices.' kegiatan selesai';
    @endphp

    <div class="flex flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Dashboard Portal Akademik</h1>
                <p class="font-body text-body-md text-on-surface-variant">Ringkasan data pengabdian masyarakat, publikasi berita, program studi, dan fasilitas.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Lihat Portal Publik
                </a>
                <a href="{{ route('admin.community-services.create') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <x-icon name="add" class="text-[18px]" />
                    <span>Tambah Kegiatan</span>
                </a>
            </div>
        </div>

        {{-- KPI Cards desktop --}}
        <div class="hidden grid-cols-4 items-stretch gap-6 lg:grid">
            <div class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-variant">Total Pengabdian</span>
                    <x-icon name="volunteer_activism" class="text-[20px] text-primary" />
                </div>
                <p class="font-headline text-display-md tabular-nums text-on-surface">{{ $totalServices }}</p>
                <span @class(['font-label text-label-sm', 'text-success' => $upcomingServices > 0, 'text-on-surface-variant' => $upcomingServices === 0])>{{ $serviceSummary }}</span>
            </div>

            <div class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-variant">Berita &amp; Pengumuman</span>
                    <x-icon name="newspaper" class="text-[20px] text-secondary" />
                </div>
                <p class="font-headline text-display-md tabular-nums text-on-surface">{{ $totalArticles }}</p>
                <span class="font-label text-label-sm text-on-surface-variant">{{ $publishedAnnouncements }} pengumuman aktif</span>
            </div>

            <div class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-variant">Mahasiswa D-III</span>
                    <x-icon name="school" class="text-[20px] text-primary" />
                </div>
                <p class="font-headline text-display-md tabular-nums text-on-surface">{{ $studentCount !== null ? number_format($studentCount, 0, ',', '.') : '—' }}</p>
                <span class="font-label text-label-sm text-on-surface-variant">Akreditasi {{ $accreditationShort ?? 'belum diisi' }}</span>
            </div>

            <div class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-variant">Fasilitas Kampus</span>
                    <x-icon name="apartment" class="text-[20px] text-secondary" />
                </div>
                <p class="font-headline text-display-md tabular-nums text-on-surface">{{ $facilityCount }}</p>
                <span class="font-label text-label-sm text-on-surface-variant">{{ $facilitySummary }}</span>
            </div>
        </div>

        {{-- KPI Cards mobile --}}
        <div class="grid grid-cols-2 gap-2.5 lg:hidden">
            <a href="{{ route('admin.community-services.index') }}" class="flex flex-col gap-1 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="font-label text-label-sm text-on-surface-variant">Pengabdian</span>
                <p class="font-headline text-headline-lg tabular-nums text-primary">{{ $totalServices }}</p>
            </a>
            <a href="{{ route('admin.news.index') }}" class="flex flex-col gap-1 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="font-label text-label-sm text-on-surface-variant">Berita &amp; Info</span>
                <p class="font-headline text-headline-lg tabular-nums text-secondary">{{ $totalArticles }}</p>
            </a>
            <a @if ($isAdmin) href="{{ route('admin.study-programs.index') }}" @endif class="flex flex-col gap-1 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="font-label text-label-sm text-on-surface-variant">Mahasiswa D-III</span>
                <p class="font-headline text-headline-lg tabular-nums text-primary">{{ $studentCount !== null ? number_format($studentCount, 0, ',', '.') : '—' }}</p>
            </a>
            <a @if ($isAdmin) href="{{ route('admin.facilities.index') }}" @endif class="flex flex-col gap-1 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="font-label text-label-sm text-on-surface-variant">Fasilitas</span>
                <p class="font-headline text-headline-lg tabular-nums text-secondary">{{ $facilityCount }}</p>
            </a>
        </div>

        {{-- Ringkasan dua kolom desktop --}}
        <div class="hidden grid-cols-12 items-start gap-6 lg:grid">
            <section class="col-span-7 flex flex-col gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
                    <h2 class="font-headline text-headline-sm text-on-surface">Kegiatan Pengabdian Terbaru</h2>
                    <a href="{{ route('admin.community-services.index') }}" class="rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">Kelola Semua →</a>
                </div>
                <div class="divide-y divide-outline-variant">
                    @forelse ($latestServices as $service)
                        <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <a href="{{ route('admin.community-services.edit', $service) }}" class="block rounded-sm font-label text-label-lg text-on-surface transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $service->title }}</a>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $service->location }} • {{ $service->activity_date?->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-status-badge :status="$service->status" class="shrink-0" />
                        </div>
                    @empty
                        <p class="py-3 font-body text-body-md text-on-surface-variant">Belum ada kegiatan pengabdian.</p>
                    @endforelse
                </div>
            </section>

            <section class="col-span-5 flex flex-col gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
                <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
                    <h2 class="font-headline text-headline-sm text-on-surface">Berita &amp; Info Terkini</h2>
                    <a href="{{ route('admin.news.index') }}" class="rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">Kelola →</a>
                </div>
                <div class="divide-y divide-outline-variant">
                    @forelse ($latestArticles as $article)
                        <div class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0">
                            <span class="font-label text-label-sm {{ $article['label_class'] }}">{{ $article['label'] }} • {{ $article['published_at']?->translatedFormat('d M Y') }}</span>
                            <p class="font-label text-label-lg text-on-surface">{{ $article['title'] }}</p>
                        </div>
                    @empty
                        <p class="py-3 font-body text-body-md text-on-surface-variant">Belum ada berita atau pengumuman.</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Pengabdian terbaru mobile --}}
        <section class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:hidden">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-headline text-headline-sm text-on-surface">Pengabdian Terbaru</h2>
                <a href="{{ route('admin.community-services.index') }}" class="rounded-sm font-label text-label-md text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">Semua</a>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($latestServices as $service)
                    <a href="{{ route('admin.community-services.edit', $service) }}" class="flex flex-col gap-1 py-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</span>
                            <x-status-badge :status="$service->status" />
                        </div>
                        <p class="font-label text-label-lg text-on-surface">{{ $service->title }}</p>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $service->location }} • {{ $service->activity_date?->translatedFormat('d M Y') }}</p>
                    </a>
                @empty
                    <p class="py-2.5 font-body text-body-md text-on-surface-variant">Belum ada kegiatan pengabdian.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
