<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0"><label>Period start</label><input class="input" type="date" name="start" value="<?php echo e($start->toDateString()); ?>"></div>
    <div class="field" style="margin:0"><label>Period end</label><input class="input" type="date" name="end" value="<?php echo e($end->toDateString()); ?>"></div>
    <button class="btn btn-ghost">Apply</button>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'commissions')): ?>
    <form method="post" action="<?php echo e(route('commissions.generate')); ?>" style="margin-left:auto"><?php echo csrf_field(); ?>
      <input type="hidden" name="start" value="<?php echo e($start->toDateString()); ?>">
      <input type="hidden" name="end" value="<?php echo e($end->toDateString()); ?>">
      <button class="btn">⚙️ Generate payouts for this period</button>
    </form>
    <?php endif; ?>
  </form>
</div>

<div class="grid2" style="align-items:start">
  <div>
    <div class="card">
      <h3 style="margin-top:0">Leaderboard — delivered ROs, <?php echo e($start->format('M j')); ?> → <?php echo e($end->format('M j')); ?></h3>
      <div class="tbl-wrap"><table class="tbl">
        <thead><tr><th>Team member</th><th style="text-align:right">ROs</th><th style="text-align:right">Basis</th><th>Rule</th><th style="text-align:right">Earned</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($row['user']->name); ?> <span class="faint">· <?php echo e($row['user']->role); ?></span></td>
            <td style="text-align:right"><?php echo e($row['ro_count']); ?></td>
            <td style="text-align:right">$<?php echo e(number_format($row['basis'], 0)); ?></td>
            <td class="muted"><?php echo e($row['rule']?->describe() ?? '⚠️ no rule set'); ?></td>
            <td style="text-align:right"><b><?php echo e($row['earned'] !== null ? '$'.number_format($row['earned'], 2) : '—'); ?></b></td>
            <td><a class="btn btn-ghost btn-sm" href="<?php echo e(route('commissions.show', ['user' => $row['user']->id, 'start' => $start->toDateString(), 'end' => $end->toDateString()])); ?>">Detail</a></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="6" class="muted" style="text-align:center;padding:22px">No delivered ROs in this period yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table></div>
    </div>

    <div class="card">
      <h3 style="margin-top:0">Payouts</h3>
      <?php $__empty_1 = true; $__currentLoopData = $payouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="display:flex;gap:9px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft)">
          <div>
            <b style="font-size:13.5px"><?php echo e($p->user->name); ?> — $<?php echo e(number_format($p->amount, 2)); ?></b>
            <div class="faint"><?php echo e($p->period_start->format('M j')); ?> → <?php echo e($p->period_end->format('M j')); ?> · <?php echo e($p->ro_count); ?> ROs · basis $<?php echo e(number_format($p->basis_total, 0)); ?></div>
          </div>
          <span style="margin-left:auto;display:flex;gap:6px;align-items:center">
            <span class="badge <?php echo e($p->status === 'paid' ? 'on' : ''); ?>"><?php echo e(ucfirst($p->status)); ?></span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'commissions')): ?>
              <?php if($p->status === 'pending'): ?>
                <form method="post" action="<?php echo e(route('commissions.decide', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                  <input type="hidden" name="action" value="approve"><button class="btn btn-ghost btn-sm">Approve</button></form>
                <form method="post" action="<?php echo e(route('commissions.decide', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                  <input type="hidden" name="action" value="reopen"><button class="btn btn-ghost btn-sm">✕</button></form>
              <?php elseif($p->status === 'approved'): ?>
                <form method="post" action="<?php echo e(route('commissions.decide', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                  <input type="hidden" name="action" value="pay"><button class="btn btn-ghost btn-sm">💸 Mark paid</button></form>
              <?php endif; ?>
            <?php endif; ?>
          </span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <span class="muted">No payouts yet — generate them for a period once ROs deliver.</span>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0">Commission rules</h3>
    <?php $__empty_1 = true; $__currentLoopData = $rules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;gap:9px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft);<?php echo e($r->active ? '' : 'opacity:.5'); ?>">
        <div>
          <b style="font-size:13.5px"><?php echo e($r->user?->name ?? ('Role: '.$r->role)); ?></b>
          <div class="faint"><?php echo e($r->describe()); ?><?php if($r->notes): ?> · <?php echo e($r->notes); ?><?php endif; ?></div>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'commissions')): ?>
        <span style="margin-left:auto;display:flex;gap:6px">
          <form method="post" action="<?php echo e(route('commissions.rules.toggle', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="btn btn-ghost btn-sm"><?php echo e($r->active ? '⏸' : '▶️'); ?></button></form>
          <form method="post" action="<?php echo e(route('commissions.rules.destroy', $r)); ?>" onsubmit="return confirm('Delete this rule?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn btn-ghost btn-sm" style="color:var(--danger)">🗑</button></form>
        </span>
        <?php endif; ?>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <span class="muted">No rules yet — add a default for the agent role, then override per person as deals evolve.</span>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'commissions')): ?>
    <h4 style="margin:16px 0 6px">Add rule</h4>
    <?php if($errors->any()): ?><div class="muted" style="color:var(--danger);margin-bottom:8px"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <form method="post" action="<?php echo e(route('commissions.rules.store')); ?>"><?php echo csrf_field(); ?>
      <div class="field"><label>Person (or leave blank for role default)</label>
        <select class="input" name="user_id"><option value="">— role default —</option>
          <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?> · <?php echo e($u->role); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field"><label>Role (used when person is blank)</label>
        <select class="input" name="role"><option value="">—</option>
          <?php $__currentLoopData = ['agent','tech','office','manager']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r); ?>"><?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="grid2">
        <div class="field"><label>% of basis</label><input class="input" type="number" step="0.01" min="0" max="100" name="percent" placeholder="10"></div>
        <div class="field"><label>Flat $ per RO</label><input class="input" type="number" step="0.01" min="0" name="flat_amount" placeholder="50"></div>
      </div>
      <div class="field"><label>Notes</label><input class="input" name="notes"></div>
      <button class="btn btn-ghost">＋ Add rule</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Commissions'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/commissions/index.blade.php ENDPATH**/ ?>