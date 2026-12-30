<?php $__env->startSection('title', 'Edit Pengguna — Admin'); ?>
<?php $__env->startSection('nav-users', 'is-active'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-page-heading"><div><span class="section-kicker">Pengguna</span><h1>Edit pengguna</h1></div><a class="btn btn-pet-outline" href="<?php echo e(route('admin.users.index')); ?>">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="<?php echo e(route('admin.users.update', ['user' => $user])); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="userName">Nama</label><input class="form-control" id="userName" name="name" value="<?php echo e(old('name', $user->name)); ?>" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6"><label class="form-label" for="userEmail">Email</label><input class="form-control" id="userEmail" name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6"><label class="form-label" for="userPassword">Password baru <span class="text-muted">(opsional)</span></label><input class="form-control" id="userPassword" name="password" type="password"><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="checkout-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6"><label class="form-label" for="userPasswordConfirmation">Konfirmasi password</label><input class="form-control" id="userPasswordConfirmation" name="password_confirmation" type="password"></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" id="userAdmin" name="is_admin" type="checkbox" value="1" <?php if(old('is_admin', $user->is_admin)): echo 'checked'; endif; ?>><label class="form-check-label" for="userAdmin">Jadikan admin</label></div></div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\admin\users\edit.blade.php ENDPATH**/ ?>