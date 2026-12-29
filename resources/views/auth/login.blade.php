@extends('layouts.store')

@section('title', 'Masuk Akun — PetStore')
@section('meta_description', 'Masuk ke akun PetStore untuk melanjutkan pengalaman berbelanja.')

@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-icon" aria-hidden="true">⌂</div>
                <h1 class="auth-title">Masuk ke PetStore</h1>
                <p class="auth-subtitle">Lanjutkan belanja kebutuhan sahabatmu.</p>

                <form class="auth-form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="loginEmail">Email</label>
                        <input
                            class="form-control"
                            id="loginEmail"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="loginPassword">Password</label>
                        <input
                            class="form-control"
                            id="loginPassword"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            maxlength="255"
                            required
                        >
                        @error('password')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" id="rememberLogin" name="remember" type="checkbox" value="1">
                        <label class="form-check-label auth-check" for="rememberLogin">Ingat saya di perangkat ini</label>
                    </div>

                    <button class="btn btn-pet-primary auth-submit" type="submit">Masuk</button>
                </form>

                <p class="auth-subtitle mt-4 mb-0 text-center">
                    Belum punya akun?
                    <a class="auth-link" href="{{ route('register') }}">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </section>
@endsection
