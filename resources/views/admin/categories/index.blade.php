@extends('layouts.admin')
@section('title', 'Manajemen Kategori — Admin')
@section('nav-categories', 'is-active')
@section('content')
    <div class="admin-page-heading">
        <div><span class="section-kicker">Pengelompokan</span><h1>Kategori</h1></div>
        <a class="btn btn-pet-primary" href="{{ route('admin.categories.create') }}">Tambah kategori</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah produk</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td><span class="admin-status {{ $category->is_active ? 'status-completed' : 'status-cancelled' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end">
                                <a class="admin-action-link" href="{{ route('admin.categories.edit', ['category' => $category]) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.categories.destroy', ['category' => $category]) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="admin-action-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages()) <div class="catalog-pagination">{{ $categories->links('pagination::bootstrap-5') }}</div> @endif
    </div>
@endsection
