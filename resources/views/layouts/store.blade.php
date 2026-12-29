<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#103a2b">
    <meta name="description" content="@yield('meta_description', 'Kebutuhan hewan peliharaan pilihan untuk menemani hari-hari mereka.')">
    <title>@yield('title', 'PetStore — kebutuhan terbaik untuk sahabatmu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-site-navbar />

    <main>
        <div class="container pt-3">
            <x-alert />
        </div>
        @yield('content')
    </main>

    <x-site-footer />
</body>
</html>
