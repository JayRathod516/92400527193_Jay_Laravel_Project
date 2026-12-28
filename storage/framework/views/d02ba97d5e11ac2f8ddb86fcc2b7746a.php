<?php $__env->startSection('title','Admin Dashboard'); ?>
<?php $__env->startSection('heading','Overview'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
  <?php $__currentLoopData = [['Total Tests',$totalTests],['Available Tests',$availableTests],['Total Bookings',$totalBookings],['Pending',$pending]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="col-md-3"><div class="card stat shadow-sm"><div class="card-body"><div class="text-muted small"><?php echo e($l); ?></div><div class="fs-2 fw-bold"><?php echo e($v); ?></div></div></div></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<h6>Recent bookings</h6>
<table class="table table-sm bg-white">
  <thead class="table-light"><tr><th>Patient ref.</th><th>Test</th><th>Date</th><th>Status</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($b->patient->patient_reference); ?></td><td><?php echo e($b->test->test_name); ?></td><td><?php echo e($b->booking_date->format('d M Y')); ?></td>
      <td><span class="badge bg-<?php echo e(['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$b->status]); ?>"><?php echo e($b->status); ?></span></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="4" class="text-center text-muted">No bookings yet.</td></tr>
  <?php endif; ?>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>