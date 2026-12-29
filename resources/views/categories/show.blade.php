@extends('layouts.store')

@section('title', $category->name.' — Kategori PetStore')
@section('meta_description', $category->description ?: 'Temukan kebutuhan pilihan untuk '.$category->name.' di PetStore.')

@section('content')
    <section class="catalog-hero">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index') }}">Products</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $category->name }}</span>
            </nav>
            <span class="section-kicker">Jelajahi kategori</span>
            <h1 class="section-title">{{ $category->name }}</h1>
            <p class="section-subtitle">{{ $category->description ?: 'Pilihan produk untuk menemani kebutuhan '.$category->name.'.' }}</p>
        </div>
    </section>

    <section class="section-space catalog-section">
        <div class="container">
            <x-product-filters
                :categories="$categories"
                :filters="$filters"
                :category="$category"
                :action="route('categories.show', ['category' => $category->slug])"
            />

            <div class="catalog-results-heading d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <h2 class="h5 mb-0">Produk {{ $category->name }}</h2>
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
                            <h2 class="h5">Belum ada produk di kategori ini</h2>
                            <p>Coba ubah kata pencarian atau lihat kategori lainnya.</p>
                            <a class="btn btn-pet-outline" href="{{ route('products.index') }}">Jelajahi semua produk</a>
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
