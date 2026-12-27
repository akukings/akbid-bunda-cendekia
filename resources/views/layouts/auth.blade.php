<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk Panel Admin — Akademi Kebidanan Bunda Cendekia')</title>
    <meta name="description" content="Masuk ke panel pengelola portal Akademi Kebidanan Bunda Cendekia.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    @yield('content')
</body>
</html>
