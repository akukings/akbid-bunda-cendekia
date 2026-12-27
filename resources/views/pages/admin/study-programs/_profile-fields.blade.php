@php
    $inputBase = 'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'font-label text-label-md text-on-surface';
@endphp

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

<div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Nama Program Studi <span class="text-error" aria-hidden="true">*</span></span>
        <input
            type="text"
            name="name"
            value="{{ old('name', $program->name) }}"
            placeholder="Contoh: Program Studi D-III Kebidanan"
            required
            maxlength="180"
            @class([
                $inputBase,
                'border-error' => $errors->has('name'),
                'border-outline-variant' => ! $errors->has('name'),
            ])
        >
        @error('name')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Status Akreditasi (LAM-PTKes)</span>
        <input
            type="text"
            name="accreditation"
            value="{{ old('accreditation', $program->accreditation) }}"
            placeholder="Contoh: Baik Sekali (SK No. 0412/LAM-PTKes/Akr/Dip/VIII/2025)"
            maxlength="180"
            @class([
                $inputBase,
                'border-error' => $errors->has('accreditation'),
                'border-outline-variant' => ! $errors->has('accreditation'),
            ])
        >
        @error('accreditation')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Ketua Program Studi</span>
        <input
            type="text"
            name="head_name"
            value="{{ old('head_name', $program->head_name) }}"
            placeholder="Contoh: Bdn. Ratna Dewi Puspitasari, S.ST., M.Keb."
            maxlength="180"
            @class([
                $inputBase,
                'border-error' => $errors->has('head_name'),
                'border-outline-variant' => ! $errors->has('head_name'),
            ])
        >
        @error('head_name')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Total Beban Studi &amp; Lama Tempuh</span>
        <input
            type="text"
            name="study_load"
            value="{{ old('study_load', $program->study_load) }}"
            placeholder="Contoh: 110 SKS • 6 Semester (3 Tahun)"
            maxlength="100"
            @class([
                $inputBase,
                'border-error' => $errors->has('study_load'),
                'border-outline-variant' => ! $errors->has('study_load'),
            ])
        >
        @error('study_load')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Jenjang Pendidikan <span class="text-error" aria-hidden="true">*</span></span>
        <input
            type="text"
            name="level"
            value="{{ old('level', $program->level ?? 'Diploma Tiga') }}"
            placeholder="Contoh: Diploma Tiga"
            required
            maxlength="60"
            @class([
                $inputBase,
                'border-error' => $errors->has('level'),
                'border-outline-variant' => ! $errors->has('level'),
            ])
        >
        @error('level')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1">
        <span class="{{ $labelClass }}">Jumlah Mahasiswa Aktif</span>
        <input
            type="number"
            name="student_count"
            value="{{ old('student_count', $program->student_count) }}"
            placeholder="Contoh: 248"
            min="0"
            max="100000"
            step="1"
            @class([
                $inputBase,
                'border-error' => $errors->has('student_count'),
                'border-outline-variant' => ! $errors->has('student_count'),
            ])
        >
        <span class="font-label text-label-sm text-on-surface-variant">Ditampilkan pada kartu ringkasan dashboard admin.</span>
        @error('student_count')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>
</div>

<label class="flex flex-col gap-1">
    <span class="{{ $labelClass }}">Deskripsi Program Studi <span class="text-error" aria-hidden="true">*</span></span>
    <textarea
        name="description"
        rows="4"
        required
        placeholder="Jelaskan profil singkat, masa tempuh, gelar lulusan, dan keunggulan program studi..."
        @class([
            $inputBase,
            'border-error' => $errors->has('description'),
            'border-outline-variant' => ! $errors->has('description'),
        ])
    >{{ old('description', $program->description) }}</textarea>
    @error('description')
        <span class="font-label text-label-sm text-error">{{ $message }}</span>
    @enderror
</label>

<div class="flex flex-col gap-4 border-t border-outline-variant pt-4 lg:gap-5 lg:pt-5">
    <div class="flex flex-col gap-1">
        <h3 class="font-headline text-headline-sm text-on-surface">Konten Kartu Program Studi di Beranda</h3>
        <p class="font-body text-body-md text-on-surface-variant">Lengkapi label, judul, dan empat angka statistik yang tampil pada kartu Program Studi di halaman publik.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-5">
        <label class="flex flex-col gap-1">
            <span class="{{ $labelClass }}">Label Program Unggulan</span>
            <input
                type="text"
                name="program_label"
                value="{{ old('program_label', $program->program_label) }}"
                placeholder="Contoh: Program Unggulan"
                maxlength="80"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('program_label'),
                    'border-outline-variant' => ! $errors->has('program_label'),
                ])
            >
            @error('program_label')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="{{ $labelClass }}">Label Ketua Program Studi</span>
            <input
                type="text"
                name="head_label"
                value="{{ old('head_label', $program->head_label) }}"
                placeholder="Contoh: Ketua Program Studi"
                maxlength="80"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('head_label'),
                    'border-outline-variant' => ! $errors->has('head_label'),
                ])
            >
            @error('head_label')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1">
            <span class="{{ $labelClass }}">Judul Daftar Mata Kuliah</span>
            <input
                type="text"
                name="courses_title"
                value="{{ old('courses_title', $program->courses_title) }}"
                placeholder="Contoh: Mata Kuliah Inti"
                maxlength="80"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('courses_title'),
                    'border-outline-variant' => ! $errors->has('courses_title'),
                ])
            >
            @error('courses_title')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:gap-5">
        @for ($statIndex = 1; $statIndex <= 4; $statIndex++)
            @php
                $valueField = "stat_{$statIndex}_value";
                $labelField = "stat_{$statIndex}_label";
            @endphp
            <div class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3.5 lg:p-4">
                <p class="font-label text-label-md text-primary">Kartu Statistik {{ $statIndex }}</p>
                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Nilai</span>
                    <input
                        type="text"
                        name="{{ $valueField }}"
                        value="{{ old($valueField, $program->{$valueField}) }}"
                        placeholder="Contoh: 98,4%"
                        maxlength="40"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has($valueField),
                            'border-outline-variant' => ! $errors->has($valueField),
                        ])
                    >
                    @error($valueField)
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Keterangan</span>
                    <input
                        type="text"
                        name="{{ $labelField }}"
                        value="{{ old($labelField, $program->{$labelField}) }}"
                        placeholder="Contoh: Kelulusan UKOM"
                        maxlength="80"
                        @class([
                            $inputBase,
                            'border-error' => $errors->has($labelField),
                            'border-outline-variant' => ! $errors->has($labelField),
                        ])
                    >
                    @error($labelField)
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        @endfor
    </div>
</div>
