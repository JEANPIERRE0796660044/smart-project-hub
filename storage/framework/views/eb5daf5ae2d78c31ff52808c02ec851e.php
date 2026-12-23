<?php $__env->startSection('title', 'Tasks — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tasks</h2>
    </div>
    <div class="card">
        <table class="table table-hover mb-0">
            <thead><tr><th>Code</th><th>Title</th><th>Status</th><th>Priority</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><code><?php echo e($t->code); ?></code></td>
                    <td><?php echo e($t->title); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($t->status); ?></span></td>
                    <td><span class="badge bg-warning"><?php echo e($t->priority); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No tasks yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/tasks/index.blade.php ENDPATH**/ ?>