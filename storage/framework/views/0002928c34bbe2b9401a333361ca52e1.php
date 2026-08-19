<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center">
    <div><div class="faint">Open claims</div><b style="font-size:22px"><?php echo e($kpis['open']); ?></b></div>
    <div><div class="faint">Approved</div><b style="font-size:22px"><?php echo e($kpis['approved']); ?></b></div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.view', 'financials')): ?>
    <div><div class="faint">Approved $</div><b style="font-size:22px">$<?php echo e(number_format($kpis['approvedSum'], 0)); ?></b></div>
    <div><div class="faint">Supplements approved</div><b style="font-size:22px">$<?php echo e(number_format($kpis['supmoney'], 0)); ?></b></div>
    <?php endif; ?>
    <span style="margin-left:auto">
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'claims')): ?><a class="btn" href="<?php echo e(route('claims.create')); ?>">＋ File a claim</a><?php endif; ?>
    </span>
  </div>
</div>

<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:160px">
      <label>Search</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Claim #, customer…">
    </div>
    <div class="field" style="margin:0">
      <label>Status</label>
      <select class="input" name="status">
        <option value="">All statuses</option>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($st->key); ?>" <?php if(request('status') === $st->key): echo 'selected'; endif; ?>><?php echo e($st->label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field" style="margin:0">
      <label>Insurer</label>
      <input class="input" name="insurer" value="<?php echo e(request('insurer')); ?>" placeholder="State Farm…">
    </div>
    <button class="btn btn-ghost">Filter</button>
  </form>
</div>

<div class="card">
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr>
      <th>Customer</th><th>Insurer</th><th>Claim #</th><th>Status</th>
      <th style="text-align:right">Deductible</th><th style="text-align:right">Approved</th><th>Filed</th><th></th>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $claims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $st = $statuses->firstWhere('key', $c->status_key); ?>
      <tr>
        <td><a href="<?php echo e(route('customers.show', $c->customer)); ?>"><?php echo e($c->customer->name); ?></a></td>
        <td><?php echo e($c->insurer); ?></td>
        <td class="muted"><?php echo e($c->claim_number ?: '—'); ?></td>
        <td><span class="badge"><i style="background:<?php echo e($st->color ?? '#94a6c7'); ?>"></i><?php echo e($st->label ?? ucfirst($c->status_key)); ?></span></td>
        <td style="text-align:right"><?php echo e($c->deductible !== null ? '$'.number_format($c->deductible, 0) : '—'); ?></td>
        <td style="text-align:right"><?php echo e($c->approved_amount !== null ? '$'.number_format($c->approved_amount, 0) : '—'); ?></td>
        <td class="muted"><?php echo e($c->created_at->format('M j')); ?></td>
        <td><a class="btn btn-ghost btn-sm" href="<?php echo e(route('claims.show', $c)); ?>">Open</a></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="8" class="muted" style="text-align:center;padding:26px">No claims yet — file your first one when a customer signs. 🛡️</td></tr>
    <?php endif; ?>
    </tbody>
  </table></div>
  <?php echo e($claims->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Claims'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/claims/index.blade.php ENDPATH**/ ?>