<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#103a2b">
    <title>@yield('title', 'Admin — PetStore')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="navbar-brand admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark" aria-hidden="true">🐾</span>
            <span>PetStore</span>
        </a>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" class="@yield('nav-dashboard')">Ringkasan</a>
            <a href="{{ route('admin.products.index') }}" class="@yield('nav-products')">Produk</a>
            <a href="{{ route('admin.categories.index') }}" class="@yield('nav-categories')">Kategori</a>
            <a href="{{ route('admin.orders.index') }}" class="@yield('nav-orders')">Pesanan</a>
            <a href="{{ route('admin.users.index') }}" class="@yield('nav-users')">Pengguna</a>
        </nav>
        <div class="admin-sidebar-footer">
            <a href="{{ route('home') }}">Lihat toko</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <div class="admin-shell">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu admin">☰</button>
            <div>
                <strong>Admin PetStore</strong>
                <small>{{ auth()->user()->name }}</small>
            </div>
        </header>
        <main class="admin-main">
            <div class="container-fluid">
                <x-alert />
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
