<?php $__env->startSection('title', 'SPH â€” Smart Project Hub'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="text-center p-4">
        <h1 class="display-3 fw-bold text-primary"><i class="bi bi-diagram-3"></i> SPH</h1>
        <p class="lead text-muted">Smart Project Hub â€” Manage your projects, teams, and work in one place.</p>
        <div class="mt-4">
            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg me-2 mb-2"><i class="bi bi-box-arrow-in-right"></i> Sign In</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-primary btn-lg mb-2"><i class="bi bi-person-plus"></i> Get Started</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/home.blade.php ENDPATH**/ ?>