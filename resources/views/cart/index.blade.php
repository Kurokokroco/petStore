@extends('layouts.store')

@section('title', 'Keranjang Belanja — PetStore')
@section('meta_description', 'Kelola produk pilihan dan jumlah belanjaan Anda di keranjang PetStore.')

@section('content')
    <section class="cart-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index') }}">Products</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Keranjang</span>
            </nav>

            <div class="cart-heading">
                <span class="section-kicker">Belanjaanmu</span>
                <h1 class="section-title">Keranjang</h1>
            </div>

            @if ($items->isEmpty())
                <div class="cart-empty">
                    <span class="cart-empty-icon" aria-hidden="true">🐾</span>
                    <h2 class="h5">Keranjang masih kosong</h2>
                    <p class="text-muted">Temukan kebutuhan yang cocok untuk sahabatmu.</p>
                    <a class="btn btn-pet-primary" href="{{ route('products.index') }}">Mulai belanja</a>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="cart-items">
                            @foreach ($items as $item)
                                @php
                                    $lineTotal = (float) $item->product->price * $item->quantity;
                                @endphp
                                <article class="cart-item">
                                    <a class="cart-item-image-link" href="{{ route('products.show', ['product' => $item->product->slug]) }}">
                                        <img
                                            class="cart-item-image"
                                            src="{{ $item->product->image_path ? asset('storage/'.$item->product->image_path) : asset('images/product-placeholder.svg') }}"
                                            alt="{{ $item->product->name }}"
                                            width="160"
                                            height="160"
                                        >
                                    </a>

                                    <div class="cart-item-info">
                                        <a class="cart-item-category" href="{{ route('categories.show', ['category' => $item->product->category->slug]) }}">
                                            {{ $item->product->category->name }}
                                        </a>
                                        <a class="cart-item-name" href="{{ route('products.show', ['product' => $item->product->slug]) }}">
                                            {{ $item->product->name }}
                                        </a>
                                        <p class="cart-item-price">Rp{{ number_format((float) $item->product->price, 0, ',', '.') }}</p>
                                    </div>

                                    <div class="cart-item-actions">
                                        <form method="POST" action="{{ route('cart.items.update', ['cartItem' => $item]) }}" class="cart-update-form">
                                            @csrf
                                            @method('PATCH')
                                            <label class="form-label" for="quantity-{{ $item->id }}">Jumlah</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input
                                                    class="form-control cart-quantity-input"
                                                    id="quantity-{{ $item->id }}"
                                                    name="quantity"
                                                    type="number"
                                                    min="1"
                                                    max="{{ $item->product->stock }}"
                                                    value="{{ $item->quantity }}"
                                                >
                                                <button class="btn btn-pet-outline cart-update-button" type="submit">Update</button>
                                            </div>
                                        </form>

                                        <form method="POST" action="{{ route('cart.items.destroy', ['cartItem' => $item]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="cart-remove-button" type="submit">Hapus</button>
                                        </form>
                                    </div>

                                    <p class="cart-line-total">Rp{{ number_format($lineTotal, 0, ',', '.') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <aside class="cart-summary">
                            <h2 class="h5">Ringkasan pesanan</h2>
                            <div class="cart-summary-row">
                                <span>Subtotal</span>
                                <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            <div class="cart-summary-row">
                                <span>Pengiriman</span>
                                <strong>Dihitung saat checkout</strong>
                            </div>
                            <div class="cart-summary-total">
                                <span>Total</span>
                                <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            <button class="btn btn-pet-primary cart-checkout-button" type="button" disabled title="Checkout tersedia pada Tahap 7">
                                Lanjut ke checkout
                            </button>
                        </aside>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
