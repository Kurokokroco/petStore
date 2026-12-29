<?php $__env->startSection('title', 'Daftar Akun — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Buat akun PetStore untuk menikmati pengalaman berbelanja kebutuhan hewan peliharaan.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="auth-section">
        <div class="container">
            <div class="auth-card auth-card-wide">
                <div class="auth-icon" aria-hidden="true">♧</div>
                <h1 class="auth-title">Buat akun PetStore</h1>
                <p class="auth-subtitle">Daftar untuk menyimpan pilihan kebutuhan sahabatmu.</p>

                <form class="auth-form" method="POST" action="<?php echo e(route('register')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label" for="registerName">Nama lengkap</label>
                        <input
                            class="form-control"
                            id="registerName"
                            name="name"
                            type="text"
                            value="<?php echo e(old('name')); ?>"
                            autocomplete="name"
                            maxlength="255"
                            required
                            autofocus
                        >
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="auth-error"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="registerEmail">Email</label>
                        <input
                            class="form-control"
                            id="registerEmail"
                            name="email"
                            type="email"
                            value="<?php echo e(old('email')); ?>"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="auth-error"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="registerPassword">Password</label>
                            <input
                                class="form-control"
                                id="registerPassword"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                maxlength="255"
                                required
                            >
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="auth-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="registerPasswordConfirmation">Konfirmasi password</label>
                            <input
                                class="form-control"
                                id="registerPasswordConfirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                maxlength="255"
                                required
                            >
                        </div>
                    </div>

                    <p class="auth-check mt-3 mb-3">Password minimal 8 karakter, dengan huruf besar, huruf kecil, dan angka.</p>

                    <button class="btn btn-pet-primary auth-submit" type="submit">Daftar sekarang</button>
                </form>

                <p class="auth-subtitle mt-4 mb-0 text-center">
                    Sudah punya akun?
                    <a class="auth-link" href="<?php echo e(route('login')); ?>">Masuk di sini</a>
                </p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\auth\register.blade.php ENDPATH**/ ?>