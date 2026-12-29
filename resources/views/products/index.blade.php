@extends('layouts.store')

@section('title', 'Semua Produk — PetStore')
@section('meta_description', 'Cari dan filter perlengkapan serta kebutuhan hewan peliharaan dari PetStore.')

@section('content')
    <section class="catalog-hero">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Products</span>
            </nav>
            <span class="section-kicker">Katalog PetStore</span>
            <h1 class="section-title">Temukan kebutuhan sahabatmu</h1>
            <p class="section-subtitle">Cari pilihan yang cocok berdasarkan nama, kategori, dan kisaran harga.</p>
        </div>
    </section>

    <section class="section-space catalog-section">
        <div class="container">
            <x-product-filters
                :categories="$categories"
                :filters="$filters"
                :action="route('products.index')"
            />

            <div class="catalog-results-heading d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <h2 class="h5 mb-0">Semua produk</h2>
                <span class="catalog-count">{{ $products->total() }} produk ditemukan</span>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                @forelse ($products as $product)
                    <div class="col">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="catalog-empty">
                            <span class="catalog-empty-icon" aria-hidden="true">🐾</span>
                            <h2 class="h5">Produk belum ditemukan</h2>
                            <p>Coba ubah kata pencarian atau kisaran harga yang dipilih.</p>
                            <a class="btn btn-pet-outline" href="{{ route('products.index') }}">Lihat semua produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="catalog-pagination">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
