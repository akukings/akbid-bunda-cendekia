@extends('layouts.admin')

@section('title', 'Tambah Kegiatan Pengabdian — Panel Admin')

@section('mobile_header')
    <div class="flex h-16 items-center justify-between gap-2 px-4">
        <a href="{{ route('admin.community-services.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <x-icon name="arrow_back" class="text-[20px]" />
            <span>Tambah Kegiatan</span>
        </a>
        <span class="font-label text-label-sm text-on-surface-variant">Panel Admin</span>
    </div>
@endsection

@section('content')
    <div class="flex w-full max-w-4xl flex-col gap-4 lg:gap-6">
        <div class="flex flex-col gap-2">
            <a href="{{ route('admin.community-services.index') }}" class="hidden w-fit items-center gap-1.5 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:inline-flex">
                <x-icon name="arrow_back" class="text-[18px]" />
                <span>Kembali ke Daftar Pengabdian</span>
            </a>
            <h1 class="font-headline text-headline-md text-on-surface lg:text-headline-lg">Tambah Kegiatan Pengabdian Masyarakat</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi rincian kegiatan agar tampil di portal publik setelah disimpan.
            </p>
        </div>

        @include('pages.admin.community-services._form', [
            'service' => $service,
            'suggestedCode' => $suggestedCode,
            'action' => route('admin.community-services.store'),
        ])
    </div>
@endsection
