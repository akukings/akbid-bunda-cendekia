<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Akademi Kebidanan Bunda Cendekia')</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <div class="min-h-screen bg-surface lg:flex" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <aside class="sticky top-0 hidden h-screen w-[260px] shrink-0 border-r border-outline-variant bg-surface-container-lowest lg:block">
            @include('partials.admin-sidebar')
        </aside>

        {{-- Drawer sidebar mobile --}}
        <div class="fixed inset-0 z-50 lg:hidden" x-show="sidebarOpen" x-cloak>
            <div class="absolute inset-0 bg-on-surface/50" @click="sidebarOpen = false" aria-hidden="true"></div>
            <aside
                x-show="sidebarOpen"
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative z-10 h-full w-[260px] max-w-[85vw] border-r border-outline-variant bg-surface-container-lowest shadow-[0_8px_24px_-6px_rgba(15,92,90,0.2)]"
                role="dialog"
                aria-modal="true"
                aria-label="Menu panel admin"
            >
                @include('partials.admin-sidebar', ['showClose' => true])
            </aside>
        </div>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-outline-variant bg-surface-container-lowest lg:hidden">
                @hasSection('mobile_header')
                    @yield('mobile_header')
                @else
                    <div class="flex h-16 items-center justify-between gap-2 px-4">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <button type="button" @click="sidebarOpen = true" aria-label="Buka menu sidebar admin" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <x-icon name="menu" class="text-[20px]" />
                            </button>
                            <div class="flex min-w-0 flex-col">
                                <span class="truncate font-headline text-label-lg leading-tight text-on-surface">Panel Admin</span>
                                <span class="truncate font-label text-label-sm text-secondary">@yield('mobile_title', 'Dashboard')</span>
                            </div>
                        </div>
                        @hasSection('mobile_action')
                            @yield('mobile_action')
                        @endif
                    </div>
                @endif
            </header>

            <main class="flex min-w-0 flex-1 flex-col gap-4 px-4 py-6 lg:gap-6 lg:p-8">
                @if (session('success'))
                    @include('partials.flash')
                @endif

                @if (session('error'))
                    <div role="alert" class="flex items-start gap-2.5 rounded-[8px] border border-error/20 bg-error-container p-3.5 text-on-error-container">
                        <x-icon name="error" class="mt-0.5 shrink-0 text-[20px]" />
                        <p class="flex-1 font-body text-body-md">{{ session('error') }}</p>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
