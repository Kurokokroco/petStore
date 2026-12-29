<?php $__env->startSection('title', $category->name.' — Kategori PetStore'); ?>
<?php $__env->startSection('meta_description', $category->description ?: 'Temukan kebutuhan pilihan untuk '.$category->name.' di PetStore.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="catalog-hero">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('products.index')); ?>">Products</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo e($category->name); ?></span>
            </nav>
            <span class="section-kicker">Jelajahi kategori</span>
            <h1 class="section-title"><?php echo e($category->name); ?></h1>
            <p class="section-subtitle"><?php echo e($category->description ?: 'Pilihan produk untuk menemani kebutuhan '.$category->name.'.'); ?></p>
        </div>
    </section>

    <section class="section-space catalog-section">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal3919f5dbe251c71c1111a29b58a4033f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3919f5dbe251c71c1111a29b58a4033f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-filters','data' => ['categories' => $categories,'filters' => $filters,'category' => $category,'action' => route('categories.show', ['category' => $category->slug])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($categories),'filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($filters),'category' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category),'action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('categories.show', ['category' => $category->slug]))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3919f5dbe251c71c1111a29b58a4033f)): ?>
<?php $attributes = $__attributesOriginal3919f5dbe251c71c1111a29b58a4033f; ?>
<?php unset($__attributesOriginal3919f5dbe251c71c1111a29b58a4033f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3919f5dbe251c71c1111a29b58a4033f)): ?>
<?php $component = $__componentOriginal3919f5dbe251c71c1111a29b58a4033f; ?>
<?php unset($__componentOriginal3919f5dbe251c71c1111a29b58a4033f); ?>
<?php endif; ?>

            <div class="catalog-results-heading d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <h2 class="h5 mb-0">Produk <?php echo e($category->name); ?></h2>
                <span class="catalog-count"><?php echo e($products->total()); ?> produk ditemukan</span>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="catalog-empty">
                            <span class="catalog-empty-icon" aria-hidden="true">🐾</span>
                            <h2 class="h5">Belum ada produk di kategori ini</h2>
                            <p>Coba ubah kata pencarian atau lihat kategori lainnya.</p>
                            <a class="btn btn-pet-outline" href="<?php echo e(route('products.index')); ?>">Jelajahi semua produk</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($products->hasPages()): ?>
                <div class="catalog-pagination">
                    <?php echo e($products->links('pagination::bootstrap-5')); ?>

                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\categories\show.blade.php ENDPATH**/ ?>