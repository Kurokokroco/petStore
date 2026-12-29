<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['categories', 'filters' => [], 'category' => null, 'action']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['categories', 'filters' => [], 'category' => null, 'action']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<form class="catalog-filter" method="GET" action="<?php echo e($action); ?>">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-6 col-xl-3">
            <label class="form-label" for="catalogSearch">Cari produk</label>
            <input
                class="form-control"
                id="catalogSearch"
                name="q"
                type="search"
                value="<?php echo e($filters['q'] ?? ''); ?>"
                placeholder="Nama atau deskripsi produk"
                maxlength="100"
            >
            <?php $__errorArgs = ['q'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="filter-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <?php if($category): ?>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label" for="catalogCategoryName">Kategori</label>
                <input class="form-control" id="catalogCategoryName" value="<?php echo e($category->name); ?>" readonly>
            </div>
        <?php else: ?>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label" for="catalogCategory">Kategori</label>
                <select class="form-select" id="catalogCategory" name="category">
                    <option value="">Semua kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($option->slug); ?>" <?php if(($filters['category'] ?? '') === $option->slug): echo 'selected'; endif; ?>>
                            <?php echo e($option->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="filter-error"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        <?php endif; ?>

        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="minimumPrice">Harga minimum</label>
            <input
                class="form-control"
                id="minimumPrice"
                name="min_price"
                type="number"
                min="0"
                max="9999999999.99"
                step="1000"
                value="<?php echo e($filters['min_price'] ?? ''); ?>"
                placeholder="Rp minimum"
            >
            <?php $__errorArgs = ['min_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="filter-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="maximumPrice">Harga maksimum</label>
            <input
                class="form-control"
                id="maximumPrice"
                name="max_price"
                type="number"
                min="0"
                max="9999999999.99"
                step="1000"
                value="<?php echo e($filters['max_price'] ?? ''); ?>"
                placeholder="Rp maksimum"
            >
            <?php $__errorArgs = ['max_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="filter-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="col-12 col-md-6 col-xl-2">
            <label class="form-label" for="catalogSort">Urutkan</label>
            <select class="form-select" id="catalogSort" name="sort">
                <option value="latest" <?php if(($filters['sort'] ?? 'latest') === 'latest'): echo 'selected'; endif; ?>>Produk terbaru</option>
                <option value="price_asc" <?php if(($filters['sort'] ?? '') === 'price_asc'): echo 'selected'; endif; ?>>Harga terendah</option>
                <option value="price_desc" <?php if(($filters['sort'] ?? '') === 'price_desc'): echo 'selected'; endif; ?>>Harga tertinggi</option>
            </select>
            <?php $__errorArgs = ['sort'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="filter-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="col-12 col-xl-1 d-grid">
            <button class="btn btn-pet-primary filter-submit" type="submit">Cari</button>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <?php if($category): ?>
            <a class="filter-reset" href="<?php echo e(route('categories.show', ['category' => $category->slug])); ?>">Hapus filter</a>
        <?php else: ?>
            <a class="filter-reset" href="<?php echo e(route('products.index')); ?>">Hapus filter</a>
        <?php endif; ?>
    </div>
</form><?php /**PATH D:\laragon\www\PetStore\resources\views/components/product-filters.blade.php ENDPATH**/ ?>