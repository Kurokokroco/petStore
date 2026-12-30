@extends('layouts.store')

@section('title', 'Profil Akun — PetStore')
@section('meta_description', 'Perbarui informasi profil akun PetStore Anda.')

@section('content')
    <section class="account-section">
        <div class="container">
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-profile-mini">
                        <span class="account-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <small>{{ $user->email }}</small>
                        </div>
                    </div>
                    <nav class="account-menu" aria-label="Navigasi akun">
                        <a href="{{ route('account.dashboard') }}">Ringkasan</a>
                        <a href="{{ route('account.orders') }}">Riwayat pesanan</a>
                        <a class="is-active" href="{{ route('account.profile') }}">Profil</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Akun saya</span>
                        <h1 class="section-title">Informasi profil</h1>
                    </div>

                    <div class="account-panel profile-panel">
                        <form method="POST" action="{{ route('account.profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label class="form-label" for="profileName">Nama lengkap</label>
                                <input
                                    class="form-control"
                                    id="profileName"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $user->name) }}"
                                    maxlength="255"
                                    required
                                >
                                @error('name')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="profileEmail">Email</label>
                                <input
                                    class="form-control"
                                    id="profileEmail"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $user->email) }}"
                                    maxlength="255"
                                    required
                                >
                                @error('email')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn btn-pet-primary" type="submit">Simpan perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
