<?php $__env->startSection('title', 'Edit Produk — Admin'); ?>
<?php $__env->startSection('nav-products', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading"><div><span class="section-kicker">Produk</span><h1>Edit produk</h1></div><a class="btn btn-pet-outline" href="<?php echo e(route('admin.products.index')); ?>">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="<?php echo e(route('admin.products.update', ['product' => $product])); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="productName">Nama produk</label><input class="form-control" id="productName" name="name" value="<?php echo e(old('name', $product->name)); ?>" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-4"><label class="form-label" for="productSlug">Slug</label><input class="form-control" id="productSlug" name="slug" value="<?php echo e(old('slug', $product->slug)); ?>" required><?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6"><label class="form-label" for="productCategory">Kategori</label><select class="form-select" id="productCategory" name="category_id" required><option value="">Pilih kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->id); ?>" <?php if((string) old('category_id', $product->category_id) === (string) $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-md-3"><label class="form-label" for="productPrice">Harga</label><input class="form-control" id="productPrice" name="price" type="number" min="0" step="100" value="<?php echo e(old('price', $product->price)); ?>" required></div>
                <div class="col-md-3"><label class="form-label" for="productStock">Stok</label><input class="form-control" id="productStock" name="stock" type="number" min="0" value="<?php echo e(old('stock', $product->stock)); ?>" required></div>
                <div class="col-12"><label class="form-label" for="productDescription">Deskripsi</label><textarea class="form-control" id="productDescription" name="description" rows="5" required><?php echo e(old('description', $product->description)); ?></textarea></div>
                <div class="col-md-6"><label class="form-label" for="productImage">Gambar baru</label><input class="form-control" id="productImage" name="image" type="file" accept="image/jpeg,image/png,image/webp"><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6 d-flex align-items-end gap-4 pb-2">
                    <div class="form-check"><input class="form-check-input" id="productActive" name="is_active" type="checkbox" value="1" <?php if(old('is_active', $product->is_active)): echo 'checked'; endif; ?>><label class="form-check-label" for="productActive">Aktif</label></div>
                    <div class="form-check"><input class="form-check-input" id="productFeatured" name="is_featured" type="checkbox" value="1" <?php if(old('is_featured', $product->is_featured)): echo 'checked'; endif; ?>><label class="form-check-label" for="productFeatured">Unggulan</label></div>
                </div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\products\edit.blade.php ENDPATH**/ ?>