@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Panel Admin')

@section('mobile_title', 'Program Studi')

@section('mobile_action')
    <button type="submit" form="study-program-form" class="inline-flex shrink-0 items-center gap-1 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <x-icon name="save" class="text-[16px]" />
        <span>Simpan</span>
    </button>
@endsection

@section('content')
    @php
        $oldForm = old('form');
        $courseOld = is_string($oldForm) && str_starts_with($oldForm, 'edit-');

        $modalInit = [
            'open' => false,
            'mode' => 'create',
            'heading' => 'Tambah Mata Kuliah',
            'action' => route('admin.study-programs.courses.store', $program),
            'createAction' => route('admin.study-programs.courses.store', $program),
            'fields' => [
                'id' => null,
                'code' => '',
                'name' => '',
                'semester' => 1,
                'credits' => 2,
                'credit_breakdown' => '',
            ],
        ];

        if ($oldForm === 'create') {
            $modalInit['open'] = true;
            $modalInit['fields'] = [
                'id' => null,
                'code' => old('code', ''),
                'name' => old('name', ''),
                'semester' => (int) old('semester', 1),
                'credits' => (int) old('credits', 2),
                'credit_breakdown' => old('credit_breakdown', ''),
            ];
        } elseif ($courseOld) {
            $editId = (int) substr((string) $oldForm, strlen('edit-'));
            $editCourse = $courses->firstWhere('id', $editId);

            if ($editCourse) {
                $modalInit['open'] = true;
                $modalInit['mode'] = 'edit';
                $modalInit['heading'] = 'Ubah Mata Kuliah';
                $modalInit['action'] = route('admin.study-programs.courses.update', [$program, $editCourse]);
                $modalInit['fields'] = [
                    'id' => $editCourse->id,
                    'code' => old('code', $editCourse->code),
                    'name' => old('name', $editCourse->name),
                    'semester' => (int) old('semester', $editCourse->semester),
                    'credits' => (int) old('credits', $editCourse->credits),
                    'credit_breakdown' => old('credit_breakdown', $editCourse->credit_breakdown),
                ];
            }
        }

        $inputBase = 'w-full rounded-[8px] border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
        $labelClass = 'font-label text-label-md text-on-surface';
        $isCourseError = $oldForm !== null && $oldForm !== '';
    @endphp

    <div
        class="flex flex-col gap-4 lg:gap-6"
        x-data="courseModal(@js($modalInit))"
        @keydown.escape.window="open = false"
    >
        {{-- Header desktop --}}
        <div class="hidden items-center justify-between gap-4 lg:flex">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Kelola {{ $program->name }}</h1>
                <p class="font-body text-body-md text-on-surface-variant">Perbarui profil program studi, status akreditasi, kurikulum, dan daftar mata kuliah inti.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('home') }}#program-studi" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Lihat Halaman Publik
                </a>
                <button type="submit" form="study-program-form" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer">
                    <x-icon name="save" class="text-[18px]" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>

        {{-- Header mobile --}}
        <div class="flex items-center justify-between gap-3 lg:hidden">
            <h1 class="font-headline text-headline-md text-on-surface">Kelola Program Studi</h1>
            <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $courses->count() }} mata kuliah</span>
        </div>

        @if ($programs->count() > 1)
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($programs as $item)
                    <a
                        href="{{ route('admin.study-programs.edit', $item) }}"
                        @if ($item->is($program)) aria-current="page" @endif
                        @class([
                            'rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                            'bg-primary text-on-primary' => $item->is($program),
                            'border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary' => ! $item->is($program),
                        ])
                    >
                        {{ $item->name }}
                    </a>
                @endforeach
                <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-1 rounded-full border border-dashed border-primary px-3.5 py-1.5 font-label text-label-md text-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="add" class="text-[16px]" />
                    <span>Tambah Prodi</span>
                </a>
            </div>
        @endif

        @if ($courseOld)
            <div role="alert" class="flex items-start gap-2.5 rounded-[8px] border border-error/20 bg-error-container p-3.5 text-on-error-container">
                <x-icon name="error" class="mt-0.5 shrink-0 text-[20px]" />
                <p class="flex-1 font-body text-body-md">Isian mata kuliah belum valid. Periksa kembali formulir mata kuliah yang terbuka.</p>
            </div>
        @endif

        {{-- Form Profil Prodi --}}
        <form
            id="study-program-form"
            method="POST"
            action="{{ route('admin.study-programs.update', $program) }}"
            class="flex flex-col gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-6"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            novalidate
        >
            @csrf
            @method('PUT')

            <h2 class="border-b border-outline-variant pb-3 font-headline text-headline-sm text-on-surface">Informasi Umum Program Studi</h2>

            @include('pages.admin.study-programs._profile-fields', ['program' => $program])

        </form>

        {{-- Tabel Mata Kuliah Inti --}}
        <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
            <div class="flex flex-col gap-3 border-b border-outline-variant p-4 lg:flex-row lg:items-center lg:justify-between lg:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-on-surface">Struktur Kurikulum &amp; Mata Kuliah Inti</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Daftar mata kuliah kebidanan yang ditampilkan pada halaman publik Program Studi.</p>
                </div>
                <button
                    type="button"
                    @click="showCreate()"
                    class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-[8px] border border-primary bg-surface-container-lowest px-4 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer"
                >
                    <x-icon name="add" class="text-[18px]" />
                    <span>Tambah Mata Kuliah</span>
                </button>
            </div>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant">Kode</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Mata Kuliah</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Semester</th>
                            <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-variant">Bobot SKS</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-label text-label-md text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($courses as $course)
                            @php
                                $courseEditData = [
                                    'id' => $course->id,
                                    'code' => $course->code,
                                    'name' => $course->name,
                                    'semester' => $course->semester,
                                    'credits' => $course->credits,
                                    'credit_breakdown' => $course->credit_breakdown,
                                    'updateUrl' => route('admin.study-programs.courses.update', [$program, $course]),
                                ];
                            @endphp
                            <tr class="transition-colors duration-150 hover:bg-surface-container-low/60">
                                <td class="whitespace-nowrap px-6 py-4 font-mono text-mono-sm text-primary">{{ $course->code }}</td>
                                <td class="px-4 py-4 font-label text-label-lg text-on-surface">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-body text-body-md text-on-surface-variant">Semester {{ $course->semester }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-mono text-mono-sm text-on-surface">{{ $course->credit_label }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click='showEdit(@json($courseEditData))'
                                            aria-label="Ubah mata kuliah {{ $course->name }}"
                                            title="Ubah mata kuliah"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant transition-colors duration-150 hover:bg-primary-container hover:text-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer"
                                        >
                                            <x-icon name="edit" class="text-[16px]" />
                                        </button>
                                        <form method="POST" action="{{ route('admin.study-programs.courses.destroy', [$program, $course]) }}" onsubmit="return confirm('Hapus mata kuliah ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus mata kuliah {{ $course->name }}" title="Hapus mata kuliah" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] border border-outline-variant text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                                <x-icon name="delete" class="text-[16px]" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center">
                                    <div class="mx-auto flex max-w-md flex-col items-center gap-2">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                                            <x-icon name="menu_book" class="text-[22px]" />
                                        </div>
                                        <p class="font-label text-label-lg text-on-surface">Belum ada mata kuliah inti</p>
                                        <p class="font-body text-body-md text-on-surface-variant">Tambahkan mata kuliah agar struktur kurikulum tampil di halaman publik.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Daftar kartu mobile --}}
            <div class="flex flex-col gap-3 p-4 lg:hidden">
                @forelse ($courses as $course)
                    @php
                        $courseEditData = [
                            'id' => $course->id,
                            'code' => $course->code,
                            'name' => $course->name,
                            'semester' => $course->semester,
                            'credits' => $course->credits,
                            'credit_breakdown' => $course->credit_breakdown,
                            'updateUrl' => route('admin.study-programs.courses.update', [$program, $course]),
                        ];
                    @endphp
                    <article class="flex flex-col gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-mono-sm text-primary">{{ $course->code }}</span>
                            <span class="font-mono text-mono-sm text-on-surface-variant">{{ $course->credit_label }}</span>
                        </div>
                        <h3 class="font-label text-label-lg text-on-surface">{{ $course->name }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant">Semester {{ $course->semester }}</p>
                        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-outline-variant pt-3">
                            <button
                                type="button"
                                @click='showEdit(@json($courseEditData))'
                                class="rounded-[8px] border border-outline-variant px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer"
                            >
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.study-programs.courses.destroy', [$program, $course]) }}" onsubmit="return confirm('Hapus mata kuliah ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-[8px] border border-outline-variant bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-outline-variant p-8 text-center">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-primary">
                            <x-icon name="menu_book" class="text-[22px]" />
                        </div>
                        <p class="font-label text-label-lg text-on-surface">Belum ada mata kuliah inti</p>
                        <p class="font-body text-body-md text-on-surface-variant">Tambahkan mata kuliah agar struktur kurikulum tampil di halaman publik.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Hapus program studi --}}
        <div class="flex flex-col gap-3 rounded-lg border border-error/20 bg-surface-container-lowest p-4 lg:flex-row lg:items-center lg:justify-between lg:p-5">
            <div class="flex flex-col gap-0.5">
                <h2 class="font-label text-label-lg text-on-surface">Hapus program studi ini</h2>
                <p class="font-body text-body-md text-on-surface-variant">Program studi beserta seluruh mata kuliahnya akan dihapus permanen.</p>
            </div>
            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini beserta seluruh mata kuliahnya? Tindakan ini tidak dapat dibatalkan.')" class="shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] border border-error/30 bg-error-container px-4 py-2 font-label text-label-md text-on-error-container transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error lg:w-auto cursor-pointer">
                    <x-icon name="delete" class="text-[18px]" />
                    <span>Hapus Program Studi</span>
                </button>
            </form>
        </div>

        {{-- Modal Mata Kuliah --}}
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="course-modal-title">
            <div class="absolute inset-0 bg-on-surface/50" @click="close()" aria-hidden="true"></div>
            <div
                x-show="open"
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="translate-y-4 opacity-0 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100"
                x-transition:leave-end="translate-y-4 opacity-0 sm:translate-y-0 sm:scale-95"
                class="relative z-10 flex max-h-[90vh] w-full max-w-lg flex-col overflow-y-auto rounded-t-xl border border-outline-variant bg-surface-container-lowest shadow-[0_8px_24px_-6px_rgba(15,92,90,0.25)] sm:rounded-xl"
            >
                <div class="flex items-center justify-between gap-3 border-b border-outline-variant px-5 py-4">
                    <h2 id="course-modal-title" class="font-headline text-headline-sm text-on-surface" x-text="heading">Tambah Mata Kuliah</h2>
                    <button type="button" @click="close()" aria-label="Tutup formulir mata kuliah" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <x-icon name="close" class="text-[18px]" />
                    </button>
                </div>

                <form method="POST" :action="action" class="flex flex-col gap-4 p-5" novalidate>
                    @csrf
                    <template x-if="mode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="form" :value="mode === 'create' ? 'create' : 'edit-' + fields.id">

                    @if ($isCourseError)
                        @if ($errors->any())
                            <div role="alert" class="flex items-start gap-2.5 rounded-[8px] border border-error/20 bg-error-container p-3 text-on-error-container">
                                <x-icon name="error" class="mt-0.5 shrink-0 text-[18px]" />
                                <ul class="list-inside list-disc font-body text-body-md">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endif

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                        <label class="flex flex-col gap-1 sm:col-span-4">
                            <span class="{{ $labelClass }}">Kode <span class="text-error" aria-hidden="true">*</span></span>
                            <input type="text" name="code" x-model="fields.code" placeholder="BD-104" required maxlength="30" class="{{ $inputBase }} font-mono text-mono-sm">
                            @if ($isCourseError)
                                @error('code')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </label>

                        <label class="flex flex-col gap-1 sm:col-span-8">
                            <span class="{{ $labelClass }}">Nama Mata Kuliah <span class="text-error" aria-hidden="true">*</span></span>
                            <input type="text" name="name" x-model="fields.name" placeholder="Asuhan Kebidanan Kehamilan Fisiologis" required maxlength="180" class="{{ $inputBase }}">
                            @if ($isCourseError)
                                @error('name')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </label>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                        <label class="flex flex-col gap-1 sm:col-span-4">
                            <span class="{{ $labelClass }}">Semester <span class="text-error" aria-hidden="true">*</span></span>
                            <select name="semester" x-model.number="fields.semester" required class="{{ $inputBase }}">
                                @for ($semester = 1; $semester <= 6; $semester++)
                                    <option value="{{ $semester }}">Semester {{ $semester }}</option>
                                @endfor
                            </select>
                            @if ($isCourseError)
                                @error('semester')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </label>

                        <label class="flex flex-col gap-1 sm:col-span-4">
                            <span class="{{ $labelClass }}">Bobot SKS <span class="text-error" aria-hidden="true">*</span></span>
                            <input type="number" name="credits" x-model.number="fields.credits" min="1" max="8" step="1" required class="{{ $inputBase }}">
                            @if ($isCourseError)
                                @error('credits')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </label>

                        <label class="flex flex-col gap-1 sm:col-span-4">
                            <span class="{{ $labelClass }}">Rincian T/P</span>
                            <input type="text" name="credit_breakdown" x-model="fields.credit_breakdown" placeholder="2T / 2P" maxlength="50" class="{{ $inputBase }}">
                            @if ($isCourseError)
                                @error('credit_breakdown')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </label>
                    </div>

                    <p class="font-label text-label-sm text-on-surface-variant">Rincian teori/praktik bersifat opsional, misalnya <span class="font-mono">2T / 2P</span>.</p>

                    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-4 sm:flex-row sm:justify-end">
                        <button type="button" @click="close()" class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            Batal
                        </button>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-4 py-2 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <x-icon name="save" class="text-[18px]" />
                            <span>Simpan Mata Kuliah</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
