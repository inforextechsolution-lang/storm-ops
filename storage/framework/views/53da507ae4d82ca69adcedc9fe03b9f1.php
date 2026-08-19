<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:180px">
      <label>Search</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Form name, customer, signer…">
    </div>
    <div class="field" style="margin:0">
      <label>Status</label>
      <select class="input" name="status">
        <option value="">All statuses</option>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($st); ?>" <?php if(request('status') === $st): echo 'selected'; endif; ?>><?php echo e(ucfirst($st)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="field" style="margin:0">
      <label>Attached to</label>
      <select class="input" name="type">
        <option value="">Everything</option>
        <?php $__currentLoopData = ['repair_order' => 'Repair Orders', 'customer' => 'Customers', 'vehicle' => 'Vehicles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k); ?>" <?php if(request('type') === $k): echo 'selected'; endif; ?>><?php echo e($lbl); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <button class="btn">Filter</button>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'documents')): ?>
      <a class="btn btn-primary" href="<?php echo e(route('documents.create')); ?>">📄 New form</a>
      <a class="btn btn-ghost" href="<?php echo e(route('doc-templates.index')); ?>">🧩 Manage templates</a>
    <?php endif; ?>
  </form>
</div>

<p class="faint" style="margin:0 0 10px">📌 Forms in Storm-Ops are <b>records wired to the lifecycle</b> (Customer → Vehicle → Repair Order) — versioned, audited, signed. Never loose PDFs floating around a drive.</p>

<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Form</th><th>Attached to</th><th>Customer</th><th>Status</th><th>Signer</th><th>Created</th><th></th></tr></thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $inst = $doc->formInstance; ?>
      <tr>
        <td><b><a href="<?php echo e(route('documents.show', $doc)); ?>"><?php echo e($doc->label); ?></a></b>
          <div class="faint"><?php echo e(ucfirst($inst->template_snapshot['category'] ?? 'general')); ?> · v<?php echo e($doc->version); ?></div></td>
        <td class="muted">
          <?php if($doc->documentable_type === \App\Models\RepairOrder::class): ?>
            <a href="<?php echo e(route('repairs.show', $doc->documentable_id)); ?>"><?php echo e($doc->documentable?->ro_no); ?></a>
          <?php elseif($doc->documentable_type === \App\Models\Customer::class): ?>
            <a href="<?php echo e(route('customers.show', $doc->documentable_id)); ?>"><?php echo e($doc->documentable?->name); ?></a>
          <?php elseif($doc->documentable_type === \App\Models\Vehicle::class): ?>
            <a href="<?php echo e(route('vehicles.edit', $doc->documentable_id)); ?>"><?php echo e($doc->documentable?->label); ?></a>
          <?php endif; ?>
        </td>
        <td class="muted"><?php echo e($inst?->customer?->name ?? '—'); ?></td>
        <td>
          <?php $badge = match($inst?->status) { 'completed' => 'on', 'void' => 'off', default => '' }; ?>
          <span class="badge <?php echo e($badge); ?>"><?php echo e($inst?->status === 'completed' ? '✅ ' : ''); ?><?php echo e(ucfirst($inst?->status ?? '—')); ?></span>
        </td>
        <td class="muted"><?php echo e($inst?->signed_by_name ?? '—'); ?></td>
        <td class="faint"><?php echo e($doc->created_at->format('M j')); ?></td>
        <td style="text-align:right;white-space:nowrap">
          <a class="btn btn-ghost btn-sm" href="<?php echo e(route('documents.show', $doc)); ?>">Open</a>
          <?php if($canManage && in_array($inst?->status, ['draft', 'sent', 'viewed'])): ?>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('documents.edit', $doc)); ?>">Fill</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="muted" style="text-align:center;padding:36px">Vault is empty. <b>📄 New form</b> issues the first paperless document.</td></tr>
    <?php endif; ?>
  </tbody>
</table></div>
<?php echo e($documents->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Paperless Forms & Digital Signatures'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/documents/index.blade.php ENDPATH**/ ?>