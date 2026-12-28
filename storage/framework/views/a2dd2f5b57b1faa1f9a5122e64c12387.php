<?php $__env->startSection('title','Test'); ?>
<?php $__env->startSection('heading', $item ? 'Edit Test' : 'Add Test'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e($item ? route('admin.tests.update',$item) : route('admin.tests.store')); ?>" class="card card-body" style="max-width:700px">
  <?php echo csrf_field(); ?> <?php if($item): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Test Name *</label><input name="test_name" class="form-control" value="<?php echo e(old('test_name',$item->test_name ?? '')); ?>"></div>
    <div class="col-md-4"><label class="form-label">Test Code *</label><input name="test_code" class="form-control" value="<?php echo e(old('test_code',$item->test_code ?? '')); ?>"></div>
    <div class="col-md-5"><label class="form-label">Department *</label><select name="department_id" class="form-select"><option value="">Select</option>
      <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->department_id); ?>" <?php if(old('department_id',$item->department_id ?? '')==$d->department_id): echo 'selected'; endif; ?>><?php echo e($d->department_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-3"><label class="form-label">Price (₹) *</label><input type="number" step="0.01" min="0" name="price" class="form-control" value="<?php echo e(old('price',$item->price ?? '')); ?>"></div>
    <div class="col-md-4"><label class="form-label">Availability *</label><select name="availability" class="form-select">
      <?php $__currentLoopData = ['Available','Unavailable']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(old('availability',$item->availability ?? 'Available')==$a): echo 'selected'; endif; ?>><?php echo e($a); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-12"><label class="form-label">Preparation Instructions</label><textarea name="preparation_instructions" rows="3" class="form-control"><?php echo e(old('preparation_instructions',$item->preparation_instructions ?? '')); ?></textarea></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save</button> <a href="<?php echo e(route('admin.tests.index')); ?>" class="btn btn-light">Cancel</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\labcare\resources\views/admin/tests/form.blade.php ENDPATH**/ ?>