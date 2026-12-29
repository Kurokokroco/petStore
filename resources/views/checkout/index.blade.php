@extends('layouts.store')

@section('title', 'Checkout — PetStore')
@section('meta_description', 'Selesaikan pesanan kebutuhan hewan peliharaan Anda di PetStore.')

@section('content')
    <section class="checkout-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Checkout</span>
            </nav>

            <div class="checkout-heading">
                <span class="section-kicker">Langkah terakhir</span>
                <h1 class="section-title">Checkout pesanan</h1>
            </div>

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="checkout-panel">
                            <h2 class="h5">Informasi penerima</h2>

                            @error('cart')
                                <div class="checkout-error">{{ $message }}</div>
                            @enderror

                            <div class="mb-3">
                                <label class="form-label" for="recipientName">Nama penerima</label>
                                <input
                                    class="form-control"
                                    id="recipientName"
                                    name="recipient_name"
                                    type="text"
                                    value="{{ old('recipient_name', auth()->user()->name) }}"
                                    maxlength="255"
                                    minlength="3"
                                    required
                                >
                                @error('recipient_name')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="recipientPhone">Nomor telepon</label>
                                <input
                                    class="form-control"
                                    id="recipientPhone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    maxlength="30"
                                    placeholder="Contoh: 081234567890"
                                    required
                                >
                                @error('phone')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="shippingAddress">Alamat lengkap</label>
                                <textarea
                                    class="form-control"
                                    id="shippingAddress"
                                    name="shipping_address"
                                    rows="4"
                                    maxlength="2000"
                                    minlength="10"
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos"
                                    required
                                >{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="orderNotes">Catatan pesanan <span class="text-muted">(opsional)</span></label>
                                <textarea
                                    class="form-control"
                                    id="orderNotes"
                                    name="notes"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Contoh: letakkan paket di depan pintu"
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="checkout-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <h2 class="h5">Metode pembayaran</h2>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                                    <span>
                                        <strong>Bayar di tempat</strong>
                                        <small>Pembayaran dilakukan saat pesanan diterima.</small>
                                    </span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                                    <span>
                                        <strong>Transfer bank</strong>
                                        <small>Instruksi pembayaran dikonfirmasi setelah pesanan dibuat.</small>
                                    </span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="e_wallet" @checked(old('payment_method') === 'e_wallet')>
                                    <span>
                                        <strong>E-wallet</strong>
                                        <small>Pembayaran diverifikasi setelah pesanan dibuat.</small>
                                    </span>
                                </label>
                            </div>
                            @error('payment_method')
                                <div class="checkout-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <aside class="checkout-summary">
                            <h2 class="h5">Ringkasan pesanan</h2>
                            <div class="checkout-product-list">
                                @foreach ($items as $item)
                                    @php
                                        $lineTotal = (float) $item->product->price * $item->quantity;
                                    @endphp
                                    <div class="checkout-product">
                                        <div>
                                            <strong>{{ $item->product->name }}</strong>
                                            <small>{{ $item->quantity }} × Rp{{ number_format((float) $item->product->price, 0, ',', '.') }}</small>
                                        </div>
                                        <strong>Rp{{ number_format($lineTotal, 0, ',', '.') }}</strong>
                                    </div>
                                @endforeach
                            </div>
                            <div class="checkout-summary-total">
                                <span>Total pembayaran</span>
                                <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            <button class="btn btn-pet-primary checkout-submit" type="submit">Buat pesanan</button>
                        </aside>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
