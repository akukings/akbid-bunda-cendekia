@extends('layouts.admin')

@section('title', 'Kelola Profil Kampus — Panel Admin')

@section('mobile_title', 'Profil Kampus')

@section('content')
    @php
        $inputBase = 'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
        $labelClass = 'font-label text-label-md text-on-surface';
    @endphp

    <div class="flex w-full max-w-4xl flex-col gap-4 lg:gap-6">
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola Profil Kampus</h1>
                <p class="font-body text-body-md text-on-surface-variant">Perbarui sambutan direktur, visi, misi, dan informasi kontak resmi kampus untuk portal publik.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer">
                    Lihat Halaman Publik
                </a>
                <button type="submit" form="campus-profile-form" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer">
                    <x-icon name="save" class="text-[18px]" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>

        {{-- Header mobile --}}
        <div class="flex items-center justify-between gap-3 lg:hidden">
            <h1 class="font-headline text-headline-md text-on-surface">Profil Kampus</h1>
            <span class="font-label text-label-sm text-on-surface-variant">Portal Publik</span>
        </div>

        <form
            id="campus-profile-form"
            method="POST"
            action="{{ route('admin.campus-profile.update') }}"
            enctype="multipart/form-data"
            class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            novalidate
        >
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-2.5 rounded-[8px] border border-error/20 bg-error-container p-3.5 text-on-error-container">
                    <x-icon name="error" class="mt-0.5 shrink-0 text-[20px]" />
                    <div class="flex flex-col gap-1 font-body text-body-md">
                        <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Hero Beranda --}}
            <div class="flex flex-col gap-4 border-b border-outline-variant pb-5 lg:pb-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-on-surface">Hero Beranda</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Atur badge, judul, deskripsi dan foto utama yang tampil paling atas di halaman beranda.</p>
                </div>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Badge Hero</span>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $profile->hero_badge) }}" maxlength="180" @class([$inputBase, 'border-error' => $errors->has('hero_badge'), 'border-outline-variant' => ! $errors->has('hero_badge')])>
                    @error('hero_badge')<span class="font-label text-label-sm text-error">{{ $message }}</span>@enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Judul Hero</span>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" maxlength="220" @class([$inputBase, 'border-error' => $errors->has('hero_title'), 'border-outline-variant' => ! $errors->has('hero_title')])>
                    @error('hero_title')<span class="font-label text-label-sm text-error">{{ $message }}</span>@enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Deskripsi Hero</span>
                    <textarea name="hero_description" rows="3" maxlength="1000" @class([$inputBase, 'border-error' => $errors->has('hero_description'), 'border-outline-variant' => ! $errors->has('hero_description')])>{{ old('hero_description', $profile->hero_description) }}</textarea>
                    @error('hero_description')<span class="font-label text-label-sm text-error">{{ $message }}</span>@enderror
                </label>

                <div class="flex flex-col gap-1.5" x-data="imageUpload(@js($profile->hero_image_url), @js(old('remove_hero_image') === '1'), 16 / 9)">
                    <span class="{{ $labelClass }}">Foto Hero</span>
                    <label for="hero_image" @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="dragOver = false; handleDrop($event)" :class="dragOver ? 'border-primary bg-primary-container/40' : 'border-outline-variant bg-surface-container-low'" class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed p-5 text-center transition-colors duration-150 focus-within:ring-2 focus-within:ring-primary hover:border-primary">
                        <input id="hero_image" type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" x-ref="input" @change="handleInput($event)" class="sr-only">
                        <x-icon name="cloud_upload" class="text-[28px] text-primary" />
                        <span class="font-label text-label-lg text-on-surface">Pilih atau seret foto hero ke sini</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP, maksimal 2 MB</span>
                        <span x-show="fileName" x-cloak class="font-mono text-mono-sm text-primary" x-text="fileName"></span>
                    </label>
                    <p x-show="fileError" x-cloak role="alert" class="font-label text-label-sm text-error" x-text="fileError"></p>
                    @error('hero_image')<span class="font-label text-label-sm text-error">{{ $message }}</span>@enderror
                    @include('pages.admin.partials.image-crop-editor')
                    <input type="hidden" name="remove_hero_image" :value="removeExisting ? '1' : '0'">
                    <div x-show="!isAdjusting && (preview || (existing && !removeExisting))" x-cloak class="mt-1 flex flex-col gap-2">
                        <span class="font-label text-label-sm text-on-surface-variant" x-text="preview ? 'Pratinjau foto hero baru' : 'Foto hero saat ini'">Foto hero saat ini</span>
                        <div class="relative aspect-video w-full max-w-64 overflow-hidden rounded-[8px] border border-outline-variant bg-surface-container-low">
                            <template x-if="preview"><img :src="preview" alt="Pratinjau foto hero baru" class="h-full w-full object-cover"></template>
                            <template x-if="!preview && existing && !removeExisting"><img :src="existing" alt="Foto hero saat ini" class="h-full w-full object-cover"></template>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" x-show="preview || (existing && !removeExisting)" @click="startAdjust()" class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                                <x-icon name="crop" class="text-[16px]" /><span x-text="preview ? 'Sesuaikan Lagi' : 'Sesuaikan Foto Saat Ini'">Sesuaikan Foto</span>
                            </button>
                            <button type="button" x-show="preview" x-cloak @click="clearSelection()" class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-on-surface-variant hover:border-error hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                <x-icon name="close" class="text-[16px]" /><span>Batalkan pilihan foto</span>
                            </button>
                            @if ($profile->hasUploadedHeroImage())
                                <button type="button" x-show="existing && !preview && !removeExisting" @click="removeExisting = true" class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-error hover:border-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error">
                                    <x-icon name="delete" class="text-[16px]" /><span>Hapus foto hero saat ini</span>
                                </button>
                                <button type="button" x-show="removeExisting && !preview" x-cloak @click="removeExisting = false" class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    <x-icon name="restart_alt" class="text-[16px]" /><span>Batalkan hapus foto</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sambutan Direktur --}}
            <div class="flex flex-col gap-4 border-b border-outline-variant pb-5 lg:pb-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-on-surface">Sambutan Direktur</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Seluruh isian di bagian ini tampil pada kartu sambutan direktur di beranda.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
                    <label class="flex flex-col gap-1">
                        <span class="{{ $labelClass }}">Nama Direktur <span class="text-error" aria-hidden="true">*</span></span>
                        <input
                            type="text"
                            name="director_name"
                            value="{{ old('director_name', $profile->director_name) }}"
                            placeholder="Contoh: Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb."
                            required
                            maxlength="180"
                            @class([
                                $inputBase,
                                'border-error' => $errors->has('director_name'),
                                'border-outline-variant' => ! $errors->has('director_name'),
                            ])
                        >
                        @error('director_name')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="{{ $labelClass }}">Jabatan Direktur <span class="text-error" aria-hidden="true">*</span></span>
                        <input
                            type="text"
                            name="director_role"
                            value="{{ old('director_role', $profile->director_role) }}"
                            placeholder="Contoh: Direktur Akademi Kebidanan Bunda Cendekia"
                            required
                            maxlength="180"
                            @class([
                                $inputBase,
                                'border-error' => $errors->has('director_role'),
                                'border-outline-variant' => ! $errors->has('director_role'),
                            ])
                        >
                        @error('director_role')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="flex flex-col gap-1.5" x-data="imageUpload(@js($profile->director_photo_url), false, 4 / 5)">
                    <span class="{{ $labelClass }}">Foto Direktur</span>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-[180px_1fr] sm:items-start">
                        <div x-show="!isAdjusting" class="relative overflow-hidden rounded-[8px] border border-outline-variant bg-surface-container">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau foto direktur baru" class="h-56 w-full object-cover object-top">
                            </template>
                            <template x-if="!preview">
                                <img :src="existing" alt="Foto direktur saat ini" class="h-56 w-full object-cover object-top">
                            </template>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label
                                for="director_photo"
                                @dragover.prevent="dragOver = true"
                                @dragleave.prevent="dragOver = false"
                                @drop.prevent="dragOver = false; handleDrop($event)"
                                :class="dragOver ? 'border-primary bg-primary-container/40' : 'border-outline-variant bg-surface-container-low'"
                                class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed p-5 text-center transition-colors duration-150 focus-within:ring-2 focus-within:ring-primary hover:border-primary"
                            >
                                <input
                                    id="director_photo"
                                    type="file"
                                    name="director_photo"
                                    accept="image/jpeg,image/png,image/webp"
                                    x-ref="input"
                                    @change="handleInput($event)"
                                    class="sr-only"
                                >
                                <x-icon name="cloud_upload" class="text-[28px] text-primary" />
                                <span class="font-label text-label-lg text-on-surface">Pilih atau seret foto direktur ke sini</span>
                                <span class="font-label text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP, ukuran maksimal 2 MB</span>
                                <span x-show="fileName" x-cloak class="font-mono text-mono-sm text-primary" x-text="fileName"></span>
                            </label>

                            <p x-show="fileError" x-cloak role="alert" class="font-label text-label-sm text-error" x-text="fileError"></p>

                            @error('director_photo')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror

                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    x-show="preview || existing"
                                    @click="startAdjust()"
                                    class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:border-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer"
                                >
                                    <x-icon name="crop" class="text-[16px]" />
                                    <span x-text="preview ? 'Sesuaikan Lagi' : 'Sesuaikan Foto Saat Ini'">Sesuaikan Foto</span>
                                </button>
                                <button
                                    type="button"
                                    x-show="preview"
                                    x-cloak
                                    @click="clearSelection()"
                                    class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-on-surface-variant transition-colors duration-150 hover:border-error hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                                >
                                    <x-icon name="close" class="text-[16px]" />
                                    <span>Batalkan pilihan foto</span>
                                </button>
                            </div>

                            <p class="font-label text-label-sm text-on-surface-variant">Tampil sebagai foto utama pada kartu sambutan direktur di beranda.</p>

                            @if ($profile->hasUploadedDirectorPhoto())
                                <label class="mt-1 flex items-start gap-2 font-label text-label-md text-on-surface-variant">
                                    <input
                                        type="checkbox"
                                        name="remove_director_photo"
                                        value="1"
                                        @checked(old('remove_director_photo'))
                                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-outline-variant text-primary focus:ring-primary"
                                    >
                                    <span>Hapus foto kustom dan gunakan foto bawaan kampus (diabaikan jika mengunggah foto baru).</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    @include('pages.admin.partials.image-crop-editor')
                </div>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Label Sambutan <span class="text-error" aria-hidden="true">*</span></span>
                    <input
                        type="text"
                        name="greeting_label"
                        value="{{ old('greeting_label', $profile->greeting_label) }}"
                        placeholder="Contoh: Sambutan Direktur Akademi"
                        required
                        maxlength="120"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('greeting_label'),
                            'border-outline-variant' => ! $errors->has('greeting_label'),
                        ])
                    >
                    <span class="font-label text-label-sm text-on-surface-variant">Tampil sebagai label kecil di atas judul sambutan.</span>
                    @error('greeting_label')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Judul Sambutan <span class="text-error" aria-hidden="true">*</span></span>
                    <input
                        type="text"
                        name="greeting_title"
                        value="{{ old('greeting_title', $profile->greeting_title) }}"
                        placeholder="Contoh: Mendidik dengan Ilmu, Melayani dengan Ketulusan Hati"
                        required
                        maxlength="180"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('greeting_title'),
                            'border-outline-variant' => ! $errors->has('greeting_title'),
                        ])
                    >
                    @error('greeting_title')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Teks Sambutan <span class="text-error" aria-hidden="true">*</span></span>
                    <textarea
                        name="greeting"
                        rows="5"
                        required
                        placeholder="Tuliskan sambutan direktur untuk halaman profil kampus..."
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('greeting'),
                            'border-outline-variant' => ! $errors->has('greeting'),
                        ])
                    >{{ old('greeting', $profile->greeting) }}</textarea>
                    <span class="font-label text-label-sm text-on-surface-variant">Tampil sebagai kutipan sambutan utama di beranda.</span>
                    @error('greeting')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Teks di Bawah Sambutan</span>
                    <textarea
                        name="greeting_extra"
                        rows="3"
                        placeholder="Tuliskan penjelasan tambahan di bawah kutipan sambutan..."
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('greeting_extra'),
                            'border-outline-variant' => ! $errors->has('greeting_extra'),
                        ])
                    >{{ old('greeting_extra', $profile->greeting_extra) }}</textarea>
                    <span class="font-label text-label-sm text-on-surface-variant">Tampil di bawah teks sambutan pada beranda (desktop).</span>
                    @error('greeting_extra')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            {{-- Visi & Misi --}}
            <div class="flex flex-col gap-4 border-b border-outline-variant pb-5 lg:pb-6">
                <h2 class="font-headline text-headline-sm text-on-surface">Visi &amp; Misi Institusi</h2>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Visi <span class="text-error" aria-hidden="true">*</span></span>
                    <textarea
                        name="vision"
                        rows="3"
                        required
                        placeholder="Tuliskan pernyataan visi institusi..."
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('vision'),
                            'border-outline-variant' => ! $errors->has('vision'),
                        ])
                    >{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Penjelasan Visi</span>
                    <textarea
                        name="vision_summary"
                        rows="3"
                        placeholder="Tuliskan penjelasan singkat di bawah pernyataan visi..."
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('vision_summary'),
                            'border-outline-variant' => ! $errors->has('vision_summary'),
                        ])
                    >{{ old('vision_summary', $profile->vision_summary) }}</textarea>
                    <span class="font-label text-label-sm text-on-surface-variant">Tampil di bawah pernyataan visi pada kartu visi di beranda.</span>
                    @error('vision_summary')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Judul Misi <span class="text-error" aria-hidden="true">*</span></span>
                    <input
                        type="text"
                        name="mission_title"
                        value="{{ old('mission_title', $profile->mission_title) }}"
                        placeholder="Contoh: Empat Pilar Penyelenggaraan Pendidikan"
                        required
                        maxlength="180"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('mission_title'),
                            'border-outline-variant' => ! $errors->has('mission_title'),
                        ])
                    >
                    @error('mission_title')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Misi <span class="text-error" aria-hidden="true">*</span></span>
                    <textarea
                        name="mission"
                        rows="6"
                        required
                        placeholder="Tuliskan satu poin misi per baris..."
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('mission'),
                            'border-outline-variant' => ! $errors->has('mission'),
                        ])
                    >{{ old('mission', $profile->mission) }}</textarea>
                    <span class="font-label text-label-sm text-on-surface-variant">Tulis satu poin misi pada setiap baris. Setiap baris tampil sebagai butir daftar di portal publik.</span>
                    @error('mission')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            {{-- Kontak --}}
            <div class="flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-on-surface">Informasi Kontak Kampus</h2>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Alamat Kampus <span class="text-error" aria-hidden="true">*</span></span>
                    <input
                        type="text"
                        name="address"
                        value="{{ old('address', $profile->address) }}"
                        placeholder="Contoh: Jl. Pendidikan Kesehatan No. 45, Sleman, DIY"
                        required
                        maxlength="255"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('address'),
                            'border-outline-variant' => ! $errors->has('address'),
                        ])
                    >
                    @error('address')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
                    <label class="flex flex-col gap-1">
                        <span class="{{ $labelClass }}">Nomor Telepon <span class="text-error" aria-hidden="true">*</span></span>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone', $profile->phone) }}"
                            placeholder="Contoh: (0274) 558-2190"
                            required
                            maxlength="50"
                            @class([
                                $inputBase,
                                'border-error' => $errors->has('phone'),
                                'border-outline-variant' => ! $errors->has('phone'),
                            ])
                        >
                        @error('phone')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="{{ $labelClass }}">Email Resmi <span class="text-error" aria-hidden="true">*</span></span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $profile->email) }}"
                            placeholder="Contoh: info@bundacendekia.ac.id"
                            required
                            maxlength="150"
                            @class([
                                $inputBase,
                                'border-error' => $errors->has('email'),
                                'border-outline-variant' => ! $errors->has('email'),
                            ])
                        >
                        @error('email')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Jam Layanan <span class="text-error" aria-hidden="true">*</span></span>
                    <input
                        type="text"
                        name="office_hours"
                        value="{{ old('office_hours', $profile->office_hours) }}"
                        placeholder="Contoh: Senin–Jumat, 08.00–16.00 WIB"
                        required
                        maxlength="120"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has('office_hours'),
                            'border-outline-variant' => ! $errors->has('office_hours'),
                        ])
                    >
                    <span class="font-label text-label-sm text-on-surface-variant">Tampil di bagian Hubungi Kami pada footer portal publik.</span>
                    @error('office_hours')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            {{-- Tombol aksi mobile --}}
            <button
                type="submit"
                :disabled="submitting"
                class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 lg:hidden cursor-pointer"
            >
                <x-icon name="save" class="text-[18px]" />
                <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
            </button>
        </form>
    </div>
@endsection
