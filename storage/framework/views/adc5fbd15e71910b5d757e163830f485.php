<?php $__env->startSection('title', 'Manajemen Kategori — Admin'); ?>
<?php $__env->startSection('nav-categories', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div><span class="section-kicker">Pengelompokan</span><h1>Kategori</h1></div>
        <a class="btn btn-pet-primary" href="<?php echo e(route('admin.categories.create')); ?>">Tambah kategori</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah produk</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($category->name); ?></strong></td>
                            <td><?php echo e($category->slug); ?></td>
                            <td><?php echo e($category->products_count); ?></td>
                            <td><span class="admin-status <?php echo e($category->is_active ? 'status-completed' : 'status-cancelled'); ?>"><?php echo e($category->is_active ? 'Aktif' : 'Nonaktif'); ?></span></td>
                            <td class="text-end">
                                <a class="admin-action-link" href="<?php echo e(route('admin.categories.edit', ['category' => $category])); ?>">Edit</a>
                                <form class="d-inline" method="POST" action="<?php echo e(route('admin.categories.destroy', ['category' => $category])); ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="admin-action-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($categories->hasPages()): ?> <div class="catalog-pagination"><?php echo e($categories->links('pagination::bootstrap-5')); ?></div> <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\categories\index.blade.php ENDPATH**/ ?>