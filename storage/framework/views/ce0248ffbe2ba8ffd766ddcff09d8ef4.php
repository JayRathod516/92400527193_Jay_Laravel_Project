<?php $__env->startSection('title','Available Tests'); ?>
<?php $__env->startSection('heading','Available Tests'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search by test name or code"></div>
  <div class="col-md-3"><select name="department_id" class="form-select"><option value="">All departments</option>
    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->department_id); ?>" <?php if(request('department_id')==$d->department_id): echo 'selected'; endif; ?>><?php echo e($d->department_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="col-md-4"><button class="btn btn-primary">Filter</button> <a href="<?php echo e(route('user.tests')); ?>" class="btn btn-light">Reset</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test</th><th>Code</th><th>Department</th><th>Price</th><th>Preparation</th><th></th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->test_name); ?></td><td><?php echo e($i->test_code); ?></td><td><?php echo e($i->department->department_name); ?></td><td>₹<?php echo e(number_format($i->price,2)); ?></td>
    <td class="small"><?php echo e($i->preparation_instructions ?: '-'); ?></td>
    <td><a class="btn btn-sm btn-primary" href="<?php echo e(route('user.bookings.create',['test_id'=>$i->test_id])); ?>">Book</a></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="text-center text-muted">No tests found.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/user/tests.blade.php ENDPATH**/ ?>