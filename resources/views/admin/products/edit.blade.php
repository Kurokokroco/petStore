@extends('layouts.admin')
@section('title', 'Edit Produk — Admin')
@section('nav-products', 'is-active')
@section('content')
    <div class="admin-page-heading"><div><span class="section-kicker">Produk</span><h1>Edit produk</h1></div><a class="btn btn-pet-outline" href="{{ route('admin.products.index') }}">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.products.update', ['product' => $product]) }}" enctype="multipart/form-data">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="productName">Nama produk</label><input class="form-control" id="productName" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-4"><label class="form-label" for="productSlug">Slug</label><input class="form-control" id="productSlug" name="slug" value="{{ old('slug', $product->slug) }}" required>@error('slug')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="productCategory">Kategori</label><select class="form-select" id="productCategory" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="productPrice">Harga</label><input class="form-control" id="productPrice" name="price" type="number" min="0" step="100" value="{{ old('price', $product->price) }}" required></div>
                <div class="col-md-3"><label class="form-label" for="productStock">Stok</label><input class="form-control" id="productStock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required></div>
                <div class="col-12"><label class="form-label" for="productDescription">Deskripsi</label><textarea class="form-control" id="productDescription" name="description" rows="5" required>{{ old('description', $product->description) }}</textarea></div>
                <div class="col-md-6"><label class="form-label" for="productImage">Gambar baru</label><input class="form-control" id="productImage" name="image" type="file" accept="image/jpeg,image/png,image/webp">@error('image')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 d-flex align-items-end gap-4 pb-2">
                    <div class="form-check"><input class="form-check-input" id="productActive" name="is_active" type="checkbox" value="1" @checked(old('is_active', $product->is_active))><label class="form-check-label" for="productActive">Aktif</label></div>
                    <div class="form-check"><input class="form-check-input" id="productFeatured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured))><label class="form-check-label" for="productFeatured">Unggulan</label></div>
                </div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
@endsection
