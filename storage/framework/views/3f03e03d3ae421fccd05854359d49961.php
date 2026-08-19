<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:180px">
      <label>Search</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Name, phone, email…">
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
      <label>Storm</label>
      <select class="input" name="storm">
        <option value="">All storms</option>
        <?php $__currentLoopData = $storms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($storm->id); ?>" <?php if((string) request('storm') === (string) $storm->id): echo 'selected'; endif; ?>><?php echo e($storm->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <?php if(! request()->user()->hasRole('agent')): ?>
    <div class="field" style="margin:0">
      <label>Agent</label>
      <select class="input" name="agent">
        <option value="">All agents</option>
        <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($a->id); ?>" <?php if((string) request('agent') === (string) $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <?php endif; ?>
    <button class="btn">Filter</button>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'leads')): ?>
      <a class="btn btn-primary" href="<?php echo e(route('leads.create')); ?>">⚡ New Lead</a>
    <?php endif; ?>
  </form>
</div>

<?php if(request()->user()->hasRole('agent')): ?>
  <p class="faint" style="margin:0 0 10px">Showing your assigned &amp; captured leads.</p>
<?php endif; ?>

<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Lead</th><th>Contact</th><th>Status</th><th>Agent</th><th>Storm</th><th>Follow-up</th><th></th></tr></thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $overdue = $lead->follow_up_at && $lead->follow_up_at->isPast() ?>
      <tr>
        <td><b><a href="<?php echo e(route('leads.show', $lead)); ?>"><?php echo e($lead->name); ?></a></b>
          <?php if($lead->source): ?><div class="faint"><?php echo e($lead->source); ?></div><?php endif; ?></td>
        <td class="muted">
          <?php if($lead->phone): ?><div><?php echo e($lead->phone); ?></div><?php endif; ?>
          <?php if($lead->email): ?><div class="faint"><?php echo e($lead->email); ?></div><?php endif; ?>
        </td>
        <td><span class="badge"><i style="background:<?php echo e($colors[$lead->status] ?? '#94a6c7'); ?>"></i><?php echo e($statusMap[$lead->status] ?? ucfirst($lead->status)); ?></span></td>
        <td class="muted"><?php echo e($lead->agent?->name ?? '—'); ?></td>
        <td class="muted"><?php echo e($lead->storm?->name ?? '—'); ?></td>
        <td>
          <?php if($lead->follow_up_at): ?>
            <span class="badge <?php echo e($overdue ? 'off' : ''); ?>"><?php echo e($overdue ? 'Overdue · ' : ''); ?><?php echo e($lead->follow_up_at->format('M j, g:i A')); ?></span>
          <?php else: ?> <span class="faint">—</span>
          <?php endif; ?>
        </td>
        <td style="text-align:right;white-space:nowrap">
          <a class="btn btn-ghost btn-sm" href="<?php echo e(route('leads.show', $lead)); ?>">Open</a>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'leads')): ?>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('leads.edit', $lead)); ?>">Edit</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="muted" style="text-align:center;padding:36px">No leads match. Fresh storm outside? <b>⚡ New Lead</b> is your money button.</td></tr>
    <?php endif; ?>
  </tbody>
</table></div>
<?php echo e($leads->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Leads'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/leads/index.blade.php ENDPATH**/ ?>