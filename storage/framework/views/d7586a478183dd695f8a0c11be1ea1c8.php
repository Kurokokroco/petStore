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
                            <label class="form-label" for="productQuantity">Jumlah</label>
                            <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                                <input
                                    class="form-control product-quantity-input"
                                    id="productQuantity"
                                    type="number"
                                    min="1"
                                    max="<?php echo e(max(1, $product->stock)); ?>"
                                    value="1"
                                    aria-label="Jumlah produk"
                                    <?php if($product->stock < 1): echo 'disabled'; endif; ?>
                                >
                                <button
                                    class="btn btn-pet-primary product-add-button"
                                    type="button"
                                    disabled
                                    title="Fitur keranjang tersedia pada Tahap 6"
                                >
                                    Tambah ke keranjang
                                </button>
                            </div>
                            <p class="product-cart-note">Fitur keranjang akan tersedia pada tahap berikutnya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\products\show.blade.php ENDPATH**/ ?>