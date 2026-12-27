@php
    $headerClass = $headerClass ?? '';
    $user = auth()->user();
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="{{ $headerClass }} sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest">
    <div class="mx-auto flex h-16 max-w-[1240px] items-center justify-between gap-4 px-4 lg:h-20 lg:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 rounded-[8px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[8px] bg-primary text-on-primary lg:h-10 lg:w-10">
                <x-icon name="health_and_safety" class="text-[20px] lg:text-[22px]" />
            </span>
            <span class="flex flex-col">
                <span class="font-headline text-label-lg leading-tight text-on-surface lg:text-headline-sm">Akademi Kebidanan</span>
                <span class="font-label text-label-sm text-secondary lg:text-label-md">Bunda Cendekia</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-7 lg:flex xl:gap-8">
            @php
                $navItems = [
                    ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
                    ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
                    ['label' => 'Pengumuman', 'href' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
                    ['label' => 'Pengabdian', 'href' => route('community-services.index'), 'active' => request()->routeIs('community-services.*')],
                    ['label' => 'Program Studi', 'href' => route('home').'#program-studi', 'active' => false],
                    ['label' => 'Fasilitas', 'href' => route('home').'#fasilitas', 'active' => false],
                ];
            @endphp

            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" @class([
                    'rounded-sm border-b-2 py-1 font-label text-label-lg transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                    'border-primary text-primary' => $item['active'],
                    'border-transparent text-on-surface-variant hover:text-primary' => ! $item['active'],
                ]) @if ($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:px-5 lg:py-2.5 lg:text-label-lg">
                    <x-icon name="dashboard" class="hidden text-[18px] lg:inline" />
                    <span>Panel Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:px-5 lg:py-2.5 lg:text-label-lg">
                    <x-icon name="login" class="hidden text-[18px] lg:inline" />
                    <span>Masuk</span>
                </a>
            @endauth

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu navigasi" class="inline-flex h-9 w-9 items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest text-on-surface transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden">
                <x-icon name="menu" x-show="!open" class="text-[20px]" />
                <x-icon name="close" x-show="open" x-cloak class="text-[20px]" />
            </button>
        </div>
    </div>

    <div id="menu-mobile" x-show="open" x-cloak x-transition.origin.top.duration.200ms @click.outside="open = false" class="absolute inset-x-0 top-full border-b border-outline-variant bg-surface-container-lowest px-4 pb-4 pt-2 shadow-[0_8px_24px_-6px_rgba(15,92,90,0.12)] lg:hidden">
        <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" @click="open = false" @class([
                    'flex items-center justify-between rounded-[8px] px-3 py-2.5 font-label text-label-lg transition-colors duration-150',
                    'bg-primary-container text-on-primary-container' => $item['active'],
                    'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' => ! $item['active'],
                ])>
                    <span>{{ $item['label'] }}</span>
                    <x-icon name="chevron_right" class="text-[18px]" />
                </a>
            @endforeach

            @auth
                <a href="{{ route('admin.dashboard') }}" class="mt-2 inline-flex items-center justify-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-low px-4 py-2.5 font-label text-label-lg text-primary">
                    <x-icon name="dashboard" class="text-[18px]" />
                    <span>Buka Panel Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary">
                    <x-icon name="login" class="text-[18px]" />
                    <span>Masuk ke Panel Admin</span>
                </a>
            @endauth
        </nav>
    </div>
</header>
