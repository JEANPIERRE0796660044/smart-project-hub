<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SPH — Smart Project Hub'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #fff; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 20px; display: block; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .brand { padding: 20px; font-weight: 700; font-size: 1.2rem; color: #fff; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="d-flex">
    <?php if(auth()->guard()->check()): ?>
    <div class="sidebar d-flex flex-column" style="width: 240px;">
        <div class="brand"><i class="bi bi-diagram-3"></i> SPH</div>
        <nav class="flex-grow-1">
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?php echo e(route('projects.index')); ?>" class="<?php echo e(request()->routeIs('projects.*') ? 'active' : ''); ?>"><i class="bi bi-folder"></i> Projects</a>
            <a href="<?php echo e(route('tasks.index')); ?>" class="<?php echo e(request()->routeIs('tasks.*') ? 'active' : ''); ?>"><i class="bi bi-check2-square"></i> Tasks</a>
        </nav>
        <div class="p-3 border-top border-secondary">
            <div class="mb-2 small"><?php echo e(auth()->user()->name); ?></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
    <main class="flex-grow-1"><?php echo $__env->yieldContent('content'); ?></main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html><?php /**PATH C:\Users\REB\sph\resources\views/layouts/app.blade.php ENDPATH**/ ?>