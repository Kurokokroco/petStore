<?php $__env->startSection('title', 'Detail Pesanan '.$order->order_number.' — PetStore'); ?>

<?php $__env->startSection('content'); ?>
    <section class="account-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="<?php echo e(route('account.dashboard')); ?>">Akun</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('account.orders')); ?>">Riwayat pesanan</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo e($order->order_number); ?></span>
            </nav>

            <div class="account-panel order-detail-panel">
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-3 mb-4">
                    <div>
                        <span class="section-kicker">Detail pesanan</span>
                        <h1 class="h3 mt-2 mb-1"><?php echo e($order->order_number); ?></h1>
                        <small class="text-muted"><?php echo e($order->created_at->format('d M Y, H:i')); ?></small>
                    </div>
                    <span class="account-status status-<?php echo e($order->status); ?>"><?php echo e($order->status); ?></span>
                </div>

                <div class="order-detail-grid">
                    <div>
                        <span class="order-detail-label">Penerima</span>
                        <strong><?php echo e($order->recipient_name); ?></strong>
                        <p><?php echo e($order->phone); ?></p>
                    </div>
                    <div>
                        <span class="order-detail-label">Alamat pengiriman</span>
                        <p><?php echo e($order->shipping_address); ?></p>
                    </div>
                    <div>
                        <span class="order-detail-label">Metode pembayaran</span>
                        <strong><?php echo e(str_replace('_', ' ', $order->payment_method)); ?></strong>
                    </div>
                    <div>
                        <span class="order-detail-label">Catatan</span>
                        <p><?php echo e($order->notes ?: '-'); ?></p>
                    </div>
                </div>

                <div class="order-detail-items">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="order-detail-item">
                            <div>
                                <strong><?php echo e($item->product_name); ?></strong>
                                <small><?php echo e($item->quantity); ?> × Rp<?php echo e(number_format((float) $item->unit_price, 0, ',', '.')); ?></small>
                            </div>
                            <strong>Rp<?php echo e(number_format((float) $item->line_total, 0, ',', '.')); ?></strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="order-detail-total">
                    <span>Total pembayaran</span>
                    <strong>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></strong>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\account\order-detail.blade.php ENDPATH**/ ?>