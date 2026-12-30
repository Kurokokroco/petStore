@extends('layouts.admin')
@section('title', 'Manajemen Produk — Admin')
@section('nav-products', 'is-active')
@section('content')
    <div class="admin-page-heading">
        <div><span class="section-kicker">Katalog</span><h1>Produk</h1></div>
        <a class="btn btn-pet-primary" href="{{ route('admin.products.create') }}">Tambah produk</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category->name }}</td>
                            <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><span class="admin-status {{ $product->is_active ? 'status-completed' : 'status-cancelled' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end">
                                <a class="admin-action-link" href="{{ route('admin.products.edit', ['product' => $product]) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', ['product' => $product]) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="admin-action-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages()) <div class="catalog-pagination">{{ $products->links('pagination::bootstrap-5') }}</div> @endif
    </div>
@endsection
