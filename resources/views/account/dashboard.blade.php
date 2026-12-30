@extends('layouts.store')

@section('title', 'Dashboard Akun — PetStore')
@section('meta_description', 'Kelola profil dan lihat riwayat pesanan PetStore Anda.')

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
                        <a class="is-active" href="{{ route('account.dashboard') }}">Ringkasan</a>
                        <a href="{{ route('account.orders') }}">Riwayat pesanan</a>
                        <a href="{{ route('account.profile') }}">Profil</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Dashboard pengguna</span>
                        <h1 class="section-title">Halo, {{ $user->name }}</h1>
                        <p class="section-subtitle">Ringkasan akun dan pesanan terakhirmu.</p>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <article class="account-stat-card">
                                <span class="account-stat-icon" aria-hidden="true">◫</span>
                                <div>
                                    <small>Total pesanan</small>
                                    <strong>{{ $orderCount }}</strong>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-6">
                            <article class="account-stat-card">
                                <span class="account-stat-icon" aria-hidden="true">Rp</span>
                                <div>
                                    <small>Total pembelanjaan selesai</small>
                                    <strong>Rp{{ number_format((float) $totalSpent, 0, ',', '.') }}</strong>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="account-panel">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <h2 class="h5 mb-0">Pesanan terbaru</h2>
                            <a class="section-link" href="{{ route('account.orders') }}">Lihat semua <span aria-hidden="true">&rarr;</span></a>
                        </div>

                        @if ($orders->isEmpty())
                            <div class="account-empty">
                                <p>Belum ada pesanan.</p>
                                <a class="btn btn-pet-outline" href="{{ route('products.index') }}">Mulai belanja</a>
                            </div>
                        @else
                            <div class="account-order-list">
                                @foreach ($orders as $order)
                                    <a class="account-order-row" href="{{ route('account.orders.show', ['order' => $order]) }}">
                                        <div>
                                            <strong>{{ $order->order_number }}</strong>
                                            <small>{{ $order->created_at->format('d M Y') }}</small>
                                        </div>
                                        <span class="account-status status-{{ $order->status }}">{{ $order->status }}</span>
                                        <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
