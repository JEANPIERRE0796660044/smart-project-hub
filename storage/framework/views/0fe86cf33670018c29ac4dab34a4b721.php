<?php $__env->startSection('title', 'Projects — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Projects</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="bi bi-plus"></i> New Project</button>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Code</th><th>Name</th><th>Status</th><th>Budget</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($p->code); ?></code></td>
                        <td><?php echo e($p->name); ?></td>
                        <td><span class="badge bg-info"><?php echo e($p->status); ?></span></td>
                        <td><?php echo e(number_format($p->budget ?? 0)); ?> <?php echo e($p->currency); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No projects yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('projects.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>New Project</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Budget</label><input name="budget" type="number" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Currency</label><input name="currency" class="form-control" value="RWF"></div>
                <input type="hidden" name="status" value="planning">
                <input type="hidden" name="owner_id" value="<?php echo e(auth()->id()); ?>">
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/projects/index.blade.php ENDPATH**/ ?>