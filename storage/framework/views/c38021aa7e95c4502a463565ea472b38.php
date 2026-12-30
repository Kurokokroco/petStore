<?php $__env->startSection('title', 'Profil Akun — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Perbarui informasi profil akun PetStore Anda.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="account-section">
        <div class="container">
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-profile-mini">
                        <span class="account-avatar"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                        <div>
                            <strong><?php echo e($user->name); ?></strong>
                            <small><?php echo e($user->email); ?></small>
                        </div>
                    </div>
                    <nav class="account-menu" aria-label="Navigasi akun">
                        <a href="<?php echo e(route('account.dashboard')); ?>">Ringkasan</a>
                        <a href="<?php echo e(route('account.orders')); ?>">Riwayat pesanan</a>
                        <a class="is-active" href="<?php echo e(route('account.profile')); ?>">Profil</a>
                        <a href="<?php echo e(route('cart.index')); ?>">Keranjang</a>
                    </nav>
                </aside>

                <div class="account-main">
                    <div class="account-heading">
                        <span class="section-kicker">Akun saya</span>
                        <h1 class="section-title">Informasi profil</h1>
                    </div>

                    <div class="account-panel profile-panel">
                        <form method="POST" action="<?php echo e(route('account.profile.update')); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>

                            <div class="mb-3">
                                <label class="form-label" for="profileName">Nama lengkap</label>
                                <input
                                    class="form-control"
                                    id="profileName"
                                    name="name"
                                    type="text"
                                    value="<?php echo e(old('name', $user->name)); ?>"
                                    maxlength="255"
                                    required
                                >
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="checkout-error"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="profileEmail">Email</label>
                                <input
                                    class="form-control"
                                    id="profileEmail"
                                    name="email"
                                    type="email"
                                    value="<?php echo e(old('email', $user->email)); ?>"
                                    maxlength="255"
                                    required
                                >
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="checkout-error"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button class="btn btn-pet-primary" type="submit">Simpan perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\account\profile.blade.php ENDPATH**/ ?>