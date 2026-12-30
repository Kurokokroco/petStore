@extends('layouts.admin')
@section('title', 'Edit Kategori — Admin')
@section('nav-categories', 'is-active')
@section('content')
    <div class="admin-page-heading"><div><span class="section-kicker">Kategori</span><h1>Edit kategori</h1></div><a class="btn btn-pet-outline" href="{{ route('admin.categories.index') }}">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.categories.update', ['category' => $category]) }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="categoryName">Nama kategori</label><input class="form-control" id="categoryName" name="name" value="{{ old('name', $category->name) }}" required>@error('name')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-4"><label class="form-label" for="categorySlug">Slug</label><input class="form-control" id="categorySlug" name="slug" value="{{ old('slug', $category->slug) }}" required>@error('slug')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-12"><label class="form-label" for="categoryDescription">Deskripsi</label><textarea class="form-control" id="categoryDescription" name="description" rows="4">{{ old('description', $category->description) }}</textarea></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" id="categoryActive" name="is_active" type="checkbox" value="1" @checked(old('is_active', $category->is_active))><label class="form-check-label" for="categoryActive">Aktif</label></div></div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
@endsection
