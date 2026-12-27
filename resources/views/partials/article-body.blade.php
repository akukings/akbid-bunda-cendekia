@php
    $paragraphs = $paragraphs ?? [];
    $points = $points ?? [];
    $pointsTitle = $pointsTitle ?? 'Rincian Informasi';
    $fallback = $fallback ?? '';
@endphp

<div class="flex flex-col gap-2.5 lg:gap-3">
    @forelse ($paragraphs as $paragraph)
        <p class="whitespace-pre-line font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">{{ $paragraph }}</p>
    @empty
        <p class="whitespace-pre-line font-body text-body-md text-on-surface-variant text-pretty lg:text-body-lg">{{ $fallback }}</p>
    @endforelse
</div>

@if (count($points) > 0)
    <div class="flex flex-col gap-3 border-t border-outline-variant pt-4 lg:gap-4 lg:pt-5">
        <h2 class="font-headline text-headline-sm text-on-surface lg:text-headline-md">{{ $pointsTitle }}</h2>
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
