<?php $__env->startSection('title', 'Login â€” SPH'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">
    <div class="card p-4 w-100" style="max-width: 420px;">
        <h3 class="mb-3"><i class="bi bi-box-arrow-in-right"></i> Sign In</h3>
        <form method="POST" action="<?php echo e(route('login.post')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Sign In</button>
            <p class="text-center mt-3 small">Don't have an account? <a href="<?php echo e(route('register')); ?>">Register</a></p>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\REB\sph\resources\views/auth/login.blade.php ENDPATH**/ ?>