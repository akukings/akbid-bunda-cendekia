@php
    $showClose = $showClose ?? false;
    $user = auth()->user();
@endphp

<div class="flex h-full flex-col justify-between overflow-y-auto">
    <div>
        <div class="flex h-20 items-center gap-3 border-b border-outline-variant px-6">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[8px] bg-primary text-on-primary">
                <x-icon name="health_and_safety" class="text-[20px]" />
            </span>
            <div class="flex min-w-0 flex-1 flex-col">
                <span class="font-headline text-label-lg leading-tight text-on-surface">Panel Admin</span>
                <span class="font-label text-label-sm text-secondary">Bunda Cendekia</span>
            </div>
            @if ($showClose)
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu sidebar admin" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-[8px] border border-outline-variant text-on-surface-variant hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="close" class="text-[18px]" />
                </button>
            @endif
        </div>

        @include('partials.admin-nav')
    </div>

    <div class="flex flex-col gap-3 border-t border-outline-variant p-4">
        @if ($user)
            <div class="flex items-center gap-3 px-2 py-1">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary-container font-label text-label-md text-on-secondary-container">
                    {{ $user->initials }}
                </span>
                <div class="flex min-w-0 flex-col">
                    <span class="truncate font-label text-label-md text-on-surface">{{ $user->name }}</span>
                    <span class="truncate font-label text-label-sm text-on-surface-variant">{{ $user->email }}</span>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-[8px] px-3.5 py-2 text-left font-label text-label-md text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error cursor-pointer">
                <x-icon name="logout" class="text-[18px]" />
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
