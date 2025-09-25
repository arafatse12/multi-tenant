<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('owner.flats.store')); ?>">
  <?php echo csrf_field(); ?>
  <div class="mb-2"><label>Flat Number</label><input class="form-control" name="flat_number"></div>
  <div class="mb-2"><label>Owner Name</label><input class="form-control" name="owner_name"></div>
  <div class="mb-2"><label>Owner Contact</label><input class="form-control" name="owner_contact"></div>
  <div class="mb-2"><label>Owner Email</label><input class="form-control" name="owner_email" type="email"></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Create Flat'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/owner/flats/create.blade.php ENDPATH**/ ?>