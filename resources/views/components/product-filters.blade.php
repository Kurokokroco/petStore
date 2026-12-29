@props(['categories', 'filters' => [], 'category' => null, 'action'])

<form class="catalog-filter" method="GET" action="{{ $action }}">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-6 col-xl-3">
            <label class="form-label" for="catalogSearch">Cari produk</label>
            <input
                class="form-control"
                id="catalogSearch"
                name="q"
                type="search"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Nama atau deskripsi produk"
                maxlength="100"
            >
            @error('q')
                <div class="filter-error">{{ $message }}</div>
            @enderror
        </div>

        @if ($category)
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label" for="catalogCategoryName">Kategori</label>
                <input class="form-control" id="catalogCategoryName" value="{{ $category->name }}" readonly>
            </div>
        @else
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label" for="catalogCategory">Kategori</label>
                <select class="form-select" id="catalogCategory" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $option)
                        <option value="{{ $option->slug }}" @selected(($filters['category'] ?? '') === $option->slug)>
                            {{ $option->name }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <div class="filter-error">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="minimumPrice">Harga minimum</label>
            <input
                class="form-control"
                id="minimumPrice"
                name="min_price"
                type="number"
                min="0"
                max="9999999999.99"
                step="1000"
                value="{{ $filters['min_price'] ?? '' }}"
                placeholder="Rp minimum"
            >
            @error('min_price')
                <div class="filter-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="maximumPrice">Harga maksimum</label>
            <input
                class="form-control"
                id="maximumPrice"
                name="max_price"
                type="number"
                min="0"
                max="9999999999.99"
                step="1000"
                value="{{ $filters['max_price'] ?? '' }}"
                placeholder="Rp maksimum"
            >
            @error('max_price')
                <div class="filter-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-6 col-xl-2">
            <label class="form-label" for="catalogSort">Urutkan</label>
            <select class="form-select" id="catalogSort" name="sort">
                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Produk terbaru</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga terendah</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga tertinggi</option>
            </select>
            @error('sort')
                <div class="filter-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-xl-1 d-grid">
            <button class="btn btn-pet-primary filter-submit" type="submit">Cari</button>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        @if ($category)
            <a class="filter-reset" href="{{ route('categories.show', ['category' => $category->slug]) }}">Hapus filter</a>
        @else
            <a class="filter-reset" href="{{ route('products.index') }}">Hapus filter</a>
        @endif
    </div>
</form>