<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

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

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a class="product-card-link" href="<?php echo e(route('products.show', ['product' => $product->slug])); ?>">
    <article class="product-card">
        <div class="product-image-wrap">
            <img
                class="product-image"
                src="<?php echo e($product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg')); ?>"
                alt="<?php echo e($product->name); ?>"
                loading="lazy"
                width="640"
                height="480"
            >
            <span class="product-badge"><?php echo e($product->is_featured ? 'Pilihan pawrent' : $product->category->name); ?></span>
        </div>
        <div class="product-content">
            <p class="product-category"><?php echo e($product->category->name); ?></p>
            <h3 class="product-name"><?php echo e($product->name); ?></h3>
            <div class="d-flex align-items-center justify-content-between gap-2">
                <p class="product-price">Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?></p>
                <span class="product-stock">Stok <?php echo e($product->stock); ?></span>
            </div>
        </div>
    </article>
</a><?php /**PATH D:\laragon\www\PetStore\resources\views/components/product-card.blade.php ENDPATH**/ ?>