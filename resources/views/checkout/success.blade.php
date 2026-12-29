@extends('layouts.store')

@section('title', 'Pesanan Berhasil — PetStore')
@section('meta_description', 'Konfirmasi pesanan PetStore Anda.')

@section('content')
    <section class="checkout-success-section">
        <div class="container">
            <div class="checkout-success-card">
                <div class="checkout-success-icon" aria-hidden="true">✓</div>
                <span class="section-kicker">Pesanan diterima</span>
                <h1 class="section-title">Terima kasih atas pesananmu</h1>
                <p class="section-subtitle">Pesananmu telah tersimpan dan akan diproses sesuai status yang tertera.</p>

                <div class="checkout-success-number">
                    <span>Nomor pesanan</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="checkout-success-details">
                    <div>
                        <span>Penerima</span>
                        <strong>{{ $order->recipient_name }}</strong>
                    </div>
                    <div>
                        <span>Status pesanan</span>
                        <strong>{{ strtoupper($order->status) }}</strong>
                    </div>
                    <div>
                        <span>Metode pembayaran</span>
                        <strong>{{ str_replace('_', ' ', strtoupper($order->payment_method)) }}</strong>
                    </div>
                    <div>
                        <span>Total pembayaran</span>
                        <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <a class="btn btn-pet-primary" href="{{ route('home') }}">Kembali ke beranda</a>
                <a class="btn btn-pet-outline ms-sm-2 mt-2 mt-sm-0" href="{{ route('products.index') }}">Belanja lagi</a>
            </div>
        </div>
    </section>
@endsection
