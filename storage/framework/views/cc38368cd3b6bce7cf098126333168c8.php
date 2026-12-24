<?php $__env->startSection('title', 'Dashboard â€” SPH'); ?>
<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <h2 class="mb-4">Welcome, <?php echo e(auth()->user()->name); ?> ðŸ‘‹</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Projects</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\ProjectManagement\Models\Project::count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\TaskManagement\Models\Task::count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks Done</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\TaskManagement\Models\Task::where('status', 'done')->count()); ?></div></div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/dashboard.blade.php ENDPATH**/ ?>