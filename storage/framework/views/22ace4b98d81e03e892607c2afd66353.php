<?php $__env->startSection('title', 'My Attendance — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <h2 class="mb-4">My Attendance</h2>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="text-muted small">Today (<?php echo e(now()->format('Y-m-d')); ?>)</div>
                    <?php if($myToday && $myToday->clock_in): ?>
                        <div class="fs-4 fw-bold text-success">
                            <i class="bi bi-check-circle"></i>
                            <?php echo e($myToday->clock_in->format('H:i')); ?>

                            <?php if($myToday->clock_out): ?>
                                · <?php echo e($myToday->clock_out->format('H:i')); ?>

                            <?php endif; ?>
                        </div>
                        <div class="small text-muted">
                            <?php if($myToday->clock_out): ?>
                                Urasohotse
                            <?php else: ?>
                                Uri ku kazi
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="fs-4 fw-bold text-muted">Ntabwo winjiye</div>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if(!$myToday || !$myToday->clock_in): ?>
                        <form method="POST" action="<?php echo e(route('attendance.clock-in')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-success btn-lg"><i class="bi bi-box-arrow-in-right"></i> Clock In</button>
                        </form>
                    <?php elseif(!$myToday->clock_out): ?>
                        <form method="POST" action="<?php echo e(route('attendance.clock-out')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-warning btn-lg"><i class="bi bi-box-arrow-right"></i> Clock Out</button>
                        </form>
                    <?php else: ?>
                        <span class="badge bg-success fs-6">Byarangiye kuri uyu munsi</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">My History (30 days)</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Date</th><th>Clock In</th><th>Clock Out</th><th>Status</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $myRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($r->date->format('Y-m-d')); ?></td>
                        <td><?php echo e($r->clock_in ? $r->clock_in->format('H:i') : '—'); ?></td>
                        <td><?php echo e($r->clock_out ? $r->clock_out->format('H:i') : '—'); ?></td>
                        <td>
                            <?php if($r->status === 'present'): ?>
                                <span class="badge bg-success">Present</span>
                            <?php elseif($r->status === 'absent'): ?>
                                <span class="badge bg-danger">Absent</span>
                            <?php elseif($r->status === 'leave'): ?>
                                <span class="badge bg-warning">Leave</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e($r->status); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Nta attendance yanditswe</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/attendance/my.blade.php ENDPATH**/ ?>