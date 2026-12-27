@props([
    'service',
    'showImage' => false,
])

@php
    $hasImage = $showImage && filled($service->image_url);
    $detailUrl = route('community-services.show', $service->slug);
@endphp

<article {{ $attributes->merge(['class' => 'flex h-full flex-col justify-between overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest transition-colors duration-150 hover:border-primary/50']) }}>
    @if ($showImage && ! filled($service->image_url))
        <div class="flex h-44 w-full items-center justify-center bg-primary-container text-on-primary-container" aria-label="Kegiatan tanpa foto">
            <x-icon name="image" class="text-[44px]" />
        </div>
    @endif

    @if ($hasImage)
        <a href="{{ $detailUrl }}" class="block overflow-hidden bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary" tabindex="-1" aria-hidden="true">
            <img src="{{ $service->image_url }}" alt="Dokumentasi {{ $service->title }}" class="h-44 w-full object-cover">
        </a>

        <div class="flex flex-1 flex-col gap-3 p-5 pb-4">
            <div class="flex items-center justify-between gap-2">
                <x-status-badge :status="$service->status" />
                <span class="font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</span>
            </div>

            <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ $detailUrl }}" class="rounded-sm transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $service->title }}</a>
            </h3>

            <p class="font-body text-body-md text-on-surface-variant">{{ $service->summary }}</p>
        </div>

        <footer class="flex items-center justify-between gap-2 border-t border-outline-variant px-5 py-3.5">
            <span class="font-label text-label-sm text-on-surface-variant">{{ $service->activity_date?->translatedFormat('j F Y') }}</span>
            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span>Lihat Detail</span>
                <x-icon name="arrow_forward" class="text-[18px]" />
            </a>
        </footer>
    @else
        <div class="flex flex-1 flex-col gap-3 p-5">
            <div class="flex items-center justify-between gap-2">
                <x-status-badge :status="$service->status" />
                <span class="font-mono text-mono-sm text-on-surface-variant">{{ $service->code }}</span>
            </div>

            <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ $detailUrl }}" class="rounded-sm transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $service->title }}</a>
            </h3>

            <p class="font-body text-body-md text-on-surface-variant">{{ $service->summary }}</p>

            <div class="flex flex-col gap-1.5 pt-1 font-body text-body-md text-on-surface-variant">
                <div class="flex items-start gap-2">
                    <x-icon name="location_on" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                    <span>{{ $service->location }}</span>
                </div>
                <div class="flex items-start gap-2">
                    <x-icon name="person" class="mt-0.5 shrink-0 text-[18px] text-primary" />
                    <span>{{ $service->person_in_charge }}</span>
                </div>
            </div>
        </div>

        <footer class="mx-5 mb-4 flex items-center justify-between gap-2 border-t border-outline-variant pt-3.5">
            <span class="font-label text-label-sm text-on-surface-variant">{{ $service->activity_date?->translatedFormat('j F Y') }}</span>
            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-lg text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span>Lihat Detail</span>
                <x-icon name="arrow_forward" class="text-[18px]" />
            </a>
        </footer>
    @endif
</article>
