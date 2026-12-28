<?php $__env->startSection('title','My Dashboard'); ?>
<?php $__env->startSection('heading','Welcome, '.auth()->user()->name); ?>
<?php $__env->startSection('content'); ?>
<p class="text-muted">Your patient reference: <strong><?php echo e($patient->patient_reference ?? 'N/A'); ?></strong></p>
<div class="row g-3 mb-4">
  <?php $__currentLoopData = [['Available Tests',$availableTests],['My Bookings',$myTotal],['My Pending',$myPending]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="col-md-4"><div class="card stat shadow-sm"><div class="card-body"><div class="text-muted small"><?php echo e($l); ?></div><div class="fs-2 fw-bold"><?php echo e($v); ?></div></div></div></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<a href="<?php echo e(route('user.bookings.create')); ?>" class="btn btn-primary btn-sm mb-3">+ Book a Test</a>
<h6>Recent bookings</h6>
<table class="table table-sm bg-white">
  <thead class="table-light"><tr><th>Test</th><th>Date</th><th>Status</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($b->test->test_name); ?></td><td><?php echo e($b->booking_date->format('d M Y')); ?></td>
      <td><span class="badge bg-<?php echo e(['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$b->status]); ?>"><?php echo e($b->status); ?></span></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="3" class="text-center text-muted">No bookings yet.</td></tr>
  <?php endif; ?>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/user/dashboard.blade.php ENDPATH**/ ?>