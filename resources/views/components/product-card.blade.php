@props(['product'])

<a class="product-card-link" href="{{ route('products.show', ['product' => $product->slug]) }}">
    <article class="product-card">
        <div class="product-image-wrap">
            <img
                class="product-image"
                src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg') }}"
                alt="{{ $product->name }}"
                loading="lazy"
                width="640"
                height="480"
            >
            <span class="product-badge">{{ $product->is_featured ? 'Pilihan pawrent' : $product->category->name }}</span>
        </div>
        <div class="product-content">
            <p class="product-category">{{ $product->category->name }}</p>
            <h3 class="product-name">{{ $product->name }}</h3>
            <div class="d-flex align-items-center justify-content-between gap-2">
                <p class="product-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                <span class="product-stock">Stok {{ $product->stock }}</span>
            </div>
        </div>
    </article>
</a>