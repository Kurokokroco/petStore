<?php $__env->startSection('title', 'Dashboard Admin — PetStore'); ?>
<?php $__env->startSection('nav-dashboard', 'is-active'); ?>

<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div>
            <span class="section-kicker">Ringkasan toko</span>
            <h1>Dashboard Admin</h1>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Produk</small><strong><?php echo e($stats['products']); ?></strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Kategori</small><strong><?php echo e($stats['categories']); ?></strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Pelanggan</small><strong><?php echo e($stats['customers']); ?></strong></article>
        </div>
        <div class="col-6 col-xl-2">
            <article class="admin-stat-card"><small>Pesanan</small><strong><?php echo e($stats['orders']); ?></strong></article>
        </div>
        <div class="col-12 col-xl-4">
            <article class="admin-stat-card admin-revenue"><small>Pendapatan selesai</small><strong>Rp<?php echo e(number_format((float) $stats['revenue'], 0, ',', '.')); ?></strong></article>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <section class="admin-panel">
                <h2 class="h5">Penjualan 7 hari</h2>
                <div class="admin-chart" aria-label="Grafik penjualan 7 hari">
                    <?php $maxSales = max(1, collect($sales)->max('total')); ?>
                    <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="admin-chart-column">
                            <span class="admin-chart-value">Rp<?php echo e(number_format($day['total'], 0, ',', '.')); ?></span>
                            <span class="admin-chart-bar" style="height: <?php echo e(max(8, (int) (($day['total'] / $maxSales) * 100))); ?>%"></span>
                            <small><?php echo e($day['label']); ?></small>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        </div>
        <div class="col-xl-5">
            <section class="admin-panel">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0">Pesanan terbaru</h2>
                    <a class="admin-panel-link" href="<?php echo e(route('admin.orders.index')); ?>">Lihat semua</a>
                </div>
                <div class="admin-recent-orders">
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('admin.orders.show', ['order' => $order])); ?>">
                            <div>
                                <strong><?php echo e($order->order_number); ?></strong>
                                <small><?php echo e($order->user?->name ?? '-'); ?></small>
                            </div>
                            <span class="admin-status status-<?php echo e($order->status); ?>"><?php echo e($order->status); ?></span>
                            <strong>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></strong>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted mb-0">Belum ada pesanan.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>