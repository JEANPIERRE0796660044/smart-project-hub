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
        .sidebar { background: #1e293b; color: #fff; min-height: 100vh; width: 240px; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 20px; display: block; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .brand { padding: 20px; font-weight: 700; font-size: 1.2rem; color: #fff; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; left: -240px; z-index: 1050; transition: left 0.3s; }
            .sidebar.show { left: 0; }
            .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1040; }
            .sidebar-backdrop.show { display: block; }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <?php if(auth()->guard()->check()): ?>
    <div class="sidebar-backdrop" id="backdrop" onclick="toggleSidebar()"></div>
    <aside class="sidebar d-flex flex-column" id="sidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <span><i class="bi bi-diagram-3"></i> SPH</span>
            <button class="btn btn-sm text-white d-md-none" onclick="toggleSidebar()"><i class="bi bi-x-lg"></i></button>
        </div>
        <nav class="flex-grow-1">
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?php echo e(route('projects.index')); ?>" class="<?php echo e(request()->routeIs('projects.*') ? 'active' : ''); ?>"><i class="bi bi-folder"></i> Projects</a>
            <a href="<?php echo e(route('tasks.index')); ?>" class="<?php echo e(request()->routeIs('tasks.*') ? 'active' : ''); ?>"><i class="bi bi-check2-square"></i> Tasks</a>
            <a href="<?php echo e(route('finance.index')); ?>" class="<?php echo e(request()->routeIs('finance.*') ? 'active' : ''); ?>"><i class="bi bi-cash-coin"></i> Finance</a>
            <a href="<?php echo e(route('attendance.index')); ?>" class="<?php echo e(request()->routeIs('attendance.index') ? 'active' : ''); ?>"><i class="bi bi-clock"></i> Attendance (Bose)</a>
            <a href="<?php echo e(route('attendance.my')); ?>" class="<?php echo e(request()->routeIs('attendance.my') ? 'active' : ''); ?>"><i class="bi bi-person-clock"></i> My Attendance</a>
            <a href="<?php echo e(route('hr.index')); ?>" class="<?php echo e(request()->routeIs('hr.*') ? 'active' : ''); ?>"><i class="bi bi-people"></i> Human Resources</a>
            <a href="<?php echo e(route('documents.index')); ?>" class="<?php echo e(request()->routeIs('documents.*') ? 'active' : ''); ?>"><i class="bi bi-file-earmark-text"></i> Documents</a>
            <a href="<?php echo e(route('payroll.index')); ?>" class="<?php echo e(request()->routeIs('payroll.*') ? 'active' : ''); ?>"><i class="bi bi-cash-stack"></i> Payroll</a>
        </nav>
        <div class="p-3 border-top border-secondary">
            <div class="mb-2 small"><?php echo e(auth()->user()->name); ?></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </aside>
    <?php endif; ?>
    <main class="flex-grow-1 main-content">
        <div class="d-md-none bg-dark text-white p-2 d-flex justify-content-between align-items-center">
            <?php if(auth()->guard()->check()): ?>
            <button class="btn btn-sm text-white" onclick="toggleSidebar()"><i class="bi bi-list fs-5"></i></button>
            <?php endif; ?>
            <span class="fw-bold"><i class="bi bi-diagram-3"></i> SPH</span>
            <span></span>
        </div>
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show m-3"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show m-3"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('backdrop').classList.toggle('show');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\REB\sph\resources\views/layouts/app.blade.php ENDPATH**/ ?>