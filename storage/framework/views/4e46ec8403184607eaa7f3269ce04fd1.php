<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:200px">
      <label>Search</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Storm name…">
    </div>
    <div class="field" style="margin:0">
      <label>Status</label>
      <select class="input" name="status">
        <option value="">All</option>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field" style="margin:0">
      <label>Agent</label>
      <select class="input" name="agent">
        <option value="">All agents</option>
        <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($a->id); ?>" <?php if((string) request('agent') === (string) $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <button class="btn">Filter</button>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'storms')): ?>
      <a class="btn btn-primary" href="<?php echo e(route('storms.create')); ?>">⚡ New Storm</a>
    <?php endif; ?>
  </form>
</div>

<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Storm</th><th>Event date</th><th>Status</th><th>Agents</th><th>Leads</th><th>Repair Orders</th><th></th></tr></thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $storms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><b><a href="<?php echo e(route('storms.show', $storm)); ?>"><?php echo e($storm->name); ?></a></b>
          <?php if($storm->location): ?><div class="faint"><?php echo e($storm->location->name); ?></div><?php endif; ?></td>
        <td class="muted"><?php echo e($storm->event_date?->format('M j, Y') ?: '—'); ?></td>
        <td><span class="badge"><i style="background:<?php echo e(['planning'=>'#a78bfa','active'=>'#4ade80','wrapping_up'=>'#fbbf24','closed'=>'#64769b'][$storm->status] ?? '#94a6c7'); ?>"></i><?php echo e($statuses[$storm->status] ?? ucfirst($storm->status)); ?></span></td>
        <td>
          <?php $__empty_2 = true; $__currentLoopData = $storm->agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
            <span class="badge"><?php echo e(strtoupper(substr($agent->name,0,1))); ?> <?php echo e($agent->name); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?> <span class="faint">—</span>
          <?php endif; ?>
        </td>
        <td><b><?php echo e($storm->leads_count); ?></b></td>
        <td><b><?php echo e($storm->repair_orders_count); ?></b></td>
        <td style="text-align:right;white-space:nowrap">
          <a class="btn btn-ghost btn-sm" href="<?php echo e(route('storms.show', $storm)); ?>">Open</a>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'storms')): ?>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('storms.edit', $storm)); ?>">Edit</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="muted" style="text-align:center;padding:36px">No storms yet. When the sky acts up, hit <b>⚡ New Storm</b> and start the machine.</td></tr>
    <?php endif; ?>
  </tbody>
</table></div>
<?php echo e($storms->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Storms'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/storms/index.blade.php ENDPATH**/ ?>