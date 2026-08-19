<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <input type="hidden" name="view" value="board">
    <div class="field" style="margin:0;flex:1;min-width:200px">
      <label>Search</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="RO #, customer, VIN, plate…">
    </div>
    <div class="field" style="margin:0">
      <label>Storm</label>
      <select class="input" name="storm">
        <option value="">All storms</option>
        <?php $__currentLoopData = $storms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($storm->id); ?>" <?php if((string) request('storm') === (string) $storm->id): echo 'selected'; endif; ?>><?php echo e($storm->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <button class="btn">Filter</button>
    <a class="btn btn-ghost" href="<?php echo e(route('repairs.index', array_filter(['view' => 'list', 'q' => request('q'), 'storm' => request('storm')]))); ?>">☰ List view</a>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'repairs')): ?>
      <a class="btn btn-primary" href="<?php echo e(route('repairs.create')); ?>">🔧 New Repair Order</a>
    <?php endif; ?>
  </form>
</div>

<?php if($canManage): ?>
  <p class="faint" style="margin:0 0 10px">🖐️ Drag cards between stages — works with mouse, touch &amp; pen. Every move is logged to the RO timeline. Tap a card to open it.</p>
<?php else: ?>
  <p class="faint" style="margin:0 0 10px">Read-only board — your role can view the shop floor but only repair managers move vehicles between stages.</p>
<?php endif; ?>

<div class="board" data-kanban data-can-drag="<?php echo e($canManage ? '1' : '0'); ?>">
  <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $cards = $grouped->get($stage->key, collect()); ?>
    <div class="lane" data-stage="<?php echo e($stage->key); ?>">
      <div class="lane-head">
        <i style="background:<?php echo e($stage->color ?? '#94a6c7'); ?>"></i>
        <b><?php echo e($stage->label); ?></b>
        <span class="lane-count" data-count><?php echo e($cards->count()); ?></span>
      </div>
      <div class="lane-body">
        <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="kan-card <?php echo e($canManage ? 'draggable' : ''); ?>" data-stage="<?php echo e($ro->stage); ?>" data-move-url="<?php echo e(route('repairs.stage', $ro)); ?>">
            <div class="kan-top">
              <a class="kan-ro" href="<?php echo e(route('repairs.show', $ro)); ?>"><?php echo e($ro->ro_no); ?></a>
              <?php if($canSeeMoney && $ro->revenueBasis() > 0): ?>
                <span class="kan-money">$<?php echo e(number_format($ro->revenueBasis(), 0)); ?></span>
              <?php endif; ?>
            </div>
            <div class="kan-cust"><a href="<?php echo e(route('customers.show', $ro->customer)); ?>"><?php echo e($ro->customer->name); ?></a></div>
            <div class="kan-veh">🚗 <?php echo e($ro->vehicle->label); ?><?php if($ro->vehicle->plate): ?> <span class="faint">· <?php echo e($ro->vehicle->plate); ?></span><?php endif; ?></div>
            <div class="kan-meta">
              <?php if($ro->storm): ?><span class="kan-storm">⛈ <?php echo e(\Illuminate\Support\Str::limit($ro->storm->name, 22)); ?></span><?php endif; ?>
              <?php if($canSeeMoney && $ro->payment_status === 'paid'): ?><span class="kan-paid">✓ paid</span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <div class="lane-empty">Drop repairs here</div>
        <?php endif; ?>
      </div>
      <?php if($stage->is_terminal): ?><div class="lane-foot">last 12 shown · full history in List view</div><?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Repairs'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/repairs/index.blade.php ENDPATH**/ ?>