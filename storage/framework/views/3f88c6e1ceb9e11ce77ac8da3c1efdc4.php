<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('owner.flats.create')); ?>" class="btn btn-primary mb-3">Create Flat</a>
<table class="table table-bordered">
  <thead><tr><th>#</th><th>Flat No.</th><th>Owner</th><th>Contact</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  <?php $__currentLoopData = $flats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e($f->id); ?></td>
      <td><?php echo e($f->flat_number); ?></td>
      <td><?php echo e($f->owner_name); ?></td>
      <td><?php echo e($f->owner_contact); ?></td>
      <td><?php echo e($f->owner_email); ?></td>
      <td>
        <a href="<?php echo e(route('owner.flats.edit',$f)); ?>" class="btn btn-sm btn-secondary">Edit</a>
        <form method="post" action="<?php echo e(route('owner.flats.destroy',$f)); ?>" style="display:inline">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table>
<?php echo e($flats->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Flats'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/owner/flats/index.blade.php ENDPATH**/ ?>