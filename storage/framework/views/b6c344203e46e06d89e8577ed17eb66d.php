<?php $__env->startSection('title', 'Documents — SPH'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Documents</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newFolderModal"><i class="bi bi-folder-plus"></i> New Folder</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocModal"><i class="bi bi-upload"></i> Upload Document</button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white"><h5 class="mb-0">Folders</h5></div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <?php $__empty_1 = true; $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <span class="badge bg-primary"><i class="bi bi-folder"></i> <?php echo e($f->name); ?> (<?php echo e($f->documents_count); ?>)</span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <span class="text-muted">No folders yet</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Documents</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Folder</th><th>Size</th><th>Uploaded By</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><i class="bi bi-file-earmark"></i> <?php echo e($d->name); ?></td>
                        <td><?php echo e($d->folder->name ?? '—'); ?></td>
                        <td><?php echo e($d->file_size_formatted); ?></td>
                        <td><?php echo e($d->uploader->name ?? '—'); ?></td>
                        <td><?php echo e($d->created_at->format('Y-m-d H:i')); ?></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('documents.download', $d)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No documents yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="newFolderModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('documents.folders.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>New Folder</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>


<div class="modal fade" id="uploadDocModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="<?php echo e(route('documents.upload')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><h5>Upload Document</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3">
                    <label class="form-label">Folder</label>
                    <select name="folder_id" class="form-select">
                        <option value="">— None —</option>
                        <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($f->id); ?>"><?php echo e($f->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">File *</label><input name="file" type="file" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Upload</button></div>
        </form>
    </div></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/documents/index.blade.php ENDPATH**/ ?>