

<?php $__env->startSection('title', 'PetStore — kebutuhan terbaik untuk sahabatmu'); ?>
<?php $__env->startSection('meta_description', 'Temukan makanan, perlengkapan, dan kebutuhan pilihan untuk anjing, kucing, burung, ikan, dan hewan kecil.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero-section" id="top">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-copy">
                        <span class="eyebrow"><span class="eyebrow-dot"></span> Untuk hidup yang lebih ceria bersama mereka</span>
                        <h1 class="hero-title">Semua yang mereka butuhkan, <span>dengan sepenuh hati.</span></h1>
                        <p class="hero-description">
                            Dari makanan bernutrisi sampai perlengkapan sehari-hari, temukan pilihan yang membuat sahabat kecilmu merasa disayang.
                        </p>
                        <div class="hero-actions">
                            <a class="btn btn-pet-primary" href="#products">
                                Belanja sekarang
                                <span class="ms-2" aria-hidden="true">&rarr;</span>
                            </a>
                            <a class="btn btn-pet-outline" href="#categories">Jelajahi kategori</a>
                        </div>
                        <div class="hero-proof">
                            <div class="proof-avatars" aria-hidden="true">
                                <span>🐶</span><span>🐱</span><span>🐰</span>
                            </div>
                            <span>Untuk setiap teman yang kamu sayangi</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-art-wrap">
                        <img class="hero-art" src="<?php echo e(asset('images/pet-hero.svg')); ?>" alt="Ilustrasi anjing dan kucing duduk bersama dengan nyaman" width="660" height="520">
                        <div class="hero-floating-card hero-floating-card-one">
                            <span class="floating-icon" aria-hidden="true">♥</span>
                            <strong>Pilihan penuh perhatian</strong>
                            <small>Untuk teman berbulu kesayangan</small>
                        </div>
                        <div class="hero-floating-card hero-floating-card-two">
                            <strong>Untuk rutinitas harian</strong>
                            <small>Pilihan kebutuhan dalam satu tempat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="categories">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Belanja sesuai temanmu</span>
                <h2 class="section-title">Kebutuhan untuk setiap paw</h2>
                <p class="section-subtitle">Pilih kategori dan temukan hal-hal kecil yang membuat mereka merasa nyaman.</p>
            </div>

            <div class="category-grid">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $categoryEmoji = match ($category->slug) {
                            'anjing' => '🐕',
                            'kucing' => '🐈',
                            'burung' => '🐦',
                            'ikan' => '🐠',
                            'hewan-kecil' => '🐹',
                            default => '🐾',
                        };
                        $categoryBackground = match ($loop->index % 5) {
                            0 => '#edf3e9',
                            1 => '#f8eee5',
                            2 => '#eef2f8',
                            3 => '#eaf4f1',
                            default => '#f3edf7',
                        };
                    ?>
                    <a class="category-card" href="<?php echo e(route('categories.show', ['category' => $category->slug])); ?>" style="--category-bg: <?php echo e($categoryBackground); ?>">
                        <span class="category-emoji" aria-hidden="true"><?php echo e($categoryEmoji); ?></span>
                        <strong><?php echo e($category->name); ?></strong>
                        <small>Jelajahi pilihan</small>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="section-subtitle">Kategori pilihan segera hadir.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space product-section" id="products">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div class="section-heading mb-0">
                    <span class="section-kicker">Baru untuk mereka</span>
                    <h2 class="section-title">Temukan yang terbaru</h2>
                    <p class="section-subtitle">Pilihan baru yang siap menemani rutinitas harian sahabatmu.</p>
                </div>
                <a class="section-link" href="<?php echo e(route('products.index')); ?>">Lihat pilihan terbaru <span aria-hidden="true">&rarr;</span></a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php $__empty_1 = true; $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <p class="section-subtitle">Produk pilihan segera hadir.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space bestseller-section" id="bestsellers">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div class="section-heading mb-0">
                    <span class="section-kicker">Disukai para pawrent</span>
                    <h2 class="section-title">Pilihan yang paling disayang</h2>
                    <p class="section-subtitle">Produk favorit untuk membantu membuat hari mereka lebih nyaman.</p>
                </div>
                <a class="section-link" href="<?php echo e(route('products.index')); ?>">Lihat favorit <span aria-hidden="true">&rarr;</span></a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php $__empty_1 = true; $__currentLoopData = $bestSellerProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <p class="section-subtitle">Produk favorit segera hadir.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-space benefit-section" id="about">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Kenapa PetStore?</span>
                <h2 class="section-title">Belanja kecil, rasa tenang yang besar.</h2>
                <p class="section-subtitle">Kami ingin membantu pawrent memilih kebutuhan sehari-hari dengan lebih mudah dan nyaman.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col">
                    <article class="benefit-card">
                        <span class="benefit-icon" aria-hidden="true">♡</span>
                        <h3>Pilihan yang dikurasi</h3>
                        <p>Produk pilihan untuk menemani rutinitas dan kenyamanan hewan kesayanganmu.</p>
                    </article>
                </div>
                <div class="col">
                    <article class="benefit-card">
                        <span class="benefit-icon" aria-hidden="true">⌂</span>
                        <h3>Belanja dari rumah</h3>
                        <p>Jelajahi kebutuhan mereka dengan mudah, kapan pun kamu punya waktu.</p>
                    </article>
                </div>
                <div class="col">
                    <article class="benefit-card">
                        <span class="benefit-icon" aria-hidden="true">✦</span>
                        <h3>Untuk setiap pawrent</h3>
                        <p>Mulai dari teman berbulu sampai teman bersirip, ada pilihan untuk semuanya.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="testimonials">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Cerita dari para pawrent</span>
                <h2 class="section-title">Sedikit perhatian, banyak kebahagiaan</h2>
                <p class="section-subtitle">Contoh ulasan untuk pratinjau tampilan toko.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col">
                    <article class="testimonial-card">
                        <div class="testimonial-stars" aria-label="5 dari 5 bintang">★★★★★</div>
                        <p class="testimonial-quote">“Pilihan kebutuhannya terasa praktis. Milo sekarang punya semua yang dibutuhkan untuk hari-harinya.”</p>
                        <div class="testimonial-person">
                            <span class="testimonial-avatar" aria-hidden="true">RA</span>
                            <span><strong>Rani A.</strong><small>pawrent Milo</small></span>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="testimonial-card">
                        <div class="testimonial-stars" aria-label="5 dari 5 bintang">★★★★★</div>
                        <p class="testimonial-quote">“Mencari makanan dan perlengkapan kucing jadi terasa lebih mudah. Suka tampilan tokonya yang rapi.”</p>
                        <div class="testimonial-person">
                            <span class="testimonial-avatar" aria-hidden="true">DP</span>
                            <span><strong>Dimas P.</strong><small>pawrent Luna</small></span>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="testimonial-card">
                        <div class="testimonial-stars" aria-label="5 dari 5 bintang">★★★★★</div>
                        <p class="testimonial-quote">“Kategori produknya gampang dicari. Aku bisa fokus memilih yang cocok untuk teman kecilku.”</p>
                        <div class="testimonial-person">
                            <span class="testimonial-avatar" aria-hidden="true">NS</span>
                            <span><strong>Nadia S.</strong><small>pawrent Piko</small></span>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="contact-strip d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <span class="section-kicker">Senang bertemu denganmu</span>
                    <h2 class="section-title mb-2">Buat hari mereka lebih istimewa.</h2>
                    <p class="section-subtitle">Jelajahi pilihan kebutuhan yang dibuat dengan perhatian.</p>
                </div>
                <a class="btn btn-pet-primary flex-shrink-0" href="#products">Mulai jelajahi <span class="ms-2" aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\PetStore\resources\views/home.blade.php ENDPATH**/ ?>