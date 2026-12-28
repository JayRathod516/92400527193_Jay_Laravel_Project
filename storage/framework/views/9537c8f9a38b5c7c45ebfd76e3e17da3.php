<?php $__env->startSection('title','Bookings'); ?>
<?php $__env->startSection('heading','Test Bookings'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Patient reference or test"></div>
  <div class="col-md-2"><select name="status" class="form-select"><option value="">All statuses</option>
    <?php $__currentLoopData = ['Pending','Confirmed','Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status')==$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="col-md-2"><input type="date" name="date" value="<?php echo e(request('date')); ?>" class="form-control"></div>
  <div class="col-md-4"><button class="btn btn-primary">Filter</button> <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-light">Reset</a>
    <a href="<?php echo e(route('admin.bookings.create')); ?>" class="btn btn-success float-end">+ Create Booking</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Patient ref.</th><th>Patient</th><th>Requested test</th><th>Booking date</th><th>Status</th><th>Action</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->patient->patient_reference); ?></td><td><?php echo e($i->patient->patient_name); ?></td><td><?php echo e($i->test->test_name); ?></td><td><?php echo e($i->booking_date->format('d M Y')); ?></td>
    <td><span class="badge bg-<?php echo e(['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$i->status]); ?>"><?php echo e($i->status); ?></span></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.bookings.edit',$i)); ?>">Edit</a>
      <form class="d-inline" method="POST" action="<?php echo e(route('admin.bookings.destroy',$i)); ?>" onsubmit="return confirm('Delete this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="text-center text-muted">No bookings found.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>