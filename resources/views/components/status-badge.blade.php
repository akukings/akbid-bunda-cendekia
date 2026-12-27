@props(['status'])

@php
    $label = match ($status) {
        'ongoing' => 'Berlangsung',
        'done' => 'Selesai',
        default => 'Akan Datang',
    };
    $classes = match ($status) {
        'ongoing' => 'bg-red-100 text-red-800',
        'done' => 'bg-primary-container text-on-primary-container',
        default => 'bg-yellow-100 text-yellow-900',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {$classes}"]) }}>
    {{ $label }}
</span>
