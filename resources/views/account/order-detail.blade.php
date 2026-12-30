@extends('layouts.store')

@section('title', 'Detail Pesanan '.$order->order_number.' — PetStore')

@section('content')
    <section class="account-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="{{ route('account.dashboard') }}">Akun</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('account.orders') }}">Riwayat pesanan</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $order->order_number }}</span>
            </nav>

            <div class="account-panel order-detail-panel">
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-3 mb-4">
                    <div>
                        <span class="section-kicker">Detail pesanan</span>
                        <h1 class="h3 mt-2 mb-1">{{ $order->order_number }}</h1>
                        <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                    </div>
                    <span class="account-status status-{{ $order->status }}">{{ $order->status }}</span>
                </div>

                <div class="order-detail-grid">
                    <div>
                        <span class="order-detail-label">Penerima</span>
                        <strong>{{ $order->recipient_name }}</strong>
                        <p>{{ $order->phone }}</p>
                    </div>
                    <div>
                        <span class="order-detail-label">Alamat pengiriman</span>
                        <p>{{ $order->shipping_address }}</p>
                    </div>
                    <div>
                        <span class="order-detail-label">Metode pembayaran</span>
                        <strong>{{ str_replace('_', ' ', $order->payment_method) }}</strong>
                    </div>
                    <div>
                        <span class="order-detail-label">Catatan</span>
                        <p>{{ $order->notes ?: '-' }}</p>
                    </div>
                </div>

                <div class="order-detail-items">
                    @foreach ($order->items as $item)
                        <div class="order-detail-item">
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <small>{{ $item->quantity }} × Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}</small>
                            </div>
                            <strong>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="order-detail-total">
                    <span>Total pembayaran</span>
                    <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </section>
@endsection
