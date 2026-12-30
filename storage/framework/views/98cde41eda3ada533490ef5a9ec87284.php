<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#103a2b">
    <title><?php echo $__env->yieldContent('title', 'Admin — PetStore'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="navbar-brand admin-brand" href="<?php echo e(route('admin.dashboard')); ?>">
            <span class="brand-mark" aria-hidden="true">🐾</span>
            <span>PetStore</span>
        </a>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo $__env->yieldContent('nav-dashboard'); ?>">Ringkasan</a>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo $__env->yieldContent('nav-products'); ?>">Produk</a>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="<?php echo $__env->yieldContent('nav-categories'); ?>">Kategori</a>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo $__env->yieldContent('nav-orders'); ?>">Pesanan</a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo $__env->yieldContent('nav-users'); ?>">Pengguna</a>
        </nav>
        <div class="admin-sidebar-footer">
            <a href="<?php echo e(route('home')); ?>">Lihat toko</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <div class="admin-shell">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu admin">☰</button>
            <div>
                <strong>Admin PetStore</strong>
                <small><?php echo e(auth()->user()->name); ?></small>
            </div>
        </header>
        <main class="admin-main">
            <div class="container-fluid">
                <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH D:\laragon\www\PetStore\resources\views/layouts/admin.blade.php ENDPATH**/ ?>