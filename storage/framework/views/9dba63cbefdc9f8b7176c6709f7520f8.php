<?php $__env->startSection('title', 'Masuk Akun — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Masuk ke akun PetStore untuk melanjutkan pengalaman berbelanja.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-icon" aria-hidden="true">⌂</div>
                <h1 class="auth-title">Masuk ke PetStore</h1>
                <p class="auth-subtitle">Lanjutkan belanja kebutuhan sahabatmu.</p>

                <form class="auth-form" method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label" for="loginEmail">Email</label>
                        <input
                            class="form-control"
                            id="loginEmail"
                            name="email"
                            type="email"
                            value="<?php echo e(old('email')); ?>"
                            autocomplete="email"
                            maxlength="255"
                            required
                            autofocus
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

                    <div class="mb-3">
                        <label class="form-label" for="loginPassword">Password</label>
                        <input
                            class="form-control"
                            id="loginPassword"
                            name="password"
                            type="password"
                            autocomplete="current-password"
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

                    <div class="form-check mb-4">
                        <input class="form-check-input" id="rememberLogin" name="remember" type="checkbox" value="1">
                        <label class="form-check-label auth-check" for="rememberLogin">Ingat saya di perangkat ini</label>
                    </div>

                    <button class="btn btn-pet-primary auth-submit" type="submit">Masuk</button>
                </form>

                <p class="auth-subtitle mt-4 mb-0 text-center">
                    Belum punya akun?
                    <a class="auth-link" href="<?php echo e(route('register')); ?>">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/auth/login.blade.php ENDPATH**/ ?>