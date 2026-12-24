<?php $__env->startSection('title', 'Payroll — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Payroll</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newPeriodModal"><i class="bi bi-plus"></i> New Period</button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Periods</div><div class="fs-2 fw-bold"><?php echo e($periods->count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Payslips</div><div class="fs-2 fw-bold"><?php echo e($payslips->count()); ?></div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Total Net</div><div class="fs-2 fw-bold"><?php echo e(number_format($totalNet)); ?> RWF</div></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white"><h5 class="mb-0">Payroll Periods</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Start</th><th>End</th><th>Status</th><th>Payslips</th><th></th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($p->name); ?></td>
                        <td><?php echo e($p->start_date->format('Y-m-d')); ?></td>
                        <td><?php echo e($p->end_date->format('Y-m-d')); ?></td>
                        <td><span class="badge bg-info"><?php echo e($p->status); ?></span></td>
                        <td><?php echo e($p->payslips_count); ?></td>
                        <td class="text-end">
                            <form method="POST" action="<?php echo e(route('payroll.generate', $p)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-gear"></i> Generate</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No periods yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Payslips</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Employee</th><th>Period</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payslips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ps): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($ps->payslip_number); ?></code></td>
                        <td><?php echo e($ps->employee->first_name ?? '—'); ?> <?php echo e($ps->employee->last_name ?? ''); ?></td>
                        <td><?php echo e($ps->period->name ?? '—'); ?></td>
                        <td><?php echo e(number_format($ps->gross_salary)); ?></td>
                        <td class="text-danger"><?php echo e(number_format($ps->total_deductions)); ?></td>
                        <td class="fw-bold"><?php echo e(number_format($ps->net_salary)); ?> <?php echo e($ps->currency); ?></td>
                        <td><span class="badge bg-<?php echo e($ps->status === 'paid' ? 'success' : 'secondary'); ?>"><?php echo e($ps->status); ?></span></td>
                        <td class="text-end">
                            <?php if($ps->status !== 'paid'): ?>
                            <form method="POST" action="<?php echo e(route('payroll.payslips.paid', $ps)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-check"></i> Paid</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No payslips yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="newPeriodModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('payroll.periods.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>New Payroll Period</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" placeholder="December 2026" required></div>
                <div class="mb-3"><label class="form-label">Start Date *</label><input name="start_date" type="date" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">End Date *</label><input name="end_date" type="date" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/payroll/index.blade.php ENDPATH**/ ?>