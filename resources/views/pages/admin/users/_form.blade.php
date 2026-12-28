@php
    $isEdit = $user->exists;
    $isSelf = $isEdit && $user->is(auth()->user());
    $selectedRole = old('role', $user->role ?? \App\Models\User::ROLE_EDITOR);
    $inputBase = 'w-full rounded-[8px] border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $labelClass = 'font-label text-label-md text-on-surface';
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="flex flex-col gap-5 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 lg:gap-6 lg:rounded-xl lg:p-8"
    x-data="{ submitting: false, showPassword: false, showPasswordConfirmation: false }"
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

    {{-- Baris 1: Nama + Email --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-5">
        <label class="flex flex-col gap-1 lg:col-span-6">
            <span class="{{ $labelClass }}">Nama Lengkap <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                placeholder="Contoh: Siti Aminah, S.Kom."
                required
                maxlength="120"
                autocomplete="name"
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

        <label class="flex flex-col gap-1 lg:col-span-6">
            <span class="{{ $labelClass }}">Email Institusi <span class="text-error" aria-hidden="true">*</span></span>
            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                placeholder="Contoh: nama@bundacendekia.ac.id"
                required
                maxlength="150"
                autocomplete="email"
                @class([
                    $inputBase,
                    'border-error' => $errors->has('email'),
                    'border-outline-variant' => ! $errors->has('email'),
                ])
            >
            <span class="font-label text-label-sm text-on-surface-variant">Email digunakan untuk masuk ke panel admin.</span>
            @error('email')
                <span class="font-label text-label-sm text-error">{{ $message }}</span>
            @enderror
        </label>
    </div>

    {{-- Baris 2: Peran --}}
    <label class="flex flex-col gap-1 lg:max-w-sm">
        <span class="{{ $labelClass }}">Peran Pengguna <span class="text-error" aria-hidden="true">*</span></span>
        @if ($isSelf)
            <select disabled class="{{ $inputBase }} border-outline-variant bg-surface-container-low text-on-surface-variant">
                <option selected>{{ \App\Models\User::roleOptions()[$selectedRole] ?? 'Admin' }}</option>
            </select>
            <input type="hidden" name="role" value="{{ $selectedRole }}">
            <span class="font-label text-label-sm text-on-surface-variant">Anda tidak dapat menurunkan peran akun sendiri.</span>
        @else
            <select
                name="role"
                required
                @class([
                    $inputBase,
                    'border-error' => $errors->has('role'),
                    'border-outline-variant' => ! $errors->has('role'),
                ])
            >
                @foreach (\App\Models\User::roleOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <span class="font-label text-label-sm text-on-surface-variant">Admin dapat mengelola seluruh modul, editor hanya berita, pengumuman, dan pengabdian.</span>
        @endif
        @error('role')
            <span class="font-label text-label-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    {{-- Baris 3: Kata Sandi --}}
    <div class="flex flex-col gap-3 border-t border-outline-variant pt-4 lg:pt-5">
        <div class="flex flex-col gap-0.5">
            <h2 class="font-label text-label-lg text-on-surface">{{ $isEdit ? 'Ubah Kata Sandi (Opsional)' : 'Kata Sandi' }}</h2>
            <p class="font-body text-body-md text-on-surface-variant">
                {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengubah kata sandi pengguna.' : 'Minimal 8 karakter. Bagikan kata sandi ini secara aman kepada pengguna.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
            <label class="flex flex-col gap-1">
                <span class="{{ $labelClass }}">Kata Sandi {{ $isEdit ? '' : '*' }}</span>
                <div class="relative flex items-center">
                    <input
                        type="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
                        @required(! $isEdit)
                        autocomplete="new-password"
                        @class([
                            $inputBase.' pr-10',
                            'border-error' => $errors->has('password'),
                            'border-outline-variant' => ! $errors->has('password'),
                        ])
                    >
                    <button
                        type="button"
                        @click.prevent="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        aria-label="Tampilkan kata sandi"
                        class="absolute right-3 rounded-sm text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                    >
                        <x-icon name="visibility" x-show="!showPassword" class="cursor-pointer text-[18px]" />
                        <x-icon name="visibility_off" x-show="showPassword" x-cloak class="cursor-pointer text-[18px]" />
                    </button>
                </div>
                @error('password')
                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1">
                <span class="{{ $labelClass }}">Konfirmasi Kata Sandi {{ $isEdit ? '' : '*' }}</span>
                <div class="relative flex items-center">
                    <input
                        type="password"
                        name="password_confirmation"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        placeholder="Ulangi kata sandi"
                        @required(! $isEdit)
                        autocomplete="new-password"
                        class="{{ $inputBase }} border-outline-variant pr-10"
                    >
                    <button
                        type="button"
                        @click.prevent="showPasswordConfirmation = !showPasswordConfirmation"
                        :aria-label="showPasswordConfirmation ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                        aria-label="Tampilkan konfirmasi kata sandi"
                        class="absolute right-3 rounded-sm text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                    >
                        <x-icon name="visibility" x-show="!showPasswordConfirmation" class="cursor-pointer text-[18px]" />
                        <x-icon name="visibility_off" x-show="showPasswordConfirmation" x-cloak class="cursor-pointer text-[18px]" />
                    </button>
                </div>
            </label>
        </div>
    </div>

    {{-- Tombol aksi --}}
    <div class="flex flex-col-reverse gap-2 border-t border-outline-variant pt-4 lg:flex-row lg:items-center lg:justify-end lg:gap-3 lg:pt-5">
        <a href="{{ route('admin.users.index') }}" class="inline-flex w-full items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:w-auto">
            Batal
        </a>
        <button
            type="submit"
            :disabled="submitting"
            class="inline-flex w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 lg:w-auto cursor-pointer"
        >
            <x-icon name="save" class="text-[18px]" />
            <span x-text="submitting ? 'Menyimpan...' : '{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}'">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
        </button>
    </div>
</form>
