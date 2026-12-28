<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $__env->yieldContent('title', 'LABCARE'); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 body{background:#f3f6fb}
 .side{background:#162b4a;min-height:100vh;width:230px;flex-shrink:0}
 .side a.nav-i{color:#cfd9e8;display:block;padding:.55rem 1rem;border-radius:6px;text-decoration:none;margin-bottom:2px}
 .side a.nav-i.active,.side a.nav-i:hover{background:#264a7a;color:#fff}
 .stat{border:0;border-radius:10px}
</style>
</head>
<body>
<?php
  $isAdmin = auth()->user()->isAdmin();
  $menu = $isAdmin ? [
    ['Overview','admin.dashboard','admin.dashboard'],
    ['Laboratory Tests','admin.tests.index','admin.tests.*'],
    ['Departments','admin.departments.index','admin.departments.*'],
    ['Bookings','admin.bookings.index','admin.bookings.*'],
    ['Patients','admin.patients.index','admin.patients.*'],
  ] : [
    ['Overview','user.dashboard','user.dashboard'],
    ['Available Tests','user.tests','user.tests'],
    ['My Bookings','user.bookings.index','user.bookings.index'],
    ['New Booking','user.bookings.create','user.bookings.create'],
  ];
?>
<div class="d-flex">
  <aside class="side p-3">
    <h5 class="text-white mb-1">LABCARE</h5>
    <div class="small text-info mb-3"><?php echo e($isAdmin ? 'Admin Panel' : 'User Panel'); ?></div>
    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$route,$pattern]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a class="nav-i <?php echo e(request()->routeIs($pattern) ? 'active' : ''); ?>" href="<?php echo e(route($route)); ?>"><?php echo e($label); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4"><?php echo csrf_field(); ?>
      <button class="btn btn-outline-light btn-sm w-100">Logout</button>
    </form>
  </aside>
  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
      <h4 class="mb-0"><?php echo $__env->yieldContent('heading'); ?></h4>
      <span class="text-muted small"><?php echo e(auth()->user()->name); ?> (<?php echo e(ucfirst(auth()->user()->role)); ?>) | <?php echo e(now()->format('d M Y')); ?></span>
    </div>
    <?php if(session('success')): ?><div class="alert alert-success py-2"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-danger py-2"><?php echo e(session('error')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="alert alert-danger py-2"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH E:\laragon\www\labcare\resources\views/layouts/app.blade.php ENDPATH**/ ?>