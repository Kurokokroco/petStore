@extends('layouts.admin')
@section('title', 'Tambah Produk — Admin')
@section('nav-products', 'is-active')
@section('content')
    <div class="admin-page-heading"><div><span class="section-kicker">Produk</span><h1>Tambah produk</h1></div><a class="btn btn-pet-outline" href="{{ route('admin.products.index') }}">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="productName">Nama produk</label><input class="form-control" id="productName" name="name" value="{{ old('name') }}" required>@error('name')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-4"><label class="form-label" for="productSlug">Slug</label><input class="form-control" id="productSlug" name="slug" value="{{ old('slug') }}" required>@error('slug')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="productCategory">Kategori</label><select class="form-select" id="productCategory" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-3"><label class="form-label" for="productPrice">Harga</label><input class="form-control" id="productPrice" name="price" type="number" min="0" step="100" value="{{ old('price') }}" required>@error('price')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-3"><label class="form-label" for="productStock">Stok</label><input class="form-control" id="productStock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required>@error('stock')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-12"><label class="form-label" for="productDescription">Deskripsi</label><textarea class="form-control" id="productDescription" name="description" rows="5" required>{{ old('description') }}</textarea>@error('description')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="productImage">Gambar</label><input class="form-control" id="productImage" name="image" type="file" accept="image/jpeg,image/png,image/webp">@error('image')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 d-flex align-items-end gap-4 pb-2">
                    <div class="form-check"><input class="form-check-input" id="productActive" name="is_active" type="checkbox" value="1" @checked(old('is_active', true))><label class="form-check-label" for="productActive">Aktif</label></div>
                    <div class="form-check"><input class="form-check-input" id="productFeatured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured'))><label class="form-check-label" for="productFeatured">Unggulan</label></div>
                </div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan produk</button></div>
            </div>
        </form>
    </section>
@endsection
