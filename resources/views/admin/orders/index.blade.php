@extends('layouts.admin')
@section('title', 'Manajemen Pesanan — Admin')
@section('nav-orders', 'is-active')
@section('content')
    <div class="admin-page-heading">
        <div><span class="section-kicker">Transaksi</span><h1>Pesanan</h1></div>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->user?->name ?? '-' }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            <td><span class="admin-status status-{{ $order->status }}">{{ $order->status }}</span></td>
                            <td class="text-end"><a class="admin-action-link" href="{{ route('admin.orders.show', ['order' => $order]) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages()) <div class="catalog-pagination">{{ $orders->links('pagination::bootstrap-5') }}</div> @endif
    </div>
@endsection
