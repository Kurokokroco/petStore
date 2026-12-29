<footer class="store-footer" id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="navbar-brand mb-3" href="<?php echo e(route('home')); ?>">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 12.4c-2.6-2.2-6.3-.1-5.2 2.8.8 2.2 3.2 2 5.2 1.7 2 .3 4.4.5 5.2-1.7 1.1-2.9-2.6-5-5.2-2.8Z" fill="currentColor"/>
                            <ellipse cx="5.2" cy="8.1" rx="2" ry="2.6" transform="rotate(-24 5.2 8.1)" fill="currentColor"/>
                            <ellipse cx="10" cy="5.8" rx="2" ry="2.6" transform="rotate(-8 10 5.8)" fill="currentColor"/>
                            <ellipse cx="15" cy="5.8" rx="2" ry="2.6" transform="rotate(8 15 5.8)" fill="currentColor"/>
                            <ellipse cx="18.8" cy="8.1" rx="2" ry="2.6" transform="rotate(24 18.8 8.1)" fill="currentColor"/>
                        </svg>
                    </span>
                    <span>PetStore</span>
                </a>
                <p class="mb-0" style="max-width: 24rem">
                    Pilihan kebutuhan hewan peliharaan yang dikurasi dengan perhatian, agar hari-hari bersama mereka terasa lebih menyenangkan.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="footer-heading">Jelajahi</h2>
                <a class="footer-link" href="<?php echo e(route('home')); ?>#categories">Kategori</a>
                <a class="footer-link" href="<?php echo e(route('products.index')); ?>">Semua produk</a>
                <a class="footer-link" href="<?php echo e(route('home')); ?>#bestsellers">Terlaris</a>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="footer-heading">Tentang</h2>
                <a class="footer-link" href="<?php echo e(route('home')); ?>#about">Kenapa PetStore</a>
                <a class="footer-link" href="<?php echo e(route('home')); ?>#testimonials">Ulasan</a>
                <a class="footer-link" href="#contact">Hubungi kami</a>
            </div>

            <div class="col-lg-3">
                <h2 class="footer-heading">Untuk pawrent</h2>
                <p class="mb-0" style="font-size: .85rem; line-height: 1.7">
                    Butuh bantuan memilih kebutuhan si kecil? Informasi layanan pelanggan akan tersedia saat toko online diluncurkan.
                </p>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>&copy; <?php echo e(now()->year); ?> PetStore. Dibuat dengan sepenuh hati untuk sahabat berbulu.</span>
            <span>Teman baik untuk setiap pawrent.</span>
        </div>
    </div>
</footer><?php /**PATH D:\laragon\www\PetStore\resources\views\components\site-footer.blade.php ENDPATH**/ ?>