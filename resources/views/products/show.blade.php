@extends('layouts.store')

@section('title', $product->name.' — PetStore')
@section('meta_description', $product->description)

@section('content')
    <section class="section-space product-detail-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb mb-4">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index') }}">Products</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('categories.show', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $product->name }}</span>
            </nav>

            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-6">
                    <div class="product-detail-image-wrap">
                        <img
                            class="product-detail-image"
                            src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg') }}"
                            alt="{{ $product->name }}"
                            width="640"
                            height="480"
                        >
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="product-detail-copy">
                        <a class="product-detail-category" href="{{ route('categories.show', ['category' => $product->category->slug]) }}">
                            {{ $product->category->name }}
                        </a>
                        <h1 class="product-detail-title">{{ $product->name }}</h1>
                        <p class="product-detail-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                        <div class="product-detail-stock {{ $product->stock > 0 ? 'is-available' : 'is-unavailable' }}">
                            <span class="stock-indicator" aria-hidden="true"></span>
                            @if ($product->stock > 0)
                                Tersedia · {{ $product->stock }} stok
                            @else
                                Stok habis
                            @endif
                        </div>

                        <div class="product-detail-divider"></div>
                        <h2 class="product-description-heading">Tentang produk</h2>
                        <p class="product-detail-description">{{ $product->description }}</p>

                        <div class="product-purchase-panel">
                            <label class="form-label" for="productQuantity">Jumlah</label>
                            <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                                <input
                                    class="form-control product-quantity-input"
                                    id="productQuantity"
                                    type="number"
                                    min="1"
                                    max="{{ max(1, $product->stock) }}"
                                    value="1"
                                    aria-label="Jumlah produk"
                                    @disabled($product->stock < 1)
                                >
                                <button
                                    class="btn btn-pet-primary product-add-button"
                                    type="button"
                                    disabled
                                    title="Fitur keranjang tersedia pada Tahap 6"
                                >
                                    Tambah ke keranjang
                                </button>
                            </div>
                            <p class="product-cart-note">Fitur keranjang akan tersedia pada tahap berikutnya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
