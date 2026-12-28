@php
    $isEdit = $announcement->exists;
    $selectedCategory = old('category', $announcement->category ?? 'Akademik');
    $selectedStatus = old('status', $announcement->status ?? \App\Models\Announcement::STATUS_PUBLISHED);
    $publishedValue = old('published_at', $announcement->published_at?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $inputBase = 'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'font-label text-label-md text-on-surface';
@endphp

<form
    method="POST"
    action="{{ $action }}"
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
            <span class="{{ $labelClass }}">Judul Pengumuman <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="text"
                name="title"
                value="{{ old('title', $announcement->title) }}"
                placeholder="Contoh: Jadwal Pengisian KRS Semester Ganjil 2026/2027"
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
                @foreach (\App\Models\Announcement::statusOptions() as $value => $label)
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
            <span class="{{ $labelClass }}">Kategori Pengumuman <span class="text-error" aria-hidden="true">*</span></span>
            <select
                name="category"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('category'),
                    'border-outline-variant' => ! $errors->has('category'),
                ])
            >
                @foreach (\App\Models\Announcement::categoryOptions() as $option)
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
            <span class="font-label text-label-sm text-on-surface-variant">Pengumuman berstatus Terbit akan tampil di portal publik pada tanggal ini.</span>
            @error('published_at')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Isi pengumuman --}}
    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Isi Pengumuman <span class="text-error" aria-hidden="true">*</span></span>
        <textarea
            name="body"
            rows="8"
            required
            placeholder="Tuliskan rincian pengumuman, jadwal, dan hal yang perlu diperhatikan..."
            @class([
                $inputBase,
                'border-error' => $errors->has('body'),
                'border-outline-variant' => ! $errors->has('body'),
            ])
        >{{ old('body', $announcement->body) }}</textarea>
        <span class="font-label text-label-sm text-on-surface-variant">
            Pisahkan paragraf dengan baris kosong. Awali baris rincian dengan <span class="font-mono">- </span> agar tampil sebagai daftar.
        </span>
        @error('body')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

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
            <span x-text="submitting ? 'Menyimpan...' : '{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}'">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
        </button>
    </div>
</form>
