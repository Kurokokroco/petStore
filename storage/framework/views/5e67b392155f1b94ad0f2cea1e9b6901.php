<?php $__env->startSection('title', 'Dashboard Akun — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Kelola profil dan lihat riwayat pesanan PetStore Anda.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="account-section">
        <div class="container">
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-profile-mini">
                        <span class="account-avatar"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                        <div>
                            <strong><?php echo e($user->name); ?></strong>
                            <small><?php echo e($user->email); ?></small>
                        </div>
                    </div>
                    <nav class="account-menu" aria-label="Navigasi akun">
                        <a class="is-active" href="<?php echo e(route('account.dashboard')); ?>">Ringkasan</a>
                        <a href="<?php echo e(route('account.orders')); ?>">Riwayat pesanan</a>
                        <a href="<?php echo e(route('account.profile')); ?>">Profil</a>
                        <a href="<?php echo e(route('cart.index')); ?>">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Dashboard pengguna</span>
                        <h1 class="section-title">Halo, <?php echo e($user->name); ?></h1>
                        <p class="section-subtitle">Ringkasan akun dan pesanan terakhirmu.</p>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <article class="account-stat-card">
                                <span class="account-stat-icon" aria-hidden="true">◫</span>
                                <div>
                                    <small>Total pesanan</small>
                                    <strong><?php echo e($orderCount); ?></strong>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-6">
                            <article class="account-stat-card">
                                <span class="account-stat-icon" aria-hidden="true">Rp</span>
                                <div>
                                    <small>Total pembelanjaan selesai</small>
                                    <strong>Rp<?php echo e(number_format((float) $totalSpent, 0, ',', '.')); ?></strong>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="account-panel">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <h2 class="h5 mb-0">Pesanan terbaru</h2>
                            <a class="section-link" href="<?php echo e(route('account.orders')); ?>">Lihat semua <span aria-hidden="true">&rarr;</span></a>
                        </div>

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
                                            <small><?php echo e($order->created_at->format('d M Y')); ?></small>
                                        </div>
                                        <span class="account-status status-<?php echo e($order->status); ?>"><?php echo e($order->status); ?></span>
                                        <strong>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></strong>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/account/dashboard.blade.php ENDPATH**/ ?>