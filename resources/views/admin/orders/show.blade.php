@extends('layouts.admin')
@section('title', 'Detail Pesanan — Admin')
@section('nav-orders', 'is-active')
@section('content')
    <div class="admin-page-heading">
        <div><span class="section-kicker">Pesanan</span><h1>{{ $order->order_number }}</h1></div>
        <a class="btn btn-pet-outline" href="{{ route('admin.orders.index') }}">Kembali</a>
    </div>
    <div class="row g-3">
        <div class="col-xl-8">
            <section class="admin-panel">
                <h2 class="h5">Detail pelanggan</h2>
                <div class="admin-order-details">
                    <div><small>Pelanggan</small><strong>{{ $order->user?->name }}</strong></div>
                    <div><small>Penerima</small><strong>{{ $order->recipient_name }}</strong></div>
                    <div><small>Telepon</small><strong>{{ $order->phone }}</strong></div>
                    <div><small>Alamat</small><strong>{{ $order->shipping_address }}</strong></div>
                </div>
                <h2 class="h5 mt-4">Item pesanan</h2>
                <div class="table-responsive">
                    <table class="table align-middle admin-table">
                        <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr><td><strong>{{ $item->product_name }}</strong></td><td>{{ $item->quantity }}</td><td>Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td><td>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="admin-panel">
                <h2 class="h5">Status pesanan</h2>
                <form method="POST" action="{{ route('admin.orders.update', ['order' => $order]) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label" for="orderStatus">Status pesanan</label>
                        <select class="form-select" id="orderStatus" name="status">
                            @foreach (['pending' => 'Pending', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="paymentStatus">Status pembayaran</label>
                        <select class="form-select" id="paymentStatus" name="payment_status">
                            @foreach (['pending' => 'Pending', 'paid' => 'Sudah dibayar', 'failed' => 'Gagal', 'refunded' => 'Direfund'] as $value => $label)
                                <option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-pet-primary w-100" type="submit">Simpan status</button>
                </form>
            </section>
        </div>
    </div>
@endsection
