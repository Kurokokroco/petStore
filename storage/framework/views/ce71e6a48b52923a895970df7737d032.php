<?php $__env->startSection('title', $product->name.' — PetStore'); ?>
<?php $__env->startSection('meta_description', $product->description); ?>

<?php $__env->startSection('content'); ?>
    <section class="section-space product-detail-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb mb-4">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('products.index')); ?>">Products</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('categories.show', ['category' => $product->category->slug])); ?>"><?php echo e($product->category->name); ?></a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo e($product->name); ?></span>
            </nav>

            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-6">
                    <div class="product-detail-image-wrap">
                        <img
                            class="product-detail-image"
                            src="<?php echo e($product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg')); ?>"
                            alt="<?php echo e($product->name); ?>"
                            width="640"
                            height="480"
                        >
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="product-detail-copy">
                        <a class="product-detail-category" href="<?php echo e(route('categories.show', ['category' => $product->category->slug])); ?>">
                            <?php echo e($product->category->name); ?>

                        </a>
                        <h1 class="product-detail-title"><?php echo e($product->name); ?></h1>
                        <p class="product-detail-price">Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?></p>
                        <div class="product-detail-stock <?php echo e($product->stock > 0 ? 'is-available' : 'is-unavailable'); ?>">
                            <span class="stock-indicator" aria-hidden="true"></span>
                            <?php if($product->stock > 0): ?>
                                Tersedia · <?php echo e($product->stock); ?> stok
                            <?php else: ?>
                                Stok habis
                            <?php endif; ?>
                        </div>

                        <div class="product-detail-divider"></div>
                        <h2 class="product-description-heading">Tentang produk</h2>
                        <p class="product-detail-description"><?php echo e($product->description); ?></p>

                        <div class="product-purchase-panel">
                            <?php if(auth()->guard()->check()): ?>
                                <form method="POST" action="<?php echo e(route('cart.items.store')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <label class="form-label" for="productQuantity">Jumlah</label>
                                    <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                                        <input
                                            class="form-control product-quantity-input"
                                            id="productQuantity"
                                            name="quantity"
                                            type="number"
                                            min="1"
                                            max="<?php echo e(max(1, $product->stock)); ?>"
                                            value="<?php echo e(old('quantity', 1)); ?>"
                                            aria-label="Jumlah produk"
                                            <?php if($product->stock < 1): echo 'disabled'; endif; ?>
                                        >
                                        <button
                                            class="btn btn-pet-primary product-add-button"
                                            type="submit"
                                            <?php if($product->stock < 1): echo 'disabled'; endif; ?>
                                        >
                                            Tambah ke keranjang
                                        </button>
                                    </div>
                                    <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="auth-error mt-2"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </form>
                            <?php else: ?>
                                <a class="btn btn-pet-primary product-add-button" href="<?php echo e(route('login')); ?>">
                                    Masuk untuk tambah ke keranjang
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/products/show.blade.php ENDPATH**/ ?>