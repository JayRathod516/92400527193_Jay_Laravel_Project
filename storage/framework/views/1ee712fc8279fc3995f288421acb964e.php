<?php $__env->startSection('title','Patients'); ?>
<?php $__env->startSection('heading','Patients'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search by name or reference"></div>
  <div class="col-md-7"><button class="btn btn-primary">Search</button> <a href="<?php echo e(route('admin.patients.index')); ?>" class="btn btn-light">Reset</a>
    <a href="<?php echo e(route('admin.patients.create')); ?>" class="btn btn-success float-end">+ Add Patient</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Reference</th><th>Name</th><th>Contact</th><th>Email</th><th>Action</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->patient_reference); ?></td><td><?php echo e($i->patient_name); ?></td><td><?php echo e($i->contact_number); ?></td><td><?php echo e($i->email); ?></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.patients.edit',$i)); ?>">Edit</a>
      <form class="d-inline" method="POST" action="<?php echo e(route('admin.patients.destroy',$i)); ?>" onsubmit="return confirm('Delete this patient and their bookings?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5" class="text-center text-muted">No patients.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/patients/index.blade.php ENDPATH**/ ?>