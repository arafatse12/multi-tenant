<?php $__env->startSection('content'); ?>
<div class="d-flex gap-3">
  <a class="btn btn-primary" href="<?php echo e(url('/demo/login-owner')); ?>">Login as Owner</a>
  <a class="btn btn-secondary" href="<?php echo e(url('/demo/login-admin')); ?>">Login as Admin</a>
  <a class="btn btn-outline-danger" href="<?php echo e(url('/demo/logout')); ?>">Logout</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Demo Login'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/demo-login.blade.php ENDPATH**/ ?>