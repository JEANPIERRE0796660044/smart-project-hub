<?php $__env->startSection('title', 'Finance — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Finance</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newCategoryModal"><i class="bi bi-tag"></i> New Category</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newTransactionModal"><i class="bi bi-plus"></i> New Transaction</button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Income</div><div class="fs-2 fw-bold text-success"><?php echo e(number_format($income)); ?> RWF</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Expense</div><div class="fs-2 fw-bold text-danger"><?php echo e(number_format($expense)); ?> RWF</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Balance</div><div class="fs-2 fw-bold"><?php echo e(number_format($income - $expense)); ?> RWF</div></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white"><h5 class="mb-0">Transactions</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Code</th><th>Date</th><th>Category</th><th>Description</th><th>Type</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($t->code); ?></code></td>
                        <td><?php echo e($t->transaction_date->format('Y-m-d')); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($t->category->name ?? '—'); ?></span></td>
                        <td><?php echo e($t->description ?? '—'); ?></td>
                        <td>
                            <?php if($t->type === 'income'): ?>
                                <span class="badge bg-success">Income</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Expense</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-bold"><?php echo e(number_format($t->amount)); ?> <?php echo e($t->currency); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Categories</h5></div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <span class="badge" style="background: <?php echo e($c->color ?? '#6b7280'); ?>"><?php echo e($c->name); ?> (<?php echo e($c->type); ?>)</span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <span class="text-muted">No categories yet</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newTransactionModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('finance.transactions.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>New Transaction</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">— Select —</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?> (<?php echo e($c->type); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Amount *</label><input name="amount" type="number" step="0.01" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Currency</label><input name="currency" class="form-control" value="RWF"></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label class="form-label">Date *</label><input name="transaction_date" type="date" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>

<div class="modal fade" id="newCategoryModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('finance.categories.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>New Category</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Color</label><input name="color" type="color" class="form-control form-control-color" value="#10b981"></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/finance/index.blade.php ENDPATH**/ ?>