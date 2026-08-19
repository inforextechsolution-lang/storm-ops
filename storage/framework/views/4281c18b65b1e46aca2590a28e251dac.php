<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e($title ?? 'Dashboard'); ?> — Storm-Ops</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/app.css')); ?>">
  <link rel="icon" href="data:image/svg+xml,<?php echo e(rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12.5L13 2z" fill="#38bdf8"/></svg>')); ?>">
</head>
<body>
<?php
  $u = auth()->user();
  $modules = config('stormops.modules');
?>
<div class="shell">
  <div class="scrim"></div>
  <aside class="sidebar">
    <div class="brand">
      <div class="bolt">🌩️</div>
      <div><b>Storm-Ops</b><small>Hail · PDR · Storm Response</small></div>
    </div>
    <nav class="nav">
      <div class="nav-label">Operate</div>
      <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $mod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $live  = \Illuminate\Support\Facades\Route::has($mod['route']);
          $canSee = \App\Support\Permissions::allowed($u, 'view', $key) || $key === 'dashboard';
          $roadmapVisible = $mod['phase'] > 1 && ($u->isSuper() || $u->hasRole('owner', 'manager'));
        ?>
        <?php if($live && $canSee): ?>
          <a href="<?php echo e(route($mod['route'])); ?>" class="<?php echo e(request()->routeIs($mod['route'].'*') || ($key === 'dashboard' && request()->routeIs('dashboard')) ? 'active' : ''); ?>">
            <?php echo \App\Support\Icon::get($mod['icon']); ?> <?php echo e($mod['label']); ?>

          </a>
        <?php elseif($roadmapVisible && !$live): ?>
          <span class="soon" title="Arrives in Phase <?php echo e($mod['phase']); ?> of the Storm-Ops rollout">
            <?php echo \App\Support\Icon::get($mod['icon']); ?> <?php echo e($mod['label']); ?> <span class="phase-tag">P<?php echo e($mod['phase']); ?></span>
          </span>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php if(\App\Support\Permissions::allowed($u, 'view', 'team') || \App\Support\Permissions::allowed($u, 'view', 'settings') || \App\Support\Permissions::allowed($u, 'view', 'activity')): ?>
        <div class="nav-label">Administer</div>
      <?php endif; ?>
      <?php if(\Illuminate\Support\Facades\Route::has('team.index') && \App\Support\Permissions::allowed($u, 'view', 'team')): ?>
        <a href="<?php echo e(route('team.index')); ?>" class="<?php echo e(request()->routeIs('team.*') ? 'active' : ''); ?>"><?php echo \App\Support\Icon::get('users'); ?> Team</a>
      <?php endif; ?>
      <?php if(\Illuminate\Support\Facades\Route::has('activity.index') && \App\Support\Permissions::allowed($u, 'view', 'activity')): ?>
        <a href="<?php echo e(route('activity.index')); ?>" class="<?php echo e(request()->routeIs('activity.*') ? 'active' : ''); ?>"><?php echo \App\Support\Icon::get('audit'); ?> Activity</a>
      <?php endif; ?>
      <?php if(\Illuminate\Support\Facades\Route::has('settings.edit') && \App\Support\Permissions::allowed($u, 'view', 'settings')): ?>
        <a href="<?php echo e(route('settings.edit')); ?>" class="<?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>"><?php echo \App\Support\Icon::get('gear'); ?> Settings</a>
      <?php endif; ?>
    </nav>
  </aside>

  <main class="main">
    <div class="topbar">
      <button class="hamburger" data-nav-toggle aria-label="Menu">☰</button>
      <h1><?php echo e($title ?? 'Dashboard'); ?></h1>
      <?php if($currentCompany): ?>
        <span class="company-pill"><span class="dot"></span><?php echo e($currentCompany->name); ?></span>
      <?php endif; ?>
      <div class="spacer"></div>
      <?php if($u->isSuper()): ?>
        <form method="post" action="<?php echo e(route('company.switch')); ?>" class="switcher">
          <?php echo csrf_field(); ?>
          <select name="company_id" onchange="this.form.submit()" title="Operate as company">
            <option value="">— platform view —</option>
            <?php $__currentLoopData = \App\Models\Company::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($c->id); ?>" <?php if($currentCompany && $currentCompany->id === $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </form>
      <?php endif; ?>
      <div class="user-chip">
        <span class="avatar"><?php echo e(strtoupper(substr($u->name, 0, 1))); ?></span>
        <span class="meta"><b><?php echo e($u->name); ?></b><span><?php echo e($u->roleLabel()); ?></span></span>
        <form method="post" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
          <button class="btn btn-ghost btn-sm" title="Sign out">Sign out</button>
        </form>
      </div>
    </div>

    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.demo-ribbon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>
<script src="<?php echo e(asset('assets/js/app.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/layouts/app.blade.php ENDPATH**/ ?>