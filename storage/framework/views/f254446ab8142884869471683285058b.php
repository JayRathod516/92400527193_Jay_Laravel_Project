<?php $__env->startSection('title','New Booking'); ?>
<?php $__env->startSection('heading','Create Booking'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('user.bookings.store')); ?>" class="card card-body" style="max-width:600px"><?php echo csrf_field(); ?>
  <div class="mb-3"><label class="form-label">Patient Reference</label><input class="form-control" value="<?php echo e($patient->patient_reference); ?>" disabled></div>
  <div class="mb-3"><label class="form-label">Requested Test *</label><select name="test_id" class="form-select"><option value="">Select laboratory test</option>
    <?php $__currentLoopData = $tests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->test_id); ?>" <?php if(old('test_id',$selected)==$t->test_id): echo 'selected'; endif; ?>><?php echo e($t->test_name); ?> - ₹<?php echo e(number_format($t->price,2)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div class="mb-3"><label class="form-label">Booking Date *</label><input type="date" name="booking_date" min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(old('booking_date')); ?>" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Status</label><input class="form-control" value="Pending" disabled></div>
  <div><button class="btn btn-primary">Save Booking</button> <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-light">Cancel</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/user/bookings/create.blade.php ENDPATH**/ ?>