<?php $__env->startSection('title', 'Keranjang Belanja — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Kelola produk pilihan dan jumlah belanjaan Anda di keranjang PetStore.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="cart-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('products.index')); ?>">Products</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Keranjang</span>
            </nav>

            <div class="cart-heading">
                <span class="section-kicker">Belanjaanmu</span>
                <h1 class="section-title">Keranjang</h1>
            </div>

            <?php if($items->isEmpty()): ?>
                <div class="cart-empty">
                    <span class="cart-empty-icon" aria-hidden="true">🐾</span>
                    <h2 class="h5">Keranjang masih kosong</h2>
                    <p class="text-muted">Temukan kebutuhan yang cocok untuk sahabatmu.</p>
                    <a class="btn btn-pet-primary" href="<?php echo e(route('products.index')); ?>">Mulai belanja</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="cart-items">
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $lineTotal = (float) $item->product->price * $item->quantity;
                                ?>
                                <article class="cart-item">
                                    <a class="cart-item-image-link" href="<?php echo e(route('products.show', ['product' => $item->product->slug])); ?>">
                                        <img
                                            class="cart-item-image"
                                            src="<?php echo e($item->product->image_path ? asset('storage/'.$item->product->image_path) : asset('images/product-placeholder.svg')); ?>"
                                            alt="<?php echo e($item->product->name); ?>"
                                            width="160"
                                            height="160"
                                        >
                                    </a>

                                    <div class="cart-item-info">
                                        <a class="cart-item-category" href="<?php echo e(route('categories.show', ['category' => $item->product->category->slug])); ?>">
                                            <?php echo e($item->product->category->name); ?>

                                        </a>
                                        <a class="cart-item-name" href="<?php echo e(route('products.show', ['product' => $item->product->slug])); ?>">
                                            <?php echo e($item->product->name); ?>

                                        </a>
                                        <p class="cart-item-price">Rp<?php echo e(number_format((float) $item->product->price, 0, ',', '.')); ?></p>
                                    </div>

                                    <div class="cart-item-actions">
                                        <form method="POST" action="<?php echo e(route('cart.items.update', ['cartItem' => $item])); ?>" class="cart-update-form">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <label class="form-label" for="quantity-<?php echo e($item->id); ?>">Jumlah</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input
                                                    class="form-control cart-quantity-input"
                                                    id="quantity-<?php echo e($item->id); ?>"
                                                    name="quantity"
                                                    type="number"
                                                    min="1"
                                                    max="<?php echo e($item->product->stock); ?>"
                                                    value="<?php echo e($item->quantity); ?>"
                                                >
                                                <button class="btn btn-pet-outline cart-update-button" type="submit">Update</button>
                                            </div>
                                        </form>

                                        <form method="POST" action="<?php echo e(route('cart.items.destroy', ['cartItem' => $item])); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="cart-remove-button" type="submit">Hapus</button>
                                        </form>
                                    </div>

                                    <p class="cart-line-total">Rp<?php echo e(number_format($lineTotal, 0, ',', '.')); ?></p>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <aside class="cart-summary">
                            <h2 class="h5">Ringkasan pesanan</h2>
                            <div class="cart-summary-row">
                                <span>Subtotal</span>
                                <strong>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></strong>
                            </div>
                            <div class="cart-summary-row">
                                <span>Pengiriman</span>
                                <strong>Dihitung saat checkout</strong>
                            </div>
                            <div class="cart-summary-total">
                                <span>Total</span>
                                <strong>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></strong>
                            </div>
                            <button class="btn btn-pet-primary cart-checkout-button" type="button" disabled title="Checkout tersedia pada Tahap 7">
                                Lanjut ke checkout
                            </button>
                        </aside>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/cart/index.blade.php ENDPATH**/ ?>