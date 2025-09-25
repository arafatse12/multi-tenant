<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('owner.bills.store')); ?>">
  <?php echo csrf_field(); ?>
  <div class="mb-2"><label>Flat</label>
    <select class="form-select" name="flat_id"><?php $__currentLoopData = $flats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->id); ?>"><?php echo e($f->flat_number); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  </div>
  <div class="mb-2"><label>Category</label>
    <select class="form-select" name="bill_category_id"><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  </div>
  <div class="mb-2"><label>Month (YYYY-MM)</label><input class="form-control" name="month" placeholder="2025-09"></div>
  <div class="mb-2"><label>Amount</label><input class="form-control" type="number" step="0.01" name="amount"></div>
  <div class="mb-2"><label>Notes</label><textarea class="form-control" name="notes"></textarea></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Create Bill'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/owner/bills/create.blade.php ENDPATH**/ ?>