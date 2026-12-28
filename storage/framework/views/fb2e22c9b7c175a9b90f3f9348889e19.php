<?php $__env->startSection('title','Departments'); ?>
<?php $__env->startSection('heading','Departments'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('admin.departments.create')); ?>" class="btn btn-primary btn-sm mb-3">+ Add Department</a>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>#</th><th>Name</th><th>Description</th><th>Tests</th><th>Action</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr><td><?php echo e($i->department_id); ?></td><td><?php echo e($i->department_name); ?></td><td><?php echo e($i->description); ?></td><td><?php echo e($i->tests_count); ?></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.departments.edit',$i)); ?>">Edit</a>
      <form class="d-inline" method="POST" action="<?php echo e(route('admin.departments.destroy',$i)); ?>" onsubmit="return confirm('Delete this department?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5" class="text-center text-muted">No departments.</td></tr>
  <?php endif; ?>
</table>
<?php echo e($items->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/departments/index.blade.php ENDPATH**/ ?>