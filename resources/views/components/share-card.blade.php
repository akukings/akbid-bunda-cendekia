@props([
    'title',
    'description',
    'buttonLabel',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4']) }}>
    <h3 class="font-headline text-headline-sm text-on-surface">{{ $title }}</h3>
    <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
    <div class="pt-1">
        <button
            type="button"
            x-data="{ copied: false, async share() { if (await window.sharePage()) { this.copied = true; setTimeout(() => this.copied = false, 2200); } } }"
            @click="share()"
            class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer"
        >
            <x-icon name="share" x-show="!copied" class="text-[18px]" />
            <x-icon name="check" x-show="copied" x-cloak class="text-[18px]" />
            <span x-text="copied ? 'Tautan Disalin' : '{{ $buttonLabel }}'">{{ $buttonLabel }}</span>
        </button>
    </div>
</div>
