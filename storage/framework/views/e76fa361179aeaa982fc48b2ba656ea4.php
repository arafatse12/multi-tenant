<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('admin.owners.create')); ?>" class="btn btn-primary mb-3">Create Owner</a>
<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  <?php $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e($o->id); ?></td>
      <td><?php echo e($o->name); ?></td>
      <td><?php echo e($o->email); ?></td>
      <td>
        <a class="btn btn-sm btn-secondary" href="<?php echo e(route('admin.owners.edit',$o)); ?>">Edit</a>
        <form method="post" action="<?php echo e(route('admin.owners.destroy',$o)); ?>" style="display:inline">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table>
<?php echo e($owners->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Owners'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/admin/owners/index.blade.php ENDPATH**/ ?>