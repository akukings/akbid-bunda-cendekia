@php
    $isEdit = $service->exists;
    $existingImageUrl = $isEdit ? $service->image_url : null;
    $selectedStatus = old('status', $service->status ?? \App\Models\CommunityService::STATUS_UPCOMING);
    $categorySuggestions = [
        'Kesehatan Ibu & Anak',
        'Kesehatan Bayi & Anak',
        'Kesehatan Komunitas',
        'Kesehatan Reproduksi',
        'Kesehatan Remaja',
        'Kesehatan Anak',
    ];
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
            <span class="{{ $labelClass }}">Judul Kegiatan <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="text"
                name="title"
                value="{{ old('title', $service->title) }}"
                placeholder="Contoh: Penyuluhan Kesehatan Ibu Hamil & Pemantauan Gizi"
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
            <span class="{{ $labelClass }}">Status Pelaksanaan <span class="text-error" aria-hidden="true">*</span></span>
            <select
                name="status"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('status'),
                    'border-outline-variant' => ! $errors->has('status'),
                ])
            >
                @foreach (\App\Models\CommunityService::statusOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Baris 2: Kode + Tanggal + Kategori --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-5">
        <label class="flex flex-col gap-1 lg:col-span-4">
            <span class="{{ $labelClass }}">Kode Kegiatan</span>
            <input
                type="text"
                name="code"
                value="{{ old('code', $service->code ?? $suggestedCode) }}"
                placeholder="{{ $suggestedCode }}"
                maxlength="30"
                @class([
                    'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-mono text-mono-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20',
                    'border-error' => $errors->has('code'),
                    'border-outline-variant' => ! $errors->has('code'),
                ])
            >
            <span class="font-label text-label-sm text-on-surface-variant">Biarkan sesuai saran sistem bila tidak ingin mengubah.</span>
            @error('code')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1 lg:col-span-4">
            <span class="{{ $labelClass }}">Tanggal Pelaksanaan <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="date"
                name="activity_date"
                value="{{ old('activity_date', $service->activity_date?->format('Y-m-d')) }}"
                min="{{ now()->format('Y-m-d') }}"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('activity_date'),
                    'border-outline-variant' => ! $errors->has('activity_date'),
                ])
            >
            @error('activity_date')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1 lg:col-span-4">
            <span class="{{ $labelClass }}">Kategori Kegiatan</span>
            <input
                type="text"
                name="category"
                value="{{ old('category', $service->category) }}"
                placeholder="Contoh: Kesehatan Ibu & Anak"
                maxlength="100"
                list="category-suggestions"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('category'),
                    'border-outline-variant' => ! $errors->has('category'),
                ])
            >
            <datalist id="category-suggestions">
                @foreach ($categorySuggestions as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>
            @error('category')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Baris 3: Lokasi + Mitra --}}
    <div class="flex flex-col gap-4 lg:gap-5">
        <label class="flex w-full flex-col gap-1 lg:w-1/2">
            <span class="{{ $labelClass }}">Mitra Sasaran</span>
            <input
                type="text"
                name="partner"
                value="{{ old('partner', $service->partner) }}"
                placeholder="Contoh: Puskesmas Depok II"
                maxlength="255"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('partner'),
                    'border-outline-variant' => ! $errors->has('partner'),
                ])
            >
            @error('partner')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <div class="flex flex-col gap-1.5" x-data="communityLocationPicker(@js(old('latitude', $service->latitude)), @js(old('longitude', $service->longitude)), @js($nearbyServices))" x-init="init(); initNearbyServices()">
            <label for="location" class="{{ $labelClass }}">Lokasi Kegiatan <span class="text-error" aria-hidden="true">*</span></label>
            <input
                id="location"
                type="text"
                name="location"
                value="{{ old('location', $service->location) }}"
                placeholder="Contoh: Posyandu Melati, Desa Sukamaju"
                required
                maxlength="255"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('location'),
                    'border-outline-variant' => ! $errors->has('location'),
                ])
            >
            @error('location')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
            <p class="font-label text-label-sm text-on-surface-variant">Klik peta untuk menandai titik kegiatan.</p>
            @once
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
            @endonce
            <div class="relative isolate overflow-hidden rounded-[8px] border border-outline-variant bg-surface-container-low">
                <div x-ref="map" class="z-0 h-[28rem] w-full" role="application" aria-label="Peta untuk menandai lokasi kegiatan"></div>
                <aside x-show="latitude !== '' && longitude !== ''" x-cloak class="absolute right-2 top-2 z-[1000] max-h-[55%] w-[min(50%,13rem)] overflow-y-auto rounded-[8px] border border-outline-variant bg-surface-container-lowest/95 p-2 shadow-lg backdrop-blur-sm">
                    <section class="border-b border-outline-variant pb-3">
                        <h3 class="font-label text-sm font-semibold text-on-surface">Koordinat</h3>
                        <p class="font-mono text-[11px] leading-snug text-on-surface" x-text="latitude + ', ' + longitude"></p>
                    </section>
                    <section class="border-b border-outline-variant py-2">
                        <h3 class="font-label text-sm font-semibold text-on-surface">Alamat</h3>
                        <p x-show="lookupState" class="mt-1 text-[11px] leading-snug text-on-surface-variant" x-text="lookupState"></p>
                        <p x-show="locationDetail" class="mt-1 text-xs leading-snug text-on-surface" x-text="locationDetail"></p>
                        <dl class="mt-2 flex flex-col gap-1">
                            <template x-for="(row, index) in addressRows" :key="index">
                                <div class="grid grid-cols-[5.5rem_1fr] gap-1 font-label text-[11px] leading-snug">
                                    <dt class="text-on-surface-variant" x-text="row[0]"></dt>
                                    <dd class="text-on-surface" x-text="row[1]"></dd>
                                </div>
                            </template>
                        </dl>
                        <p x-show="!lookupState && !locationDetail" class="mt-1 font-label text-label-sm text-on-surface-variant">Detail alamat belum tersedia untuk titik ini.</p>
                    </section>
                    <section class="pt-2">
                        <h3 class="font-label text-sm font-semibold leading-snug text-on-surface">Tempat pengabdian terdekat lainnya</h3>
                        <template x-for="(service, index) in nearbyServices" :key="service.id">
                            <div class="border-b border-outline-variant py-1.5 last:border-0">
                                <p class="font-label text-xs leading-snug text-on-surface" x-text="service.title"></p>
                                <p class="font-label text-[11px] leading-snug text-on-surface-variant" x-text="service.distanceLabel || 'Tandai titik untuk menghitung jarak' "></p>
                            </div>
                        </template>
                        <p x-show="nearbyServices.length === 0" class="mt-1 font-label text-label-sm text-on-surface-variant">Belum ada kegiatan lain dengan koordinat tersimpan.</p>
                    </section>
                </aside>
            </div>
            <input type="hidden" name="latitude" x-model="latitude">
            <input type="hidden" name="longitude" x-model="longitude">
            <p class="font-mono text-mono-sm text-on-surface-variant" x-show="latitude !== '' && longitude !== ''" x-cloak x-text="latitude + ', ' + longitude"></p>
            <button
                type="button"
                @click="routeFromDevice()"
                :disabled="routeLoading || latitude === '' || longitude === ''"
                class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:border-primary disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <x-icon name="route" class="text-[16px]" />
                <span x-text="routeLoading ? 'Menghitung rute...' : 'Tampilkan rute dari lokasi saya'">Tampilkan rute dari lokasi saya</span>
            </button>
            <div x-show="routeState || routeSummary" x-cloak class="rounded-[8px] border border-outline-variant bg-surface-container-low p-3">
                <p x-show="routeState" class="font-label text-label-sm text-on-surface-variant" x-text="routeState"></p>
                <p x-show="routeSummary" class="font-label text-label-md text-on-surface" x-text="routeSummary"></p>
            </div>
            @error('latitude')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
            @error('longitude')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </div>

    </div>

    {{-- Baris 4: Ketua Tim + Nomor Kontak --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
        <label class="flex flex-col gap-1">
            <span class="{{ $labelClass }}">Ketua Tim Pelaksana <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="text"
                name="person_in_charge"
                value="{{ old('person_in_charge', $service->person_in_charge) }}"
                placeholder="Contoh: Bdn. Rahmawati, S.ST., M.Keb."
                required
                maxlength="255"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('person_in_charge'),
                    'border-outline-variant' => ! $errors->has('person_in_charge'),
                ])
            >
            @error('person_in_charge')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="{{ $labelClass }}">Nomor Kontak WhatsApp</span>
            <input
                type="tel"
                name="contact_phone"
                value="{{ old('contact_phone', $service->contact_phone) }}"
                placeholder="Contoh: 0812-3456-7890"
                maxlength="30"
                inputmode="tel"
                autocomplete="tel"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('contact_phone'),
                    'border-outline-variant' => ! $errors->has('contact_phone'),
                ])
            >
            <span class="font-label text-label-sm text-on-surface-variant">Ditampilkan di halaman publik dan terhubung ke WhatsApp dengan pesan otomatis.</span>
            @error('contact_phone')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Deskripsi --}}
    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Deskripsi &amp; Tujuan Kegiatan <span class="text-error" aria-hidden="true">*</span></span>
        <textarea
            name="description"
            rows="6"
            required
            placeholder="Tuliskan latar belakang, sasaran peserta, dan rangkaian kegiatan yang akan dilaksanakan..."
            @class([
                $inputBase,
                'border-error' => $errors->has('description'),
                'border-outline-variant' => ! $errors->has('description'),
            ])
        >{{ old('description', $service->description) }}</textarea>
        <span class="font-label text-label-sm text-on-surface-variant">
            Pisahkan paragraf dengan baris kosong. Awali baris rincian dengan <span class="font-mono">- </span> agar tampil sebagai daftar rangkaian kegiatan di halaman detail.
        </span>
        @error('description')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    {{-- Unggah foto --}}
    <div class="flex flex-col gap-1.5" x-data="imageUpload(@js($existingImageUrl), @js(old('remove_image') === '1'), 16 / 9)">
        <span class="{{ $labelClass }}">Foto Dokumentasi Utama</span>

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
            <span class="font-label text-label-lg text-on-surface">Pilih atau seret foto kegiatan ke sini</span>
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
                    <img :src="preview" alt="Pratinjau foto baru kegiatan" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview && existing && !removeExisting">
                    <img :src="existing" alt="Foto kegiatan saat ini" class="h-full w-full object-cover">
                </template>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    x-show="preview || (existing && !removeExisting)"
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
        </div>

        @if ($isEdit && $service->hasUploadedImage())
            <div class="mt-1 flex flex-col gap-2">
                <input type="hidden" name="remove_image" :value="removeExisting ? '1' : '0'">

                <div x-show="existing && !preview" class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        x-show="!removeExisting"
                        @click="removeExisting = true"
                        class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-error transition-colors duration-150 hover:border-error hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer"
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

                <p x-show="!preview" class="font-label text-label-sm text-on-surface-variant" x-text="removeExisting ? 'Foto akan dihapus dari kegiatan saat perubahan disimpan.' : 'Unggah foto baru untuk menggantikan foto saat ini.'">Unggah foto baru untuk menggantikan foto saat ini.</p>
            </div>
        @endif
    </div>

    {{-- Tombol aksi --}}
    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-4 lg:flex-row lg:items-center lg:justify-end lg:gap-3 lg:pt-5">
        <a href="{{ route('admin.community-services.index') }}" class="inline-flex w-full items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
            Batal
        </a>
        <button
            type="submit"
            :disabled="submitting"
            class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 lg:w-auto cursor-pointer"
        >
            <x-icon name="save" class="text-[18px]" />
            <span x-text="submitting ? 'Menyimpan...' : '{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}'">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}</span>
        </button>
    </div>
</form>
