@extends('layouts.public')

@section('title', 'Beranda — Akademi Kebidanan Bunda Cendekia')

@section('content')
    @php
        $program = $studyPrograms->first();
        $facilityMeta = [
            1 => [
                'icon' => 'menu_book',
                'icon_bg' => 'bg-primary-container text-on-primary-container',
                'note' => 'Buka Senin–Sabtu, 08.00–17.00 WIB',
                'note_class' => 'text-primary',
            ],
            2 => [
                'icon' => 'local_hospital',
                'icon_bg' => 'bg-secondary-container text-on-secondary-container',
                'note' => 'Layanan ANC, Imunisasi & Konseling',
                'note_class' => 'text-secondary',
            ],
        ];
    @endphp

    {{-- Hero --}}
    <section class="border-b border-outline-variant bg-surface-container-low py-10 lg:py-16">
        <div class="mx-auto grid max-w-[1240px] grid-cols-1 items-center gap-8 px-4 lg:grid-cols-12 lg:gap-8 lg:px-6">
            <div class="flex flex-col gap-4 lg:col-span-6 lg:gap-6">
                <div>
                    <span class="inline-flex items-center rounded-full bg-secondary-container px-3 py-1 font-label text-label-sm text-on-secondary-container">
                        {{ $profile->hero_badge ?: 'Terakreditasi Baik Sekali • PMB 2026/2027' }}
                    </span>
                </div>

                <h1 class="font-headline text-display-lg-mobile text-on-surface text-balance lg:text-display-lg">
                    {{ $profile->hero_title ?: 'Mencetak Bidan Profesional, Hangat, dan Berintegritas' }}
                </h1>

                <p class="font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">
                    {{ $profile->hero_description ?: 'Akademi Kebidanan Bunda Cendekia menghadirkan pendidikan vokasi D-III Kebidanan berbasis praktik klinis modern dan pengabdian nyata bagi kesehatan ibu dan anak di Indonesia.' }}
                </p>

                <div class="flex flex-col gap-2 pt-1 lg:flex-row lg:flex-wrap lg:items-center lg:gap-4 lg:pt-2">
                    <a href="#program-studi" class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
                        Jelajahi Program D-III
                    </a>
                    <a href="{{ route('community-services.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
                        Lihat Pengabdian Masyarakat
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest lg:rounded-xl">
                    <img
                        src="{{ $profile->hero_image_url }}"
                        alt="{{ $profile->hero_title ?: 'Kegiatan Akademi Kebidanan Bunda Cendekia' }}"
                        class="aspect-video w-full object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    <section class="py-10 lg:py-16">
        <div class="mx-auto max-w-[1240px] px-4 lg:px-6">
            <div class="grid grid-cols-1 items-center gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:grid-cols-12 lg:gap-8 lg:rounded-xl lg:p-8">
                <div class="flex items-center gap-4 lg:col-span-4 lg:block">
                    <img
                        src="{{ $profile->director_photo_url }}"
                        alt="{{ $profile->director_name }}, {{ $profile->director_role }}"
                        class="h-24 w-20 shrink-0 rounded-[8px] border border-outline-variant bg-surface-container object-cover object-top lg:h-[340px] lg:w-full lg:rounded-lg"
                    >
                    <div class="flex flex-col gap-1 lg:hidden">
                        <span class="font-label text-label-md text-secondary">{{ $profile->greeting_label }}</span>
                        <h2 class="font-headline text-headline-sm text-on-surface">{{ $profile->director_name }}</h2>
                    </div>
                </div>

                <div class="flex flex-col gap-3 lg:col-span-8 lg:gap-4">
                    <span class="hidden font-label text-label-md text-secondary lg:inline">{{ $profile->greeting_label }}</span>
                    <h2 class="hidden font-headline text-headline-lg text-on-surface text-balance lg:block">
                        {{ $profile->greeting_title }}
                    </h2>
                    <p class="font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">
                        “{{ $profile->greeting }}”
                    </p>
                    @if (filled($profile->greeting_extra))
                        <p class="hidden font-body text-body-md text-on-surface-variant text-pretty lg:block">
                            {{ $profile->greeting_extra }}
                        </p>
                    @endif
                    <div class="hidden border-t border-outline-variant pt-4 lg:block">
                        <p class="font-headline text-headline-sm text-on-surface">{{ $profile->director_name }}</p>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $profile->director_role }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="scroll-mt-24 border-y border-outline-variant bg-surface-container-low py-10 lg:py-16">
        <div class="mx-auto grid max-w-[1240px] grid-cols-1 gap-8 px-4 lg:grid-cols-12 lg:gap-8 lg:px-6">
            <div class="flex flex-col gap-5 lg:col-span-8 lg:gap-6">
                <div class="flex items-end justify-between gap-3">
                    <div class="flex flex-col gap-1 lg:gap-1.5">
                        <span class="hidden font-label text-label-md text-primary lg:inline">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-md text-on-surface lg:text-headline-lg">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:text-label-lg">
                        <span class="lg:hidden">Semua</span>
                        <span class="hidden lg:inline">Semua Berita</span>
                        <x-icon name="arrow_forward" class="hidden text-[18px] lg:inline" />
                    </a>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-2 lg:gap-6">
                    @forelse ($news as $item)
                        <article class="relative flex h-full flex-col justify-between gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 transition-colors duration-150 hover:border-primary lg:gap-4 lg:p-6">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="Foto artikel {{ $item->title }}" class="h-40 w-full rounded-[8px] object-cover lg:h-44">
                            @else
                                <div class="flex h-40 w-full items-center justify-center overflow-hidden rounded-[8px] bg-primary-container text-on-primary-container lg:h-44" aria-label="Berita tanpa gambar">
                                    <x-icon name="image" class="text-[44px]" />
                                </div>
                            @endif
                            <div class="flex flex-col gap-2 lg:gap-3">
                                <div class="flex flex-col gap-1">
                                    <span class="font-label text-label-sm text-on-surface-variant">{{ $item->published_at?->translatedFormat('j F Y') }}</span>
                                    <h3 class="font-headline text-headline-sm text-on-surface">
                                        <a href="{{ route('news.show', $item->slug) }}" class="rounded-sm after:absolute after:inset-0 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $item->title }}</a>
                                    </h3>
                                </div>
                                <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->summary, 130) }}</p>
                            </div>
                            <a href="{{ route('news.show', $item->slug) }}" class="relative z-10 inline-flex items-center gap-1 self-start rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <span>Baca selengkapnya</span>
                                <x-icon name="chevron_right" class="text-[16px]" />
                            </a>
                        </article>
                    @empty
                        <p class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 font-body text-body-md text-on-surface-variant">
                            Belum ada berita yang dipublikasikan.
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-4 lg:gap-6">
                <div class="flex items-end justify-between gap-3">
                    <div class="flex flex-col gap-1 lg:gap-1.5">
                        <span class="hidden font-label text-label-md text-secondary lg:inline">Papan Informasi</span>
                        <h2 class="font-headline text-headline-md text-on-surface lg:text-headline-lg">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:text-label-lg">
                        <span class="lg:hidden">Semua</span>
                        <span class="hidden lg:inline">Semua Pengumuman</span>
                        <x-icon name="arrow_forward" class="hidden text-[18px] lg:inline" />
                    </a>
                </div>

                <div class="divide-y divide-outline-variant overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('announcements.show', $announcement->slug) }}" class="flex flex-col gap-1.5 p-4 transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $announcement->badge_class }}">
                                    {{ $announcement->category }}
                                </span>
                                <span class="font-label text-label-sm text-on-surface-variant">{{ $announcement->published_at?->translatedFormat('j M Y') }}</span>
                            </div>
                            <h3 class="font-label text-label-lg text-on-surface">{{ $announcement->title }}</h3>
                            <span class="inline-flex items-center gap-1 font-label text-label-sm text-on-surface-variant">
                                <x-icon name="person" class="text-[14px] text-primary" />
                                {{ $announcement->author?->name ?? 'Redaksi Kampus' }}
                            </span>
                        </a>
                    @empty
                        <p class="p-4 font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Kegiatan Pengabdian Masyarakat --}}
    <section id="pengabdian" class="scroll-mt-24 py-10 lg:py-16">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 lg:gap-8 lg:px-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-6">
                <div class="flex flex-col gap-1 lg:gap-1.5">
                    <span class="font-label text-label-md text-secondary">Tri Dharma Perguruan Tinggi</span>
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-headline text-display-md-mobile text-on-surface lg:text-display-md">Kegiatan Pengabdian Masyarakat</h2>
                        <a href="{{ route('community-services.index') }}" class="shrink-0 pt-1 font-label text-label-md text-primary hover:underline lg:hidden">Lihat Semua</a>
                    </div>
                    <p class="max-w-2xl font-body text-body-md text-on-surface-variant lg:text-body-lg">
                        Program pendampingan kesehatan ibu, bayi, dan remaja yang dilaksanakan dosen bersama mahasiswa di wilayah binaan.
                    </p>
                </div>
                <a href="{{ route('community-services.index') }}" class="hidden shrink-0 items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:inline-flex">
                    <span>Lihat Semua Pengabdian</span>
                    <x-icon name="arrow_forward" class="text-[18px]" />
                </a>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-3 lg:gap-6">
                @forelse ($communityServices as $service)
                    <x-community-service-card :service="$service" :show-image="true" />
                @empty
                    <p class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 font-body text-body-md text-on-surface-variant lg:col-span-3">
                        Belum ada kegiatan pengabdian yang dipublikasikan.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Visi-Misi & Program Studi --}}
    <section class="border-y border-outline-variant bg-surface-container-low py-10 lg:py-16">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 lg:gap-8 lg:px-6">
            <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-12 lg:gap-8">
                <div class="flex flex-col gap-3 rounded-lg bg-primary p-5 text-on-primary lg:col-span-5 lg:gap-4 lg:rounded-xl lg:p-8">
                    <span class="font-label text-label-md text-primary-container">Visi Institusi</span>
                    <h2 class="font-headline text-headline-md text-on-primary text-balance lg:text-headline-lg">{{ $profile->vision }}</h2>
                    @if (filled($profile->vision_summary))
                        <p class="font-body text-body-md text-primary-container">
                            {{ $profile->vision_summary }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-5 lg:col-span-7 lg:gap-4 lg:rounded-xl lg:p-8">
                    <span class="font-label text-label-md text-secondary">Misi Akademi</span>
                    <h3 class="font-headline text-headline-md text-on-surface">{{ $profile->mission_title }}</h3>
                    <ul class="flex flex-col gap-3 lg:gap-4">
                        @foreach ($profile->mission_items as $mission)
                            <li class="flex items-start gap-3">
                                <x-icon name="check_circle" class="mt-0.5 shrink-0 text-[20px] text-primary" />
                                <span class="font-body text-body-md text-on-surface-variant">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @php
                $programStats = [
                    ['value' => $program?->stat_1_value ?: '6 Sem', 'label' => $program?->stat_1_label ?: 'Masa Studi Efektif', 'value_class' => 'text-primary'],
                    ['value' => $program?->stat_2_value ?: '60%', 'label' => $program?->stat_2_label ?: 'Porsi Praktik Klinik', 'value_class' => 'text-secondary'],
                    ['value' => $program?->stat_3_value ?: '98,4%', 'label' => $program?->stat_3_label ?: 'Kelulusan UKOM', 'value_class' => 'text-primary'],
                    ['value' => $program?->stat_4_value ?: '24+', 'label' => $program?->stat_4_label ?: 'Mitra RS & Puskesmas', 'value_class' => 'text-secondary'],
                ];
            @endphp
            <div id="program-studi" class="scroll-mt-24 grid grid-cols-1 items-center gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-5 lg:grid-cols-12 lg:gap-8 lg:rounded-xl lg:p-8">
                <div class="flex flex-col gap-3 lg:col-span-7 lg:gap-4">
                    <span class="font-label text-label-md text-primary">{{ $program?->program_label ?: 'Program Unggulan' }}</span>
                    <h2 class="font-headline text-display-md-mobile text-on-surface lg:text-display-md">
                        {{ $program?->name ?? 'Program Studi D-III Kebidanan' }}
                    </h2>
                    <p class="font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">
                        {{ $program?->description ?? 'Ditempuh dalam 6 semester (112 SKS) dengan proporsi 60% praktik laboratorium dan klinik serta 40% pendalaman teori. Lulusan menyandang gelar Ahli Madya Kebidanan (A.Md.Keb.) dan siap mengikuti Uji Kompetensi Nasional.' }}
                    </p>

                    @if ($program?->accreditation || $program?->head_name || $program?->study_load)
                        <div class="flex flex-col gap-1 rounded-lg border border-outline-variant bg-surface-container-low p-3 lg:p-4">
                            @if ($program->accreditation)
                                <p class="font-label text-label-md text-primary">{{ $program->accreditation }}</p>
                            @endif
                            @if ($program->head_name || $program->study_load)
                                <p class="font-body text-body-md text-on-surface-variant">
                                    @if ($program->head_name)
                                        {{ $program->head_label ?: 'Ketua Program Studi' }}: <span class="font-label text-on-surface">{{ $program->head_name }}</span>
                                    @endif
                                    <br>
                                    @if ($program->head_name && $program->study_load)
                                        <span aria-hidden="true"> • </span>
                                    @endif
                                    @if ($program->study_load)
                                        {{ $program->study_load }}
                                    @endif
                                </p>
                            @endif
                        </div>
                    @endif

                    @if ($program && $program->courses->isNotEmpty())
                        <div>
                            <h3 class="mb-2 font-label text-label-md text-on-surface">{{ $program->courses_title ?: 'Mata Kuliah Inti' }}</h3>
                            <ul class="flex flex-col divide-y divide-outline-variant rounded-lg border border-outline-variant bg-surface-container-lowest">
                                @foreach ($program->courses as $course)
                                    <li class="flex flex-col gap-0.5 px-3.5 py-2.5 lg:flex-row lg:items-center lg:gap-3">
                                        <span class="font-mono text-mono-sm text-primary lg:w-20 lg:shrink-0">{{ $course->code }}</span>
                                        <span class="flex-1 font-label text-label-md text-on-surface">{{ $course->name }}</span>
                                        <span class="font-mono text-mono-sm text-on-surface-variant">Semester {{ $course->semester }} • {{ $course->credit_label }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2.5 lg:col-span-5 lg:gap-4">
                    @foreach ($programStats as $stat)
                        <div class="rounded-[8px] border border-outline-variant bg-surface-container-low p-3 lg:rounded-lg lg:p-4">
                            <p class="font-headline text-headline-sm {{ $stat['value_class'] }} tabular-nums lg:text-headline-lg">{{ $stat['value'] }}</p>
                            <p class="font-label text-label-sm text-on-surface-variant lg:font-body lg:text-body-md">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="scroll-mt-24 py-10 lg:py-16">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 lg:gap-8 lg:px-6">
            <div class="flex flex-col gap-1 lg:gap-1.5">
                <span class="hidden font-label text-label-md text-primary lg:inline">Sarana Pembelajaran</span>
                <h2 class="font-headline text-display-md-mobile text-on-surface lg:text-display-md">Fasilitas Kampus</h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-3 lg:gap-6">
                @forelse ($facilities as $facility)
                    @if ($facility->image_url)
                        <article class="flex h-full flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
                            <img
                                src="{{ $facility->image_url }}"
                                alt="{{ $facility->name }} Akademi Kebidanan Bunda Cendekia"
                                class="h-40 w-full object-cover lg:h-48"
                            >
                            <div class="flex flex-col gap-1.5 p-4 lg:p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-mono-sm text-primary">{{ $facility->code_label }}</span>
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $facility->status_badge_class }}">{{ $facility->status_label }}</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                                @if ($facility->capacity !== null)
                                    <span class="font-label text-label-md text-on-surface-variant tabular-nums">Kapasitas: {{ $facility->capacity }} Mahasiswa</span>
                                @endif
                            </div>
                        </article>
                    @else
                        @php
                            $meta = $facilityMeta[$loop->index] ?? [
                                'icon' => 'apartment',
                                'icon_bg' => 'bg-primary-container text-on-primary-container',
                                'note' => 'Fasilitas Pendukung Pembelajaran',
                                'note_class' => 'text-primary',
                            ];
                        @endphp
                        <article class="flex h-full flex-col justify-between gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:p-6">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg {{ $meta['icon_bg'] }}">
                                        <x-icon :name="$meta['icon']" class="text-[24px]" />
                                    </div>
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $facility->status_badge_class }}">{{ $facility->status_label }}</span>
                                </div>
                                <span class="font-mono text-mono-sm text-primary">{{ $facility->code_label }}</span>
                                <h3 class="font-headline text-headline-sm text-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                                @if ($facility->capacity !== null)
                                    <span class="font-label text-label-md text-on-surface-variant tabular-nums">Kapasitas: {{ $facility->capacity }} Mahasiswa</span>
                                @endif
                            </div>
                            <span class="font-label text-label-md {{ $meta['note_class'] }}">{{ $meta['note'] }}</span>
                        </article>
                    @endif
                @empty
                    <p class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 font-body text-body-md text-on-surface-variant lg:col-span-3">
                        Data fasilitas kampus belum tersedia.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
