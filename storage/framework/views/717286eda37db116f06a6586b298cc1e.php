<?php $__env->startSection('content'); ?>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr></thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td class="faint" style="white-space:nowrap"><?php echo e($a->created_at->format('M j, g:i A')); ?></td>
        <td><?php echo e($a->user?->name ?? '—'); ?></td>
        <td><span class="badge"><i></i><?php echo e($a->action); ?></span></td>
        <td class="faint"><?php echo e($a->subject_type ? class_basename($a->subject_type).' #'.$a->subject_id : ''); ?><?php echo e($a->meta ? ' · '.collect($a->meta)->map(fn($v,$k)=>"$k: $v")->implode(' · ') : ''); ?></td>
        <td class="faint"><?php echo e($a->ip); ?></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="muted" style="text-align:center;padding:32px">Nothing logged yet — actions across the system land here.</td></tr>
    <?php endif; ?>
  </tbody>
</table></div>
<?php echo e($activities->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Activity Log'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/activity/index.blade.php ENDPATH**/ ?>