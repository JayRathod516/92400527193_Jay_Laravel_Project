<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>LABCARE Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#162b4a">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card shadow border-0" style="width:400px"><div class="card-body p-4">
    <h4 class="text-center mb-1">LABCARE</h4>
    <p class="text-center text-muted small">Laboratory Test Management System</p>
    <form method="POST" action="<?php echo e(route('login')); ?>"><?php echo csrf_field(); ?>
      <div class="mb-3"><label class="form-label">Username or Email</label>
        <input name="login" value="<?php echo e(old('login')); ?>" class="form-control <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" autofocus>
        <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
      <div class="mb-3"><label class="form-label">Password</label>
        <input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label" for="rem">Remember me</label></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center small mt-3 mb-0">New patient? <a href="<?php echo e(route('register')); ?>">Create account</a></p>
  </div></div>
</div>
</body></html>
<?php /**PATH E:\laragon\www\labcare\resources\views/auth/login.blade.php ENDPATH**/ ?>