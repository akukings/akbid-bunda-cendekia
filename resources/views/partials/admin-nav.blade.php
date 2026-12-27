@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
    $baseItem = 'flex items-center gap-3 rounded-[8px] px-3.5 py-2.5 font-label text-label-lg transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary';
    $inactiveItem = $baseItem.' text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface';
    $activeItem = $baseItem.' bg-primary-container text-on-primary-container';

    $menu = [
        [
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'route' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'can' => true,
        ],
        [
            'label' => 'Pengabdian',
            'icon' => 'volunteer_activism',
            'route' => route('admin.community-services.index'),
            'active' => request()->routeIs('admin.community-services.*'),
            'can' => true,
            'badge' => $adminServiceCount ?? 0,
        ],
        [
            'label' => 'Berita & Info',
            'icon' => 'newspaper',
            'route' => route('admin.news.index'),
            'active' => request()->routeIs('admin.news.*') || request()->routeIs('admin.announcements.*'),
            'can' => true,
        ],
        [
            'label' => 'Program Studi',
            'icon' => 'school',
            'route' => route('admin.study-programs.index'),
            'active' => request()->routeIs('admin.study-programs.*'),
            'can' => $isAdmin,
        ],
        [
            'label' => 'Fasilitas',
            'icon' => 'apartment',
            'route' => route('admin.facilities.index'),
            'active' => request()->routeIs('admin.facilities.*'),
            'can' => $isAdmin,
        ],
        [
            'label' => 'Profil Kampus',
            'icon' => 'account_balance',
            'route' => route('admin.campus-profile.edit'),
            'active' => request()->routeIs('admin.campus-profile.*'),
            'can' => $isAdmin,
        ],
        [
            'label' => 'Pengguna',
            'icon' => 'group',
            'route' => route('admin.users.index'),
            'active' => request()->routeIs('admin.users.*'),
            'can' => $isAdmin,
        ],
    ];
@endphp

<nav aria-label="Navigasi panel admin" class="flex flex-col gap-1 p-4">
    @foreach ($menu as $item)
        @continue(! $item['can'])

        <a
            href="{{ $item['route'] }}"
            @class([
                $activeItem => $item['active'],
                $inactiveItem => ! $item['active'],
                'justify-between' => isset($item['badge']),
            ])
            @if ($item['active']) aria-current="page" @endif
        >
            <span class="flex items-center gap-3">
                <x-icon :name="$item['icon']" class="text-[20px]" />
                <span>{{ $item['label'] }}</span>
            </span>
            @if (isset($item['badge']))
                <span class="rounded-full bg-primary px-2 py-0.5 font-label text-label-sm tabular-nums text-on-primary">{{ $item['badge'] }}</span>
            @endif
        </a>
    @endforeach
</nav>
