<?php $__env->startSection('content'); ?>
<?php $stage = $stages->firstWhere('key', $repair->stage); ?>
<div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:14px">
  <span class="badge"><i style="background:<?php echo e($stageColor[$repair->stage] ?? '#94a6c7'); ?>"></i><?php echo e($stageMap[$repair->stage] ?? ucfirst($repair->stage)); ?></span>
  <?php if($stage?->is_terminal): ?><span class="badge on">🏁 Delivered</span><?php endif; ?>
  <?php if($canSeeMoney): ?>
    <span class="badge <?php echo e($repair->payment_status === 'paid' ? 'on' : ''); ?>">💲 <?php echo e($paymentLabels[$repair->payment_status] ?? ucfirst($repair->payment_status)); ?></span>
  <?php endif; ?>
  <?php if($repair->storm): ?><span class="badge">⛈ <?php echo e($repair->storm->name); ?></span><?php endif; ?>
  <div class="spacer" style="flex:1"></div>
  <a class="btn btn-ghost btn-sm" href="<?php echo e(route('repairs.index')); ?>">← Board</a>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'repairs')): ?>
    <a class="btn btn-sm" href="<?php echo e(route('repairs.edit', $repair)); ?>">Edit RO</a>
  <?php endif; ?>
</div>

<?php if($canManage && ! $stage?->is_terminal): ?>
<div class="card" style="margin-bottom:14px">
  <form method="post" action="<?php echo e(route('repairs.stage', $repair)); ?>" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
    <?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
    <div class="field" style="margin:0;min-width:220px;flex:1">
      <label>Move stage</label>
      <select class="input" name="stage">
        <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($st->key); ?>" <?php if($repair->stage === $st->key): echo 'selected'; endif; ?>><?php echo e($st->label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field" style="margin:0;flex:2;min-width:200px">
      <label>Note (optional, goes on the timeline)</label>
      <input class="input" name="note" placeholder="e.g. supplements approved, waiting on parts…">
    </div>
    <button class="btn btn-amber">Move</button>
  </form>
