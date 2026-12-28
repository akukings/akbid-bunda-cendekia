@php
    $isEdit = $news->exists;
    $existingImageUrl = $isEdit ? $news->image_url : null;
    $selectedCategory = old('category', $news->category ?? 'Berita');
    $selectedStatus = old('status', $news->status ?? \App\Models\News::STATUS_PUBLISHED);
    $publishedValue = old('published_at', $news->published_at?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $inputBase = 'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'font-label text-label-md text-on-surface';
@endphp

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8"
    x-data="{ submitting: false }"
    @submit="submitting = true"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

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

    {{-- Baris 1: Judul + Status --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-5">
        <label class="flex flex-col gap-1 lg:col-span-8">
            <span class="{{ $labelClass }}">Judul Artikel <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="text"
                name="title"
                value="{{ old('title', $news->title) }}"
                placeholder="Contoh: Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%"
                required
                maxlength="180"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('title'),
                    'border-outline-variant' => ! $errors->has('title'),
                ])
            >
            @error('title')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1 lg:col-span-4">
            <span class="{{ $labelClass }}">Status Publikasi <span class="text-error" aria-hidden="true">*</span></span>
            <select
                name="status"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('status'),
                    'border-outline-variant' => ! $errors->has('status'),
                ])
            >
                @foreach (\App\Models\News::statusOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Baris 2: Kategori + Tanggal Terbit --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-5">
        <label class="flex flex-col gap-1 lg:col-span-6">
            <span class="{{ $labelClass }}">Kategori <span class="text-error" aria-hidden="true">*</span></span>
            <select
                name="category"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('category'),
                    'border-outline-variant' => ! $errors->has('category'),
                ])
            >
                @foreach (\App\Models\News::categoryOptions() as $option)
                    <option value="{{ $option }}" @selected($selectedCategory === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1 lg:col-span-6">
            <span class="{{ $labelClass }}">Tanggal Terbit <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="date"
                name="published_at"
                value="{{ $publishedValue }}"
                min="{{ now()->format('Y-m-d') }}"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('published_at'),
                    'border-outline-variant' => ! $errors->has('published_at'),
                ])
            >
            <span class="font-label text-label-sm text-on-surface-variant">Artikel berstatus Terbit akan tampil di portal publik pada tanggal ini.</span>
            @error('published_at')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Isi artikel --}}
    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Isi Artikel <span class="text-error" aria-hidden="true">*</span></span>
        <textarea
            name="body"
            rows="8"
            required
            placeholder="Tuliskan isi berita atau informasi secara lengkap..."
            @class([
                $inputBase,
                'border-error' => $errors->has('body'),
                'border-outline-variant' => ! $errors->has('body'),
            ])
        >{{ old('body', $news->body) }}</textarea>
        <span class="font-label text-label-sm text-on-surface-variant">
            Pisahkan paragraf dengan baris kosong. Awali baris rincian dengan <span class="font-mono">- </span> agar tampil sebagai daftar.
        </span>
        @error('body')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    {{-- Unggah foto --}}
    <div class="flex flex-col gap-1.5" x-data="imageUpload(@js($existingImageUrl), @js(old('remove_image') === '1'), 16 / 9)">
        <span class="{{ $labelClass }}">Foto Utama Artikel</span>

        <label
            for="image"
            @dragover.prevent="dragOver = true"
            @dragleave.prevent="dragOver = false"
            @drop.prevent="dragOver = false; handleDrop($event)"
            :class="dragOver ? 'border-primary bg-primary-container/40' : 'border-outline-variant bg-surface-container-low'"
            class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed p-5 text-center transition-colors duration-150 focus-within:ring-2 focus-within:ring-primary hover:border-primary"
        >
            <input
                id="image"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                x-ref="input"
                @change="handleInput($event)"
                class="sr-only"
            >
            <x-icon name="cloud_upload" class="text-[28px] text-primary" />
            <span class="font-label text-label-lg text-on-surface">Pilih atau seret foto artikel ke sini</span>
            <span class="font-label text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP, ukuran maksimal 2 MB</span>
            <span x-show="fileName" x-cloak class="font-mono text-mono-sm text-primary" x-text="fileName"></span>
        </label>

        <p x-show="fileError" x-cloak role="alert" class="font-label text-label-sm text-error" x-text="fileError"></p>

        @error('image')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror

        @include('pages.admin.partials.image-crop-editor')

        <div x-show="!isAdjusting && (preview || (existing && !removeExisting))" x-cloak class="mt-1 flex flex-col gap-2">
            <span class="font-label text-label-sm text-on-surface-variant" x-text="preview ? 'Pratinjau foto baru' : 'Foto saat ini'">Pratinjau foto</span>
            <div class="relative aspect-video w-full max-w-48 overflow-hidden rounded-[8px] border border-outline-variant bg-surface-container-low">
                <template x-if="preview">
                    <img :src="preview" alt="Pratinjau foto baru artikel" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview && existing && !removeExisting">
                    <img :src="existing" alt="Foto artikel saat ini" class="h-full w-full object-cover">
                </template>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    x-show="preview || existing"
                    @click="startAdjust()"
                    class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:border-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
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
        </div>

        @if ($isEdit && $news->hasUploadedImage())
            <div class="mt-1 flex flex-col gap-2">
                <input type="hidden" name="remove_image" :value="removeExisting ? '1' : '0'">

                <div x-show="existing && !preview" class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        x-show="!removeExisting"
                        @click="removeExisting = true"
                        class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-error transition-colors duration-150 hover:border-error hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                    >
                        <x-icon name="delete" class="text-[16px]" />
                        <span>Hapus foto saat ini</span>
                    </button>
                    <button
                        type="button"
                        x-show="removeExisting"
                        x-cloak
                        @click="removeExisting = false"
                        class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                    >
                        <x-icon name="restart_alt" class="text-[16px]" />
                        <span>Batalkan hapus foto</span>
                    </button>
                </div>

                <p x-show="!preview" class="font-label text-label-sm text-on-surface-variant" x-text="removeExisting ? 'Foto akan dihapus dari artikel saat perubahan disimpan.' : 'Unggah foto baru untuk menggantikan foto saat ini.'">Unggah foto baru untuk menggantikan foto saat ini.</p>
            </div>
        @endif
    </div>

    {{-- Tombol aksi --}}
    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-4 lg:flex-row lg:items-center lg:justify-end lg:gap-3 lg:pt-5">
        <a href="{{ route('admin.news.index') }}" class="inline-flex w-full items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
            Batal
        </a>
        <button
            type="submit"
            :disabled="submitting"
            class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 lg:w-auto cursor-pointer"
        >
            <x-icon name="save" class="text-[18px]" />
            <span x-text="submitting ? 'Menyimpan...' : '{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}'">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</span>
        </button>
    </div>
</form>
