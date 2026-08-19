<?php $__env->startSection('content'); ?>
<?php
  $statusMap = $statuses->pluck('label', 'key'); $statusColor = $statuses->pluck('color', 'key');
  $available = $fleet->where('active', true)->where('status', 'available');
  $customers = \App\Models\Customer::orderBy('last_name')->orderBy('first_name')->get(['id','first_name','last_name']);
  $custVehicles = \App\Models\Vehicle::with('customer:id,first_name,last_name')->get();
  $openRos = \App\Models\RepairOrder::whereNotIn('payment_status', [])->with('customer:id,first_name,last_name')->orderByDesc('id')->limit(100)->get();
?>

<div class="card" style="margin-bottom:14px">
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center">
    <div><div class="faint">Fleet</div><b style="font-size:22px"><?php echo e($fleet->where('active', true)->count()); ?></b></div>
    <div><div class="faint">Available</div><b style="font-size:22px"><?php echo e($available->count()); ?></b></div>
    <div><div class="faint">Out right now</div><b style="font-size:22px"><?php echo e($open->count()); ?></b></div>
    <span class="faint" style="margin-left:auto">🚗 Fleet courtesy vehicles — reserve, check out, return, inspect.</span>
  </div>
</div>

<div class="grid2" style="align-items:start">
  <div>
    <div class="card">
      <h3 style="margin-top:0">Fleet</h3>
      <?php $__empty_1 = true; $__currentLoopData = $fleet; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $isOut = $lv->open_assignments > 0; ?>
        <div style="display:flex;gap:9px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft);<?php echo e($lv->active ? '' : 'opacity:.5'); ?>">
          <div>
            <b style="font-size:13.5px"><?php echo e($lv->make); ?> <?php echo e($lv->model); ?></b>
            <div class="faint"><?php echo e($lv->plate ?: 'no plate'); ?><?php echo e($lv->vin ? ' · …'.substr($lv->vin, -6) : ''); ?></div>
          </div>
          <span style="margin-left:auto;display:flex;gap:6px;align-items:center">
            <span class="badge <?php echo e($lv->status === 'available' ? 'on' : ''); ?>"><i style="background:<?php echo e($statusColor[$lv->status] ?? '#94a6c7'); ?>"></i><?php echo e($statusMap[$lv->status] ?? ucfirst($lv->status)); ?></span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'loaners')): ?>
            <form method="post" action="<?php echo e(route('loaners.vehicles.update', $lv)); ?>" style="display:flex;gap:5px"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <input type="hidden" name="make" value="<?php echo e($lv->make); ?>"><input type="hidden" name="model" value="<?php echo e($lv->model); ?>">
              <input type="hidden" name="vin" value="<?php echo e($lv->vin); ?>"><input type="hidden" name="plate" value="<?php echo e($lv->plate); ?>">
              <select class="input" name="status" style="padding:4px 26px 4px 8px;font-size:12px" onchange="this.form.submit()">
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->key); ?>" <?php if($s->key === $lv->status): echo 'selected'; endif; ?>><?php echo e($s->label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </form>
            <form method="post" action="<?php echo e(route('loaners.vehicles.toggle', $lv)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button class="btn btn-ghost btn-sm" title="<?php echo e($lv->active ? 'Retire' : 'Reactivate'); ?>"><?php echo e($lv->active ? '🔕' : '🔔'); ?></button>
            </form>
            <?php endif; ?>
          </span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <span class="muted">No loaners yet — add your first courtesy car below.</span>
      <?php endif; ?>

      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'loaners')): ?>
      <form method="post" action="<?php echo e(route('loaners.vehicles.store')); ?>" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px"><?php echo csrf_field(); ?>
        <input class="input" name="make" placeholder="Make *" required style="width:110px">
        <input class="input" name="model" placeholder="Model *" required style="width:110px">
        <input class="input" name="plate" placeholder="Plate" style="width:90px">
        <input class="input" name="vin" placeholder="VIN" style="width:150px">
        <button class="btn btn-ghost btn-sm">＋ Add</button>
      </form>
      <?php endif; ?>
    </div>

    <div class="card">
      <h3 style="margin-top:0">Recently returned</h3>
      <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="display:flex;gap:8px;padding:6px 0;border-bottom:1px solid var(--line-soft)">
          <span><?php echo e($a->loaner->make); ?> <?php echo e($a->loaner->model); ?></span>
          <span class="muted" style="margin-left:auto;font-size:12.5px"><?php echo e($a->customer->name); ?> · returned <?php echo e($a->returned_at->diffForHumans()); ?></span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <span class="muted">—</span><?php endif; ?>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0">Out right now</h3>
    <?php $__empty_1 = true; $__currentLoopData = $open; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;gap:9px;align-items:flex-start;padding:9px 0;border-bottom:1px solid var(--line-soft)">
        <div>
          <b style="font-size:13.5px"><?php echo e($a->loaner->make); ?> <?php echo e($a->loaner->model); ?> → <?php echo e($a->customer->name); ?></b>
          <div class="faint">their <?php echo e($a->vehicle->year); ?> <?php echo e($a->vehicle->make); ?> <?php echo e($a->vehicle->model); ?>

            <?php if($a->repairOrder): ?>· <a href="<?php echo e(route('repairs.show', $a->repairOrder)); ?>"><?php echo e($a->repairOrder->ro_no); ?></a><?php endif; ?></div>
          <div class="faint">out <?php echo e($a->out_at?->format('M j') ?? '—'); ?><?php if($a->due_at): ?> · due <?php echo e($a->due_at->format('M j')); ?><?php endif; ?>
            <?php if($a->due_at && $a->due_at->isPast()): ?><span style="color:var(--danger)">· OVERDUE</span><?php endif; ?></div>
        </div>
        <span style="margin-left:auto;display:flex;gap:6px">
          <span class="badge"><?php echo e($a->status === 'reserved' ? '📌 Reserved' : '🚗 Out'); ?></span>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'loaners')): ?>
            <?php if($a->status === 'reserved'): ?>
            <form method="post" action="<?php echo e(route('loaners.checkout', $a)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button class="btn btn-ghost btn-sm">Check out</button></form>
            <?php else: ?>
            <form method="post" action="<?php echo e(route('loaners.checkin', $a)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button class="btn btn-ghost btn-sm">Return</button></form>
            <?php endif; ?>
          <?php endif; ?>
        </span>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <span class="muted">All loaners are home. 🏠</span>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'loaners')): ?>
    <h3 style="margin-top:18px">Assign a loaner</h3>
    <form method="post" action="<?php echo e(route('loaners.assign')); ?>"><?php echo csrf_field(); ?>
      <div class="field"><label>Loaner *</label>
        <select class="input" name="loaner_id" required>
          <option value="">Choose available…</option>
          <?php $__currentLoopData = $available; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($lv->id); ?>"><?php echo e($lv->make); ?> <?php echo e($lv->model); ?><?php echo e($lv->plate ? ' · '.$lv->plate : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field"><label>Customer *</label>
        <select class="input" name="customer_id" required><option value="">Choose…</option>
          <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cu->id); ?>"><?php echo e($cu->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field"><label>Their vehicle in the shop *</label>
        <select class="input" name="vehicle_id" required><option value="">Choose…</option>
          <?php $__currentLoopData = $custVehicles->groupBy('customer_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cid => $vs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <optgroup label="<?php echo e($vs->first()->customer->name); ?>">
              <?php $__currentLoopData = $vs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($v->id); ?>"><?php echo e($v->year); ?> <?php echo e($v->make); ?> <?php echo e($v->model); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field"><label>Repair order</label>
        <select class="input" name="repair_order_id"><option value="">—</option>
          <?php $__currentLoopData = $openRos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>"><?php echo e($r->ro_no); ?> — <?php echo e($r->customer->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="grid2">
        <div class="field"><label>Out *</label><input class="input" type="date" name="out_at" value="<?php echo e(now()->toDateString()); ?>" required></div>
        <div class="field"><label>Due back</label><input class="input" type="date" name="due_at"></div>
      </div>
      <button class="btn">📌 Reserve</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Loaners'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/loaners/index.blade.php ENDPATH**/ ?>