<?php $__env->startSection('title', 'Manajemen Pesanan — Admin'); ?>
<?php $__env->startSection('nav-orders', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div><span class="section-kicker">Transaksi</span><h1>Pesanan</h1></div>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($order->order_number); ?></strong></td>
                            <td><?php echo e($order->user?->name ?? '-'); ?></td>
                            <td><?php echo e($order->created_at->format('d M Y')); ?></td>
                            <td>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></td>
                            <td><span class="admin-status status-<?php echo e($order->status); ?>"><?php echo e($order->status); ?></span></td>
                            <td class="text-end"><a class="admin-action-link" href="<?php echo e(route('admin.orders.show', ['order' => $order])); ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($orders->hasPages()): ?> <div class="catalog-pagination"><?php echo e($orders->links('pagination::bootstrap-5')); ?></div> <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\orders\index.blade.php ENDPATH**/ ?>