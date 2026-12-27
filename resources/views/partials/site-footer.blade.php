@php
    $profile = $campusProfile ?? null;
    $quickLinks = [
        ['label' => 'Beranda', 'href' => route('home')],
        ['label' => 'Program Studi D-III', 'href' => route('home').'#program-studi'],
        ['label' => 'Pengabdian Masyarakat', 'href' => route('community-services.index')],
        ['label' => 'Berita & Pengumuman', 'href' => route('news.index')],
        ['label' => 'Fasilitas Kampus', 'href' => route('home').'#fasilitas'],
    ];
@endphp

<footer class="border-t border-on-primary/10 bg-primary py-10 text-on-primary lg:py-16">
    <div class="mx-auto max-w-[1240px] px-4 lg:px-6">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
            <div class="flex flex-col gap-4 sm:col-span-2 lg:col-span-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[8px] bg-surface-container-lowest text-primary">
                        <x-icon name="health_and_safety" class="text-[22px]" />
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-headline-sm text-on-primary">Akademi Kebidanan Bunda Cendekia</span>
                        <span class="font-label text-label-sm text-primary-container">Pendidikan Vokasi D-III Kebidanan</span>
                    </span>
                </div>
                <p class="max-w-sm font-body text-body-md text-primary-container">
                    {{ $profile?->address ?? 'Jl. Pendidikan Kesehatan No. 45, Sleman, Daerah Istimewa Yogyakarta 55281' }}
                </p>
            </div>

            <div class="flex flex-col gap-3 lg:col-span-3">
                <h2 class="font-label text-label-lg text-on-primary">Tautan Cepat</h2>
                <ul class="flex flex-col gap-2 font-body text-body-md text-primary-container">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="rounded-sm transition-colors duration-150 hover:text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-col gap-2.5 lg:col-span-4">
                <h2 class="font-label text-label-lg text-on-primary">Hubungi Kami</h2>
                <p class="font-body text-body-md text-primary-container">Telepon: {{ $profile?->phone ?? '(0274) 558-2190' }}</p>
                <p class="font-body text-body-md text-primary-container">Email: {{ $profile?->email ?? 'info@bundacendekia.ac.id' }}</p>
                <p class="font-body text-body-md text-primary-container">{{ $profile?->office_hours ?? 'Senin–Jumat, 08.00–16.00 WIB' }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-2 border-t border-on-primary/20 pt-6 font-label text-label-sm text-primary-container lg:mt-10 lg:flex-row lg:items-center lg:justify-between">
            <span>© {{ date('Y') }} Akademi Kebidanan Bunda Cendekia. Seluruh hak cipta dilindungi.</span>
            <span>Portal Akademik &amp; Pengabdian Masyarakat</span>
        </div>
    </div>
</footer>
