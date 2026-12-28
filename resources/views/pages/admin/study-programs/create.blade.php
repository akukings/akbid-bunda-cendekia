@extends('layouts.admin')

@section('title', 'Tambah Program Studi — Panel Admin')

@section('mobile_header')
    <div class="flex h-16 items-center justify-between gap-2 px-4">
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <x-icon name="arrow_back" class="text-[20px]" />
            <span>Tambah Program Studi</span>
        </a>
        <span class="font-label text-label-sm text-on-surface-variant">Panel Admin</span>
    </div>
@endsection

@section('content')
    <div class="flex w-full max-w-4xl flex-col gap-4 lg:gap-6">
        <div class="flex flex-col gap-2">
            <a href="{{ route('admin.study-programs.index') }}" class="hidden w-fit items-center gap-1.5 rounded-sm font-label text-label-md text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:inline-flex">
                <x-icon name="arrow_back" class="text-[18px]" />
                <span>Kembali ke Program Studi</span>
            </a>
            <h1 class="font-headline text-headline-md text-on-surface lg:text-headline-lg">Tambah Program Studi</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi profil program studi. Setelah disimpan, Anda dapat menambahkan mata kuliah inti.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.study-programs.store') }}"
            class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            novalidate
        >
            @csrf

            <h2 class="border-b border-outline-variant pb-3 font-headline text-headline-sm text-on-surface">Informasi Umum Program Studi</h2>

            @include('pages.admin.study-programs._profile-fields', ['program' => $program])

            <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-4 lg:flex-row lg:items-center lg:justify-end lg:gap-3 lg:pt-5">
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex w-full items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
                    Batal
                </a>
                <button
                    type="submit"
                    :disabled="submitting"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 lg:w-auto cursor-pointer"
                >
                    <x-icon name="save" class="text-[18px]" />
                    <span x-text="submitting ? 'Menyimpan...' : 'Simpan Program Studi'">Simpan Program Studi</span>
                </button>
            </div>
        </form>
    </div>
@endsection
