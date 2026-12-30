<?php $__env->startSection('title', 'Manajemen Pengguna — Admin'); ?>
<?php $__env->startSection('nav-users', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading">
        <div><span class="section-kicker">Akun</span><h1>Pengguna</h1></div>
        <a class="btn btn-pet-primary" href="<?php echo e(route('admin.users.create')); ?>">Tambah pengguna</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($user->name); ?></strong></td><td><?php echo e($user->email); ?></td>
                            <td><span class="admin-status <?php echo e($user->is_admin ? 'status-completed' : ''); ?>"><?php echo e($user->is_admin ? 'Admin' : 'Pelanggan'); ?></span></td>
                            <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                            <td class="text-end">
                                <a class="admin-action-link" href="<?php echo e(route('admin.users.edit', ['user' => $user])); ?>">Edit</a>
                                <?php if((int) $user->id !== (int) auth()->id()): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('admin.users.destroy', ['user' => $user])); ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="admin-action-danger" type="submit">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($users->hasPages()): ?> <div class="catalog-pagination"><?php echo e($users->links('pagination::bootstrap-5')); ?></div> <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/admin/users/index.blade.php ENDPATH**/ ?>