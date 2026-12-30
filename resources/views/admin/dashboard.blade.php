@extends('layouts.admin')

@section('title', 'Dashboard Admin — PetStore')
@section('nav-dashboard', 'is-active')

@section('content')
    <div class="admin-page-heading">
        <div>
            <span class="section-kicker">Ringkasan toko</span>
            <h1>Dashboard Admin</h1>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Produk</small><strong>{{ $stats['products'] }}</strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Kategori</small><strong>{{ $stats['categories'] }}</strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Pelanggan</small><strong>{{ $stats['customers'] }}</strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Pesanan</small><strong>{{ $stats['orders'] }}</strong></article>
        </div>
        <div class="col-12 col-xl-4">
            <article class="admin-stat-card admin-revenue"><small>Pendapatan selesai</small><strong>Rp{{ number_format((float) $stats['revenue'], 0, ',', '.') }}</strong></article>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <section class="admin-panel">
                <h2 class="h5">Penjualan 7 hari</h2>
                <div class="admin-chart" aria-label="Grafik penjualan 7 hari">
                    @php $maxSales = max(1, collect($sales)->max('total')); @endphp
                    @foreach ($sales as $day)
                        <div class="admin-chart-column">
                            <span class="admin-chart-value">Rp{{ number_format($day['total'], 0, ',', '.') }}</span>
                            <span class="admin-chart-bar" style="height: {{ max(8, (int) (($day['total'] / $maxSales) * 100)) }}%"></span>
                            <small>{{ $day['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="col-xl-5">
            <section class="admin-panel">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0">Pesanan terbaru</h2>
                    <a class="admin-panel-link" href="{{ route('admin.orders.index') }}">Lihat semua</a>
                </div>
                <div class="admin-recent-orders">
                    @forelse ($recentOrders as $order)
                        <a href="{{ route('admin.orders.show', ['order' => $order]) }}">
                            <div>
                                <strong>{{ $order->order_number }}</strong>
                                <small>{{ $order->user?->name ?? '-' }}</small>
                            </div>
                            <span class="admin-status status-{{ $order->status }}">{{ $order->status }}</span>
                            <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                        </a>
                    @empty
                        <p class="text-muted mb-0">Belum ada pesanan.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
