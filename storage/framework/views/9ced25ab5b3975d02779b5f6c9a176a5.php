<?php $__env->startSection('title','Laboratory Tests'); ?>
<?php $__env->startSection('heading','Laboratory Tests'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search by test name or code"></div>
  <div class="col-md-3"><select name="department_id" class="form-select"><option value="">All departments</option>
    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->department_id); ?>" <?php if(request('department_id')==$d->department_id): echo 'selected'; endif; ?>><?php echo e($d->department_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="col-md-2"><select name="availability" class="form-select"><option value="">All</option>
    <?php $__currentLoopData = ['Available','Unavailable']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('availability')==$a): echo 'selected'; endif; ?>><?php echo e($a); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="col-md-3"><button class="btn btn-primary">Filter</button> <a href="<?php echo e(route('admin.tests.index')); ?>" class="btn btn-light">Reset</a>
    <a href="<?php echo e(route('admin.tests.create')); ?>" class="btn btn-success float-end">+ Add Test</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test name</th><th>Code</th><th>Department</th><th>Price</th><th>Availability</th><th>Action</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->test_name); ?></td><td><?php echo e($i->test_code); ?></td><td><?php echo e($i->department->department_name); ?></td><td>₹<?php echo e(number_format($i->price,2)); ?></td>
    <td><span class="badge bg-<?php echo e($i->availability=='Available'?'success':'secondary'); ?>"><?php echo e($i->availability); ?></span></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.tests.show',$i)); ?>">View</a>
      <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.tests.edit',$i)); ?>">Edit</a>
      <form class="d-inline" method="POST" action="<?php echo e(route('admin.tests.destroy',$i)); ?>" onsubmit="return confirm('Delete this test?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="text-center text-muted">No tests found.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/tests/index.blade.php ENDPATH**/ ?>