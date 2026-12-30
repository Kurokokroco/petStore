@extends('layouts.store')

@section('title', 'Riwayat Pesanan — PetStore')
@section('meta_description', 'Lihat riwayat pesanan akun PetStore Anda.')

@section('content')
    <section class="account-section">
        <div class="container">
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-profile-mini">
                        <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </div>
                    </div>
                    <nav class="account-menu" aria-label="Navigasi akun">
                        <a href="{{ route('account.dashboard') }}">Ringkasan</a>
                        <a class="is-active" href="{{ route('account.orders') }}">Riwayat pesanan</a>
                        <a href="{{ route('account.profile') }}">Profil</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Akun saya</span>
                        <h1 class="section-title">Riwayat pesanan</h1>
                    </div>

                    <div class="account-panel">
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
                                            <small>{{ $order->created_at->format('d M Y, H:i') }}</small>
                                        </div>
                                        <span class="account-status status-{{ $order->status }}">{{ $order->status }}</span>
                                        <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                                    </a>
                                @endforeach
                            </div>

                            @if ($orders->hasPages())
                                <div class="catalog-pagination">
                                    {{ $orders->links('pagination::bootstrap-5') }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
