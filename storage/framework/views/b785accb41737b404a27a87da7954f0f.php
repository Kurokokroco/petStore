<?php $__env->startSection('title', 'Detail Pesanan — Admin'); ?>
<?php $__env->startSection('nav-orders', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div><span class="section-kicker">Pesanan</span><h1><?php echo e($order->order_number); ?></h1></div>
        <a class="btn btn-pet-outline" href="<?php echo e(route('admin.orders.index')); ?>">Kembali</a>
    </div>
    <div class="row g-3">
        <div class="col-xl-8">
            <section class="admin-panel">
                <h2 class="h5">Detail pelanggan</h2>
                <div class="admin-order-details">
                    <div><small>Pelanggan</small><strong><?php echo e($order->user?->name); ?></strong></div>
                    <div><small>Penerima</small><strong><?php echo e($order->recipient_name); ?></strong></div>
                    <div><small>Telepon</small><strong><?php echo e($order->phone); ?></strong></div>
                    <div><small>Alamat</small><strong><?php echo e($order->shipping_address); ?></strong></div>
                </div>
                <h2 class="h5 mt-4">Item pesanan</h2>
                <div class="table-responsive">
                    <table class="table align-middle admin-table">
                        <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr><td><strong><?php echo e($item->product_name); ?></strong></td><td><?php echo e($item->quantity); ?></td><td>Rp<?php echo e(number_format((float) $item->unit_price, 0, ',', '.')); ?></td><td>Rp<?php echo e(number_format((float) $item->line_total, 0, ',', '.')); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="admin-panel">
                <h2 class="h5">Status pesanan</h2>
                <form method="POST" action="<?php echo e(route('admin.orders.update', ['order' => $order])); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <div class="mb-3">
                        <label class="form-label" for="orderStatus">Status pesanan</label>
                        <select class="form-select" id="orderStatus" name="status">
                            <?php $__currentLoopData = ['pending' => 'Pending', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if($order->status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="paymentStatus">Status pembayaran</label>
                        <select class="form-select" id="paymentStatus" name="payment_status">
                            <?php $__currentLoopData = ['pending' => 'Pending', 'paid' => 'Sudah dibayar', 'failed' => 'Gagal', 'refunded' => 'Direfund']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if($order->payment_status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button class="btn btn-pet-primary w-100" type="submit">Simpan status</button>
                </form>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\orders\show.blade.php ENDPATH**/ ?>