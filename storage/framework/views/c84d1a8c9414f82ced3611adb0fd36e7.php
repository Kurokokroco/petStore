<?php $__env->startSection('title', 'Riwayat Pesanan — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Lihat riwayat pesanan akun PetStore Anda.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="account-section">
        <div class="container">
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-profile-mini">
                        <span class="account-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
                        <div>
                            <strong><?php echo e(auth()->user()->name); ?></strong>
                            <small><?php echo e(auth()->user()->email); ?></small>
                        </div>
                    </div>
                    <nav class="account-menu" aria-label="Navigasi akun">
                        <a href="<?php echo e(route('account.dashboard')); ?>">Ringkasan</a>
                        <a class="is-active" href="<?php echo e(route('account.orders')); ?>">Riwayat pesanan</a>
                        <a href="<?php echo e(route('account.profile')); ?>">Profil</a>
                        <a href="<?php echo e(route('cart.index')); ?>">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Akun saya</span>
                        <h1 class="section-title">Riwayat pesanan</h1>
                    </div>

                    <div class="account-panel">
                        <?php if($orders->isEmpty()): ?>
                            <div class="account-empty">
                                <p>Belum ada pesanan.</p>
                                <a class="btn btn-pet-outline" href="<?php echo e(route('products.index')); ?>">Mulai belanja</a>
                            </div>
                        <?php else: ?>
                            <div class="account-order-list">
                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a class="account-order-row" href="<?php echo e(route('account.orders.show', ['order' => $order])); ?>">
                                        <div>
                                            <strong><?php echo e($order->order_number); ?></strong>
                                            <small><?php echo e($order->created_at->format('d M Y, H:i')); ?></small>
                                        </div>
                                        <span class="account-status status-<?php echo e($order->status); ?>"><?php echo e($order->status); ?></span>
                                        <strong>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></strong>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <?php if($orders->hasPages()): ?>
                                <div class="catalog-pagination">
                                    <?php echo e($orders->links('pagination::bootstrap-5')); ?>

                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/account/orders.blade.php ENDPATH**/ ?>