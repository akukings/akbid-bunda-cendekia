@props(['type' => 'success', 'message' => null, 'title' => null])

@php
    $isSuccess = $type === 'success';
    $icon = $isSuccess ? 'check_circle' : 'error';
    $resolvedTitle = $title ?? ($isSuccess ? 'Berhasil' : 'Gagal');
    $iconWrapperClass = $isSuccess
        ? 'bg-success-container text-success'
        : 'bg-error-container text-error';
    $popupTitleId = uniqid('flash-popup-title-');
@endphp

@if ($message)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-cloak
        @keydown.escape.window="show = false"
        x-transition:enter="transition duration-200 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-150 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $popupTitleId }}"
    >
        <div class="absolute inset-0 bg-on-surface/50" @click="show = false" aria-hidden="true"></div>

        <div class="relative z-10 flex w-full max-w-sm flex-col items-center rounded-xl border border-outline-variant bg-surface-container-lowest p-5 text-center shadow-[0_16px_40px_-12px_rgba(27,28,27,0.35)]">
            <span class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full {{ $iconWrapperClass }}">
                <x-icon :name="$icon" class="text-[28px]" />
            </span>

            <h2 id="{{ $popupTitleId }}" class="font-headline text-headline-sm text-on-surface">{{ $resolvedTitle }}</h2>

            <p role="{{ $isSuccess ? 'status' : 'alert' }}" class="mt-1.5 font-body text-body-md text-on-surface-variant">
                {{ $message }}
            </p>

            <button
                type="button"
                @click="show = false"
                class="mt-5 inline-flex w-full items-center justify-center rounded-[8px] bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer"
            >
                Tutup
            </button>
        </div>
    </div>
@endif
