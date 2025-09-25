<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($title ?? 'MTMS'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4"><?php echo e($title ?? 'MTMS'); ?></h1>
  <?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
  <?php endif; ?>
  <?php echo $__env->yieldContent('content'); ?>
</div>
</body>
</html>
<?php /**PATH /home/greenosoft/Public/officeProject/mtms-laravel-fixed/resources/views/layouts/app.blade.php ENDPATH**/ ?>