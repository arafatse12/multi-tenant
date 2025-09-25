<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('owner.flats.update',$flat)); ?>">
  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
  <div class="mb-2"><label>Flat Number</label><input class="form-control" name="flat_number" value="<?php echo e($flat->flat_number); ?>"></div>
  <div class="mb-2"><label>Owner Name</label><input class="form-control" name="owner_name" value="<?php echo e($flat->owner_name); ?>"></div>
  <div class="mb-2"><label>Owner Contact</label><input class="form-control" name="owner_contact" value="<?php echo e($flat->owner_contact); ?>"></div>
  <div class="mb-2"><label>Owner Email</label><input class="form-control" name="owner_email" type="email" value="<?php echo e($flat->owner_email); ?>"></div>
  <button class="btn btn-primary">Update</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Edit Flat'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/owner/flats/edit.blade.php ENDPATH**/ ?>