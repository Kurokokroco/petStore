<?php $__env->startSection('title', 'Edit Kategori — Admin'); ?>
<?php $__env->startSection('nav-categories', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading"><div><span class="section-kicker">Kategori</span><h1>Edit kategori</h1></div><a class="btn btn-pet-outline" href="<?php echo e(route('admin.categories.index')); ?>">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="<?php echo e(route('admin.categories.update', ['category' => $category])); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="categoryName">Nama kategori</label><input class="form-control" id="categoryName" name="name" value="<?php echo e(old('name', $category->name)); ?>" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-4"><label class="form-label" for="categorySlug">Slug</label><input class="form-control" id="categorySlug" name="slug" value="<?php echo e(old('slug', $category->slug)); ?>" required><?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-12"><label class="form-label" for="categoryDescription">Deskripsi</label><textarea class="form-control" id="categoryDescription" name="description" rows="4"><?php echo e(old('description', $category->description)); ?></textarea></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" id="categoryActive" name="is_active" type="checkbox" value="1" <?php if(old('is_active', $category->is_active)): echo 'checked'; endif; ?>><label class="form-check-label" for="categoryActive">Aktif</label></div></div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\categories\edit.blade.php ENDPATH**/ ?>