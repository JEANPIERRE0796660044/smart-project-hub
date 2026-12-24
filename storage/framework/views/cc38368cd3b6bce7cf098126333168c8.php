<?php $__env->startSection('title', 'Dashboard â€” SPH'); ?>
<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <h2 class="mb-4">Welcome, <?php echo e(auth()->user()->name); ?> ðŸ‘‹</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Projects</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\ProjectManagement\Models\Project::count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\TaskManagement\Models\Task::count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks Done</div><div class="fs-2 fw-bold"><?php echo e(\App\Modules\TaskManagement\Models\Task::where('status', 'done')->count()); ?></div></div></div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="text-muted small">My Attendance (Today)</div>
                    <?php
                        $myAtt = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', auth()->id())->whereDate('date', now()->toDateString())->first();
                    ?>
                    <?php if($myAtt && $myAtt->clock_in): ?>
                        <div class="fs-4 fw-bold text-success">
                            <i class="bi bi-check-circle"></i> <?php echo e($myAtt->clock_in->format('H:i')); ?>

                            <?php if($myAtt->clock_out): ?> · <?php echo e($myAtt->clock_out->format('H:i')); ?> <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="fs-4 fw-bold text-muted">Ntabwo winjiye</div>
                    <?php endif; ?>
                </div>
                <a href="<?php echo e(route('attendance.my')); ?>" class="btn btn-outline-primary">Reba Attendance Yose</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/dashboard.blade.php ENDPATH**/ ?>