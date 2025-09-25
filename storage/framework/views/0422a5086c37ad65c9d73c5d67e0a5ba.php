<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('admin.owners.store')); ?>">
  <?php echo csrf_field(); ?>
  <div class="mb-2"><label>Name</label><input class="form-control" name="name"></div>
  <div class="mb-2"><label>Email</label><input class="form-control" name="email" type="email"></div>
  <div class="mb-2"><label>Password</label><input class="form-control" name="password" type="password"></div>
  <div class="mb-2"><label>Building Name</label><input class="form-control" name="building_name"></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Create Owner'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/admin/owners/create.blade.php ENDPATH**/ ?>