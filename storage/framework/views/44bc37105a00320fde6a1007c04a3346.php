<?php $__env->startSection('title', 'Attendance — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Attendance</h2>
        <div class="d-flex gap-2">
            <?php if(!$myToday || !$myToday->clock_in): ?>
                <form method="POST" action="<?php echo e(route('attendance.clock-in')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-success"><i class="bi bi-box-arrow-in-right"></i> Clock In</button>
                </form>
            <?php elseif(!$myToday->clock_out): ?>
                <form method="POST" action="<?php echo e(route('attendance.clock-out')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-warning"><i class="bi bi-box-arrow-right"></i> Clock Out</button>
                </form>
            <?php else: ?>
                <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Clocked in: <?php echo e($myToday->clock_in->format('H:i')); ?> · out: <?php echo e($myToday->clock_out->format('H:i')); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Present Today</div><div class="fs-2 fw-bold text-success"><?php echo e($present); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Absent Today</div><div class="fs-2 fw-bold text-danger"><?php echo e($absent); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">On Leave Today</div><div class="fs-2 fw-bold text-warning"><?php echo e($onLeave); ?></div></div></div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Recent Attendance</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Date</th><th>User</th><th>Clock In</th><th>Clock Out</th><th>Status</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($r->date->format('Y-m-d')); ?></td>
                        <td><?php echo e($r->user->name ?? '—'); ?></td>
                        <td><?php echo e($r->clock_in ? $r->clock_in->format('H:i') : '—'); ?></td>
                        <td><?php echo e($r->clock_out ? $r->clock_out->format('H:i') : '—'); ?></td>
                        <td>
                            <?php if($r->status === 'present'): ?>
                                <span class="badge bg-success">Present</span>
                            <?php elseif($r->status === 'absent'): ?>
                                <span class="badge bg-danger">Absent</span>
                            <?php elseif($r->status === 'leave'): ?>
                                <span class="badge bg-warning">Leave</span>
                            <?php elseif($r->status === 'late'): ?>
                                <span class="badge bg-info">Late</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e($r->status); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No attendance records yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/attendance/index.blade.php ENDPATH**/ ?>