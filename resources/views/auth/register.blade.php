@extends('layouts.store')

@section('title', 'Daftar Akun — PetStore')
@section('meta_description', 'Buat akun PetStore untuk menikmati pengalaman berbelanja kebutuhan hewan peliharaan.')

@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="auth-card auth-card-wide">
                <div class="auth-icon" aria-hidden="true">♧</div>
                <h1 class="auth-title">Buat akun PetStore</h1>
                <p class="auth-subtitle">Daftar untuk menyimpan pilihan kebutuhan sahabatmu.</p>

                <form class="auth-form" method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="registerName">Nama lengkap</label>
                        <input
                            class="form-control"
                            id="registerName"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="registerEmail">Email</label>
                        <input
                            class="form-control"
                            id="registerEmail"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >
                        @error('email')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="registerPassword">Password</label>
                            <input
                                class="form-control"
                                id="registerPassword"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                maxlength="255"
                                required
                            >
                            @error('password')
                                <div class="auth-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="registerPasswordConfirmation">Konfirmasi password</label>
                            <input
                                class="form-control"
                                id="registerPasswordConfirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                maxlength="255"
                                required
                            >
                        </div>
                    </div>

                    <p class="auth-check mt-3 mb-3">Password minimal 8 karakter, dengan huruf besar, huruf kecil, dan angka.</p>

                    <button class="btn btn-pet-primary auth-submit" type="submit">Daftar sekarang</button>
                </form>

                <p class="auth-subtitle mt-4 mb-0 text-center">
                    Sudah punya akun?
                    <a class="auth-link" href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection
