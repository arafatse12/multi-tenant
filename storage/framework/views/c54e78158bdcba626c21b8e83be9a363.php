<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('owner.bills.create')); ?>" class="btn btn-primary mb-3">Create Bill</a>
<table class="table table-bordered">
  <thead><tr><th>#</th><th>Flat</th><th>Category</th><th>Month</th><th>Amount</th><th>Due CF</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e($b->id); ?></td>
      <td><?php echo e($b->flat->flat_number); ?></td>
      <td><?php echo e($b->category->name); ?></td>
      <td><?php echo e($b->month); ?></td>
      <td><?php echo e(number_format($b->amount,2)); ?></td>
      <td><?php echo e(number_format($b->due_carry_forward,2)); ?></td>
      <td><span class="badge bg-<?php echo e($b->status=='paid'?'success':'warning'); ?>"><?php echo e($b->status); ?></span></td>
      <td>
        <?php if($b->status=='unpaid'): ?>
          <form method="post" action="<?php echo e(route('owner.bills.pay',$b)); ?>" style="display:inline">
            <?php echo csrf_field(); ?> <button class="btn btn-sm btn-success">Mark Paid</button>
          </form>
        <?php endif; ?>
        <a class="btn btn-sm btn-secondary" href="<?php echo e(route('owner.bills.edit',$b)); ?>">Edit</a>
        <form method="post" action="<?php echo e(route('owner.bills.destroy',$b)); ?>" style="display:inline">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table>
<?php echo e($bills->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Bills'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/owner/bills/index.blade.php ENDPATH**/ ?>