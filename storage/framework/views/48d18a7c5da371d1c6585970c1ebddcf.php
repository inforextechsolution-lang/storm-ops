<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e($title ?? 'Document signing'); ?> — Storm-Ops</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/app.css')); ?>">
  <link rel="icon" href="data:image/svg+xml,<?php echo e(rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12.5L13 2z" fill="#38bdf8"/></svg>')); ?>">
  <style>
    body.guest{align-items:flex-start;padding:28px 14px}
    .sign-card{width:100%;max-width:760px;background:var(--card);border:1px solid var(--line-soft);border-radius:var(--radius);box-shadow:var(--shadow);padding:22px 22px 14px}
    .sign-brand{display:flex;align-items:center;gap:10px;margin-bottom:14px}
    .sign-brand .bolt{font-size:26px}
    .sign-brand small{display:block;color:var(--text-faint);font-weight:400}
    .sign-doc{white-space:pre-line;padding:16px;border:1px solid var(--line-soft);border-radius:10px;background:var(--bg-soft);line-height:1.55}
    .sign-foot{color:var(--text-faint);font-size:12px;text-align:center;margin-top:16px}
  </style>
</head>
<body class="guest">
  <div class="sign-card">
    <div class="sign-brand">
      <div class="bolt">🌩️</div>
      <b><?php echo e($companyName ?? 'Storm-Ops'); ?> — Secure document signing<small>No account needed · this link is private to you · <?php echo e($expiry ?? ''); ?></small></b>
    </div>
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
    <div class="sign-foot">Powered by Storm-Ops · the operating system for hail &amp; PDR businesses</div>
  </div>
</body>
</html>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/layouts/sign.blade.php ENDPATH**/ ?>