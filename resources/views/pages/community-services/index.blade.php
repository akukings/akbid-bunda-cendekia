@extends('layouts.public')

@section('title', 'Daftar Pengabdian Masyarakat — Akademi Kebidanan Bunda Cendekia')
@section('meta_description', 'Arsip dan agenda kegiatan pengabdian masyarakat sivitas akademika Akademi Kebidanan Bunda Cendekia.')

@section('content')
    @php
        $filterUrl = fn (string $statusValue = '') => route('community-services.index', array_filter([
            'q' => $search !== '' ? $search : null,
            'status' => $statusValue !== '' ? $statusValue : null,
        ]));

        $filterChips = [
            ['value' => '', 'label' => 'Semua', 'count' => $counts['all']],
            ['value' => 'upcoming', 'label' => 'Akan Datang', 'count' => $counts['upcoming']],
            ['value' => 'ongoing', 'label' => 'Berlangsung', 'count' => $counts['ongoing']],
            ['value' => 'done', 'label' => 'Selesai', 'count' => $counts['done']],
        ];
    @endphp

    <div class="mx-auto max-w-[1240px] px-4 py-10 lg:px-6 lg:py-16">
        <div class="flex flex-col gap-6 lg:gap-8">
            <div class="flex flex-col gap-1.5 border-b border-outline-variant pb-5 lg:gap-1.5 lg:pb-6">
                <span class="font-label text-label-md text-secondary">Tri Dharma Perguruan Tinggi</span>
                <h1 class="font-headline text-display-md-mobile text-on-surface lg:text-display-md">Daftar Pengabdian Masyarakat</h1>
                <p class="max-w-2xl font-body text-body-md text-on-surface-variant lg:text-body-lg">
                    Arsip dan agenda kegiatan pengabdian sivitas akademika Akademi Kebidanan Bunda Cendekia bersama mitra puskesmas, posyandu, dan desa binaan.
                </p>
            </div>

            <form method="GET" action="{{ route('community-services.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:flex-row lg:flex-wrap lg:items-center lg:justify-between lg:gap-4" role="search">
                <div class="relative flex w-full items-center lg:max-w-md lg:flex-1">
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 text-[20px] text-on-surface-variant" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul kegiatan, lokasi, atau ketua tim..."
                        aria-label="Cari kegiatan pengabdian masyarakat"
                        class="w-full rounded-[8px] border border-outline-variant bg-surface py-2.5 pl-10 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                    @if ($status !== '')
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter status kegiatan">
                    @foreach ($filterChips as $chip)
                        <a
                            href="{{ $filterUrl($chip['value']) }}"
                            @if ($status === $chip['value']) aria-current="page" @endif
                            @class([
                                'shrink-0 whitespace-nowrap rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2',
                                'bg-primary text-on-primary' => $status === $chip['value'],
                                'border border-outline-variant bg-surface-container-low text-on-surface-variant hover:border-primary hover:text-primary' => $status !== $chip['value'],
                            ])
                        >
                            {{ $chip['label'] }} ({{ $chip['count'] }})
                        </a>
                    @endforeach
                </div>
            </form>

            @if ($services->isEmpty())
                <div class="flex flex-col items-center justify-center gap-3 rounded-lg border border-dashed border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-primary">
                        <x-icon name="search_off" class="text-[24px]" />
                    </div>
                    <h2 class="font-headline text-headline-sm text-on-surface">Kegiatan tidak ditemukan</h2>
                    <p class="max-w-md font-body text-body-md text-on-surface-variant">
                        Coba gunakan kata kunci lain atau ubah filter status kegiatan pengabdian.
                    </p>
                    <a href="{{ route('community-services.index') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <x-icon name="restart_alt" class="text-[18px]" />
                        <span>Reset Pencarian</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-3 lg:gap-6">
                    @foreach ($services as $service)
                        <x-community-service-card :service="$service" :show-image="true" />
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $services, 'noun' => 'kegiatan'])
            @endif
        </div>
    </div>
@endsection
