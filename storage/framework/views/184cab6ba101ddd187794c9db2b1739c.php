<?php $__env->startSection('title', 'Manajemen Produk — Admin'); ?>
<?php $__env->startSection('nav-products', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div><span class="section-kicker">Katalog</span><h1>Produk</h1></div>
        <a class="btn btn-pet-primary" href="<?php echo e(route('admin.products.create')); ?>">Tambah produk</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($product->name); ?></strong></td>
                            <td><?php echo e($product->category->name); ?></td>
                            <td>Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?></td>
                            <td><?php echo e($product->stock); ?></td>
                            <td><span class="admin-status <?php echo e($product->is_active ? 'status-completed' : 'status-cancelled'); ?>"><?php echo e($product->is_active ? 'Aktif' : 'Nonaktif'); ?></span></td>
                            <td class="text-end">
                                <a class="admin-action-link" href="<?php echo e(route('admin.products.edit', ['product' => $product])); ?>">Edit</a>
                                <form class="d-inline" method="POST" action="<?php echo e(route('admin.products.destroy', ['product' => $product])); ?>" onsubmit="return confirm('Hapus produk ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="admin-action-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($products->hasPages()): ?> <div class="catalog-pagination"><?php echo e($products->links('pagination::bootstrap-5')); ?></div> <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\products\index.blade.php ENDPATH**/ ?>