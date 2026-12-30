<?php $__env->startSection('title', 'Checkout — PetStore'); ?>
<?php $__env->startSection('meta_description', 'Selesaikan pesanan kebutuhan hewan peliharaan Anda di PetStore.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="checkout-section">
        <div class="container">
            <nav aria-label="Breadcrumb" class="catalog-breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo e(route('cart.index')); ?>">Keranjang</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Checkout</span>
            </nav>

            <div class="checkout-heading">
                <span class="section-kicker">Langkah terakhir</span>
                <h1 class="section-title">Checkout pesanan</h1>
            </div>

            <form method="POST" action="<?php echo e(route('checkout.store')); ?>">
                <?php echo csrf_field(); ?>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="checkout-panel">
                            <h2 class="h5">Informasi penerima</h2>

                            <?php $__errorArgs = ['cart'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="checkout-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <div class="mb-3">
                                <label class="form-label" for="recipientName">Nama penerima</label>
                                <input
                                    class="form-control"
                                    id="recipientName"
                                    name="recipient_name"
                                    type="text"
                                    value="<?php echo e(old('recipient_name', auth()->user()->name)); ?>"
                                    maxlength="255"
                                    minlength="3"
                                    required
                                >
                                <?php $__errorArgs = ['recipient_name'];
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

                            <div class="mb-3">
                                <label class="form-label" for="recipientPhone">Nomor telepon</label>
                                <input
                                    class="form-control"
                                    id="recipientPhone"
                                    name="phone"
                                    type="tel"
                                    value="<?php echo e(old('phone')); ?>"
                                    maxlength="30"
                                    placeholder="Contoh: 081234567890"
                                    required
                                >
                                <?php $__errorArgs = ['phone'];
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

                            <div class="mb-3">
                                <label class="form-label" for="shippingAddress">Alamat lengkap</label>
                                <textarea
                                    class="form-control"
                                    id="shippingAddress"
                                    name="shipping_address"
                                    rows="4"
                                    maxlength="2000"
                                    minlength="10"
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos"
                                    required
                                ><?php echo e(old('shipping_address')); ?></textarea>
                                <?php $__errorArgs = ['shipping_address'];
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
                                <label class="form-label" for="orderNotes">Catatan pesanan <span class="text-muted">(opsional)</span></label>
                                <textarea
                                    class="form-control"
                                    id="orderNotes"
                                    name="notes"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Contoh: letakkan paket di depan pintu"
                                ><?php echo e(old('notes')); ?></textarea>
                                <?php $__errorArgs = ['notes'];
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

                            <h2 class="h5">Metode pembayaran</h2>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" <?php if(old('payment_method', 'cod') === 'cod'): echo 'checked'; endif; ?>>
                                    <span>
                                        <strong>Bayar di tempat</strong>
                                        <small>Pembayaran dilakukan saat pesanan diterima.</small>
                                    </span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" <?php if(old('payment_method') === 'bank_transfer'): echo 'checked'; endif; ?>>
                                    <span>
                                        <strong>Transfer bank</strong>
                                        <small>Instruksi pembayaran dikonfirmasi setelah pesanan dibuat.</small>
                                    </span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="e_wallet" <?php if(old('payment_method') === 'e_wallet'): echo 'checked'; endif; ?>>
                                    <span>
                                        <strong>E-wallet</strong>
                                        <small>Pembayaran diverifikasi setelah pesanan dibuat.</small>
                                    </span>
                                </label>
                            </div>
                            <?php $__errorArgs = ['payment_method'];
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
                    </div>

                    <div class="col-lg-5">
                        <aside class="checkout-summary">
                            <h2 class="h5">Ringkasan pesanan</h2>
                            <div class="checkout-product-list">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $lineTotal = (float) $item->product->price * $item->quantity;
                                    ?>
                                    <div class="checkout-product">
                                        <div>
                                            <strong><?php echo e($item->product->name); ?></strong>
                                            <small><?php echo e($item->quantity); ?> × Rp<?php echo e(number_format((float) $item->product->price, 0, ',', '.')); ?></small>
                                        </div>
                                        <strong>Rp<?php echo e(number_format($lineTotal, 0, ',', '.')); ?></strong>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="checkout-summary-total">
                                <span>Total pembayaran</span>
                                <strong>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></strong>
                            </div>
                            <button class="btn btn-pet-primary checkout-submit" type="submit">Buat pesanan</button>
                        </aside>
                    </div>
                </div>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views\checkout\index.blade.php ENDPATH**/ ?>