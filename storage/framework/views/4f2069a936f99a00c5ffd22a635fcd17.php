<?php $__env->startSection('content'); ?>
<div style="display:flex;gap:10px;align-items:center;margin-bottom:14px">
  <p class="faint" style="margin:0">Editing a template never rewrites history — every save issues a <b>new version</b>; issued forms keep their frozen snapshot forever (ADR-001).</p>
  <div class="spacer" style="flex:1"></div>
  <a class="btn btn-ghost" href="<?php echo e(route('documents.index')); ?>">← Vault</a>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'documents')): ?>
    <a class="btn btn-primary" href="<?php echo e(route('doc-templates.create')); ?>">🧩 New template</a>
  <?php endif; ?>
</div>

<?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $versions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php $live = $versions->firstWhere('active', true); ?>
  <div class="card" style="margin-bottom:12px">
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <b style="font-size:15.5px"><?php echo e($live?->name ?? $versions->first()->name); ?></b>
      <span class="badge"><?php echo e($versions->first()->category); ?></span>
      <?php if($live && $live->requires_signature): ?><span class="badge">✍️ requires signature</span><?php endif; ?>
      <span class="faint"><?php echo e($versions->sum('instances_count')); ?> issued forms</span>
      <div class="spacer" style="flex:1"></div>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'documents')): ?>
        <?php if($live): ?>
          <a class="btn btn-ghost btn-sm" href="<?php echo e(route('doc-templates.edit', $live)); ?>">Edit → new version</a>
        <?php else: ?>
          <span class="faint">parked</span>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
      <?php $__currentLoopData = $versions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span class="badge <?php echo e($v->active ? 'on' : ''); ?>" title="<?php echo e($v->instances_count); ?> issued">
          v<?php echo e($v->version); ?> <?php echo e($v->active ? '· LIVE' : ''); ?> · <?php echo e($v->instances_count); ?> issued
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'documents')): ?>
            <form method="post" action="<?php echo e(route('doc-templates.toggle', $v)); ?>" style="display:inline"><?php echo csrf_field(); ?>
              <button class="btn btn-ghost btn-sm" style="padding:0 6px;font-size:11px"><?php echo e($v->active ? 'park' : 'activate'); ?></button>
            </form>
          <?php endif; ?>
        </span>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('module.manage', 'documents')): ?>
        <?php if($versions->count() === 1 && $versions->first()->instances_count === 0): ?>
          <form method="post" action="<?php echo e(route('doc-templates.destroy', $versions->first())); ?>" data-confirm="Delete this unused template?"><?php echo csrf_field(); ?> <?php echo method_field('delete'); ?>
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Form templates'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/documents/templates/index.blade.php ENDPATH**/ ?>