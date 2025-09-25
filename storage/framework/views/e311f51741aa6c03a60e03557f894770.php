<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('admin.tenants.create')); ?>" class="btn btn-primary mb-3">Create Tenant</a>
<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Building</th><th>Actions</th></tr></thead>
  <tbody>
  <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e($t->id); ?></td>
      <td><?php echo e($t->name); ?></td>
      <td><?php echo e($t->email); ?></td>
      <td><?php echo e($t->building->name ?? '-'); ?></td>
      <td>
        <form method="post" action="<?php echo e(route('admin.tenants.destroy',$t)); ?>" style="display:inline">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table>
<?php echo e($tenants->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Tenants'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/admin/tenants/index.blade.php ENDPATH**/ ?>