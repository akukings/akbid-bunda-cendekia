@props(['service'])

@php
    $hasCoordinates = filled($service->latitude) && filled($service->longitude);
    $mapsUrl = $hasCoordinates
        ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($service->latitude.','.$service->longitude)
        : null;
@endphp

<div class="flex flex-col gap-1">
    <span class="text-on-surface">{{ $service->location }}</span>
    @if ($hasCoordinates)
        <a
            href="{{ $mapsUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            x-data="communityAddressLookup(@js($service->latitude), @js($service->longitude), @js($service->location))"
            x-init="init()"
            class="rounded-sm text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            aria-label="Buka alamat koordinat kegiatan di Google Maps"
        >
            <span x-text="address || 'Memuat alamat dari koordinat…'">Alamat pada peta</span>
        </a>
    @endif
</div>