</div>
<?php endif; ?>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr));align-items:start">
  <div class="card">
    <h3>Vehicle &amp; customer</h3>
    <p style="margin:0 0 4px"><b>🚗 <?php echo e($repair->vehicle->label); ?></b></p>
    <div class="muted" style="font-size:13.5px">
      <?php if($repair->vehicle->vin): ?><div>VIN <b><?php echo e($repair->vehicle->vin); ?></b></div><?php endif; ?>
      <?php if($repair->vehicle->plate): ?><div>Plate <?php echo e($repair->vehicle->plate); ?></div><?php endif; ?>
      <?php if($repair->vehicle->color): ?><div>Color <?php echo e($repair->vehicle->color); ?></div><?php endif; ?>
      <?php if($repair->vehicle->insurer_name): ?><div>Insurer <?php echo e($repair->vehicle->insurer_name); ?></div><?php endif; ?>
    </div>
    <p style="margin:12px 0 0">
      👤 <a href="<?php echo e(route('customers.show', $repair->customer)); ?>"><b><?php echo e($repair->customer->name); ?></b></a><br>
      <?php if($repair->customer->phone): ?><span class="muted">📞 <a href="tel:<?php echo e(preg_replace('/\D/', '', $repair->customer->phone)); ?>"><?php echo e($repair->customer->phone); ?></a></span><br><?php endif; ?>
      <a class="btn btn-ghost btn-sm" style="margin-top:8px" href="<?php echo e(route('vehicles.edit', $repair->vehicle)); ?>">Vehicle file &amp; photos</a>
    </p>
    <?php if($repair->notes): ?>
      <div style="margin-top:12px;padding:12px;border:1px dashed var(--line);border-radius:9px" class="muted">📝 <?php echo e($repair->notes); ?></div>
    <?php endif; ?>
    <p class="faint" style="margin:12px 0 0">Opened <?php echo e($repair->created_at->format('M j, Y g:i A')); ?></p>
  </div>

  <?php if($canSeeMoney): ?>
  <div class="card">
    <h3>Financials <span class="faint">— feeds the Phase-4 Commission Engine</span></h3>
    <div class="tbl-wrap"><table class="tbl">
      <tbody>
        <tr><td class="muted">Estimated revenue</td><td style="text-align:right"><b>$<?php echo e(number_format((float) $repair->estimated_revenue, 2)); ?></b></td></tr>
        <tr><td class="muted">Insurance-approved</td><td style="text-align:right"><b>$<?php echo e(number_format((float) $repair->approved_amount, 2)); ?></b></td></tr>
        <tr><td class="muted">Final invoice</td><td style="text-align:right"><b><?php echo e($repair->final_amount !== null ? '$'.number_format((float) $repair->final_amount, 2) : '—'); ?></b></td></tr>
        <tr><td class="muted"><b>Commission basis</b> <span class="faint">(final → approved → est)</span></td><td style="text-align:right"><b style="color:var(--good)">$<?php echo e(number_format($repair->revenueBasis(), 2)); ?></b></td></tr>
        <tr><td class="muted">Payment</td><td style="text-align:right"><span class="badge <?php echo e($repair->payment_status === 'paid' ? 'on' : ''); ?>"><?php echo e($paymentLabels[$repair->payment_status] ?? ucfirst($repair->payment_status)); ?></span><?php if($repair->paid_at): ?><div class="faint"><?php echo e($repair->paid_at->format('M j, Y')); ?></div><?php endif; ?></td></tr>
      </tbody>
    </table></div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'repairs')): ?>
      <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="<?php echo e(route('repairs.edit', $repair)); ?>#financials">Update financials</a>
    <?php endif; ?>
  </div>
  <?php else: ?>
  <div class="card" style="display:flex;gap:10px;align-items:center">
    <span style="color:var(--amber)"><?php echo \App\Support\Icon::get('lock'); ?></span>
    <span class="muted">Financial details are hidden for your role. Management controls this in <b>Settings → Permissions</b>.</span>
  </div>
  <?php endif; ?>

  <?php if($canDocs): ?>
  <div class="card">
    <?php if($package === null): ?>
      <h3>📄 Document package</h3>
      <span class="muted">Documents module is almost ready — run <b>Settings → System updates</b> to activate it.</span>
    <?php else: ?>
    <h3>📄 Document package — <?php echo e($package['percent']); ?>% complete</h3>
    <div class="pkg-bar" style="margin-bottom:12px"><span style="width:<?php echo e($package['percent']); ?>%"></span></div>
    <?php $__currentLoopData = $package['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div style="display:flex;gap:9px;align-items:center;padding:7px 0;border-bottom:1px solid var(--line-soft)">
        <?php if($item['state'] === 'completed'): ?> <span>✅</span>
        <?php elseif($item['state'] === 'in_progress'): ?> <span>🟡</span>
        <?php else: ?> <span>⚪</span> <?php endif; ?>
        <div>
          <b style="font-size:13.5px"><?php echo e($item['template']->name); ?></b>
          <?php if(! $item['requirement']->required): ?><span class="faint">· optional</span><?php endif; ?>
          <?php if($item['instance']?->signed_by_name): ?><div class="faint">signed by <?php echo e($item['instance']->signed_by_name); ?></div><?php endif; ?>
        </div>
        <span style="margin-left:auto;display:flex;gap:6px">
          <?php if($item['instance']?->document): ?>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('documents.show', $item['instance']->document)); ?>">Open</a>
          <?php elseif($canManageDocs): ?>
            <form method="post" action="<?php echo e(route('documents.store')); ?>"><?php echo csrf_field(); ?>
              <input type="hidden" name="template_key" value="<?php echo e($item['template']->key); ?>">
              <input type="hidden" name="attach_to" value="repair_order">
              <input type="hidden" name="repair_order_id" value="<?php echo e($repair->id); ?>">
              <button class="btn btn-ghost btn-sm">＋ Issue</button>
            </form>
          <?php endif; ?>
        </span>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($canManageDocs): ?>
      <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="<?php echo e(route('documents.create', ['for' => 'repair_order', 'id' => $repair->id])); ?>">📄 Another form for this RO…</a>
    <?php endif; ?>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="card">
    <h3>Stage timeline</h3>
    <?php $__empty_1 = true; $__currentLoopData = $repair->stageLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;gap:8px;align-items:baseline;padding:7px 0;border-bottom:1px solid var(--line-soft)">
        <span class="badge"><i style="background:<?php echo e($stageColor[$log->stage] ?? '#94a6c7'); ?>"></i><?php echo e($stageMap[$log->stage] ?? ucfirst($log->stage)); ?></span>
        <span class="faint" style="margin-left:auto;text-align:right"><?php echo e($log->changedBy?->name ?? '—'); ?><br><?php echo e($log->created_at->diffForHumans()); ?></span>
      </div>
      <?php if($log->note): ?><div class="faint" style="padding:4px 0 6px">💬 <?php echo e($log->note); ?></div><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="faint">No moves yet.</p>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Trail</h3>
    <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid var(--line-soft)">
        <span class="badge"><i></i><?php echo e($a->action); ?></span>
        <span class="faint" style="margin-left:auto"><?php echo e($a->user?->name ?? '—'); ?> · <?php echo e($a->created_at->diffForHumans()); ?></span>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="faint">No activity yet.</p>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'repairs')): ?>
      <?php if(! $stage?->is_terminal && $repair->payment_status !== 'paid'): ?>
        <form method="post" action="<?php echo e(route('repairs.destroy', $repair)); ?>" data-confirm="Delete <?php echo e($repair->ro_no); ?>? This cannot be undone." style="margin-top:14px">
          <?php echo csrf_field(); ?> <?php echo method_field('delete'); ?>
          <button class="btn btn-danger btn-sm">Delete this repair order</button>
        </form>
      <?php else: ?>
        <p class="faint" style="margin-top:14px">🔒 Delivered / paid orders are locked financial records — they stay for the audit trail.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => $repair->ro_no], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/repairs/show.blade.php ENDPATH**/ ?>