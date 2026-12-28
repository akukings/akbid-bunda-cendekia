<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akademi Kebidanan Bunda Cendekia')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Akademi Kebidanan Bunda Cendekia — pendidikan vokasi D-III Kebidanan, berita akademik, dan kegiatan pengabdian masyarakat.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <a href="#konten" class="sr-only z-50 rounded-[8px] bg-primary px-4 py-2 font-label text-label-lg text-on-primary focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        @hasSection('mobile_header')
            @yield('mobile_header')
            @include('partials.site-header', ['headerClass' => 'hidden lg:block'])
        @else
            @include('partials.site-header')
        @endif

        @if (session('success'))
            <x-flash-popup type="success" :message="session('success')" />
        @endif

        <main id="konten" class="flex-1">
            @yield('content')
        </main>

        @include('partials.site-footer')
    </div>
</body>
</html>
