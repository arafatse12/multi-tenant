<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('admin.tenants.store')); ?>">
  <?php echo csrf_field(); ?>
  <div class="mb-2"><label>Name</label><input class="form-control" name="name"></div>
  <div class="mb-2"><label>Contact</label><input class="form-control" name="contact"></div>
  <div class="mb-2"><label>Email</label><input class="form-control" name="email" type="email"></div>
  <div class="mb-2"><label>Building</label>
    <select class="form-select" name="building_id">
      <?php $__currentLoopData = $buildings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($b->id); ?>"><?php echo e($b->name); ?> (Owner: <?php echo e($b->owner->name); ?>)</option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Create Tenant'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/admin/tenants/create.blade.php ENDPATH**/ ?>