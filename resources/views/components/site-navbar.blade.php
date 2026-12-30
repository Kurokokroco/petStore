<div class="announcement-bar">
    <div class="container d-flex align-items-center justify-content-center gap-2 py-2 text-center">
        <span aria-hidden="true">✦</span>
        <span>Kebutuhan pilihan untuk teman berbulu dan bersirip</span>
        <span aria-hidden="true">✦</span>
    </div>
</div>

<nav class="navbar navbar-expand-lg store-nav" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="PetStore, halaman utama">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 12.4c-2.6-2.2-6.3-.1-5.2 2.8.8 2.2 3.2 2 5.2 1.7 2 .3 4.4.5 5.2-1.7 1.1-2.9-2.6-5-5.2-2.8Z" fill="currentColor"/>
                    <ellipse cx="5.2" cy="8.1" rx="2" ry="2.6" transform="rotate(-24 5.2 8.1)" fill="currentColor"/>
                    <ellipse cx="10" cy="5.8" rx="2" ry="2.6" transform="rotate(-8 10 5.8)" fill="currentColor"/>
                    <ellipse cx="15" cy="5.8" rx="2" ry="2.6" transform="rotate(8 15 5.8)" fill="currentColor"/>
                    <ellipse cx="18.8" cy="8.1" rx="2" ry="2.6" transform="rotate(24 18.8 8.1)" fill="currentColor"/>
                </svg>
            </span>
            <span>PetStore</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storeNavigation" aria-controls="storeNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="storeNavigation">
            <ul class="navbar-nav mx-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#top">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
            </ul>

            <div class="nav-auth-actions d-flex flex-wrap gap-2">
                @guest
                    <a class="btn btn-pet-outline btn-auth-placeholder" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-pet-primary btn-auth-placeholder" href="{{ route('register') }}">Register</a>
                @else
                    <span class="navbar-user-name">{{ auth()->user()->name }}</span>
                    @if (auth()->user()->is_admin)
                        <a class="btn btn-pet-outline btn-auth-placeholder" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <a class="btn btn-pet-outline btn-auth-placeholder" href="{{ route('account.dashboard') }}">Akun</a>
                    <a class="btn btn-pet-outline btn-auth-placeholder" href="{{ route('cart.index') }}">Keranjang</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-pet-outline btn-auth-placeholder" type="submit">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>