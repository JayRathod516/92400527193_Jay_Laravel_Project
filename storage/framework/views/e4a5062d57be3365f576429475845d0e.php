<?php $__env->startSection('title','My Bookings'); ?>
<?php $__env->startSection('heading','My Bookings'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
    <?php $__currentLoopData = ['Pending','Confirmed','Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status')==$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="col-md-9"><button class="btn btn-primary">Filter</button> <a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-light">Reset</a>
    <a href="<?php echo e(route('user.bookings.create')); ?>" class="btn btn-success float-end">+ New Booking</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test</th><th>Department</th><th>Booking date</th><th>Status</th><th>Action</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->test->test_name); ?></td><td><?php echo e($i->test->department->department_name); ?></td><td><?php echo e($i->booking_date->format('d M Y')); ?></td>
    <td><span class="badge bg-<?php echo e(['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$i->status]); ?>"><?php echo e($i->status); ?></span></td>
    <td><?php if($i->status==='Pending'): ?>
      <form method="POST" action="<?php echo e(route('user.bookings.cancel',$i)); ?>" onsubmit="return confirm('Cancel this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-outline-danger">Cancel</button></form><?php endif; ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5" class="text-center text-muted">No bookings found.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/user/bookings/index.blade.php ENDPATH**/ ?>