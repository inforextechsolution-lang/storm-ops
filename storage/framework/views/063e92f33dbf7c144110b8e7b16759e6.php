<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e($title ?? 'Sign in'); ?> — Storm-Ops</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/app.css')); ?>">
  <link rel="icon" href="data:image/svg+xml,<?php echo e(rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12.5L13 2z" fill="#38bdf8"/></svg>')); ?>">
</head>
<body class="guest">
  <div class="auth-card">
    <div class="auth-brand">
      <div class="bolt">🌩️</div>
      <b>Storm-Ops</b>
      <div>The Operating System for Hail &amp; PDR Businesses</div>
    </div>
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
  </div>
</body>
</html>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/layouts/guest.blade.php ENDPATH**/ ?>