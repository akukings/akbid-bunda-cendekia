@extends('layouts.public')

@section('title', $service->title.' — Pengabdian Masyarakat — Akademi Kebidanan Bunda Cendekia')
@section('meta_description', \Illuminate\Support\Str::limit($service->summary, 155))

@section('mobile_header')
    <header class="sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest lg:hidden">
        <div class="flex h-16 items-center justify-between gap-2 px-4">
            <a href="{{ route('community-services.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <x-icon name="arrow_back" class="text-[20px]" />
                <span>Detail Pengabdian</span>
            </a>
            <span class="font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</span>
        </div>
    </header>
@endsection

@section('content')
    @php
        $paragraphs = $service->descriptionParagraphs();
        $points = $service->descriptionPoints();
    @endphp

    <div class="mx-auto max-w-[1240px] px-4 py-10 lg:px-6 lg:py-16">
        <div class="flex flex-col gap-6 lg:gap-8">
            <div class="hidden items-center justify-between gap-4 lg:flex">
                <a href="{{ route('community-services.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="arrow_back" class="text-[18px]" />
                    <span>Kembali ke Daftar Pengabdian</span>
                </a>
                <span class="font-mono text-mono-sm text-on-surface-variant">Kode Kegiatan: {{ $service->code }}</span>
            </div>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
                <article class="flex flex-col gap-5 lg:col-span-8 lg:gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$service->status" />
                            @if ($service->category)
                                <span class="inline-flex items-center rounded-full bg-secondary-container px-3 py-1 font-label text-label-sm text-on-secondary-container">
                                    {{ $service->category }}
                                </span>
                            @endif
                        </div>
                        <h1 class="font-headline text-display-md-mobile text-on-surface text-balance lg:text-display-md">
                            {{ $service->title }}
                        </h1>
                    </div>

                    @if ($service->image_url)
                        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest lg:rounded-xl">
                            <img
                                src="{{ $service->image_url }}"
                                alt="Dokumentasi kegiatan {{ $service->title }}"
                                class="aspect-video w-full object-cover"
                            >
                        </div>
                    @endif

                    {{-- Ringkasan info untuk mobile --}}
                    <div class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:hidden">
                        <div class="flex items-start gap-2.5">
                            <x-icon name="calendar_today" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                            <div>
                                <p class="font-label text-label-sm text-on-surface-variant">Tanggal</p>
                                <p class="font-label text-label-md text-on-surface">{{ $service->activity_date?->translatedFormat('j F Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <x-icon name="location_on" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                            <div>
                                <p class="font-label text-label-sm text-on-surface-variant">Lokasi</p>
                                <div class="font-label text-label-md"><x-community-service-address :service="$service" /></div>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <x-icon name="person" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                            <div>
                                <p class="font-label text-label-sm text-on-surface-variant">Ketua Tim</p>
                                <p class="font-label text-label-md text-on-surface">{{ $service->person_in_charge }}</p>
                            </div>
                        </div>
                        @if ($service->contact_phone)
                            <div class="flex items-start gap-2.5">
                                <x-icon name="chat" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Nomor Kontak</p>
                                    @if ($service->whatsapp_url)
                                        <a href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener" class="font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $service->contact_phone }}</a>
                                    @else
                                        <p class="font-label text-label-md text-on-surface">{{ $service->contact_phone }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if ($service->partner)
                            <div class="flex items-start gap-2.5">
                                <x-icon name="handshake" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Mitra Sasaran</p>
                                    <p class="font-label text-label-md text-on-surface">{{ $service->partner }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8">
                        <div class="flex flex-col gap-2.5 lg:gap-3">
                            <h2 class="font-headline text-headline-sm text-on-surface lg:text-headline-md">Latar Belakang &amp; Tujuan</h2>

                            @forelse ($paragraphs as $paragraph)
                                <p class="font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">{{ $paragraph }}</p>
                            @empty
                                <p class="whitespace-pre-line font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">{{ $service->description }}</p>
                            @endforelse
                        </div>

                        @if (count($points) > 0)
                            <div class="flex flex-col gap-3 border-t border-outline-variant pt-4 lg:gap-4 lg:pt-5">
                                <h2 class="font-headline text-headline-sm text-on-surface lg:text-headline-md">Rangkaian Kegiatan</h2>
                                <ul class="flex flex-col gap-2.5 font-body text-body-md text-on-surface-variant lg:gap-3">
                                    @foreach ($points as $point)
                                        <li class="flex items-start gap-2.5 lg:gap-3">
                                            <x-icon name="check_circle" class="mt-0.5 shrink-0 text-[18px] text-primary lg:text-[20px]" />
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    {{-- Kartu bagikan khusus mobile: tepat di bawah isi artikel --}}
                    <x-share-card
                        title="Kolaborasi &amp; Publikasi"
                        description="Bagikan informasi kegiatan ini kepada keluarga, rekan mahasiswa, atau mitra kampus."
                        button-label="Bagikan Informasi"
                        class="lg:hidden"
                    />
                </article>

                <aside class="hidden flex-col gap-5 lg:col-span-4 lg:flex lg:gap-6">
                    <div class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-container-lowest p-6">
                        <h2 class="border-b border-outline-variant pb-3 font-headline text-headline-sm text-on-surface">Informasi Pelaksanaan</h2>

                        <div class="flex flex-col gap-4 font-body text-body-md">
                            <div class="flex items-start gap-3">
                                <x-icon name="calendar_today" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Tanggal Pelaksanaan</p>
                                    <p class="font-label text-label-lg text-on-surface">{{ $service->activity_date?->translatedFormat('j F Y') }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <x-icon name="location_on" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Lokasi</p>
                                    <div class="font-label text-label-lg"><x-community-service-address :service="$service" /></div>
                                </div>
                            </div>

                            @if ($service->partner)
                                <div class="flex items-start gap-3">
                                    <x-icon name="handshake" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                    <div>
                                        <p class="font-label text-label-sm text-on-surface-variant">Mitra Sasaran</p>
                                        <p class="font-label text-label-lg text-on-surface">{{ $service->partner }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-start gap-3">
                                <x-icon name="person" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Ketua Tim Pelaksana</p>
                                    <p class="font-label text-label-lg text-on-surface">{{ $service->person_in_charge }}</p>
                                </div>
                            </div>

                            @if ($service->contact_phone)
                                <div class="flex items-start gap-3">
                                    <x-icon name="chat" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                    <div>
                                        <p class="font-label text-label-sm text-on-surface-variant">Nomor Kontak</p>
                                        @if ($service->whatsapp_url)
                                            <a href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener" aria-label="Hubungi {{ $service->contact_phone }} melalui WhatsApp" class="inline-flex items-center gap-1.5 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                                <span>{{ $service->contact_phone }}</span>
                                                <x-icon name="chat" class="text-[16px]" />
                                            </a>
                                        @else
                                            <p class="font-label text-label-lg text-on-surface">{{ $service->contact_phone }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-start gap-3">
                                <x-icon name="schedule" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                <div>
                                    <p class="font-label text-label-sm text-on-surface-variant">Status Pelaksanaan</p>
                                    <div class="pt-1">
                                        <x-status-badge :status="$service->status" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 rounded-xl border border-outline-variant bg-surface-container-low p-6">
                        <h3 class="font-headline text-headline-sm text-on-surface">Kolaborasi &amp; Publikasi</h3>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Bagikan informasi kegiatan ini kepada keluarga, rekan mahasiswa, atau mitra kampus.
                        </p>
                        <div class="pt-2">
                            <button
                                type="button"
                                x-data="{ copied: false, async share() { if (await window.sharePage()) { this.copied = true; setTimeout(() => this.copied = false, 2200); } } }"
                                @click="share()"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer"
                            >
                                <x-icon name="share" x-show="!copied" class="text-[18px]" />
                                <x-icon name="check" x-show="copied" x-cloak class="text-[18px]" />
                                <span x-text="copied ? 'Tautan Disalin' : 'Bagikan Informasi'">Bagikan Informasi</span>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
