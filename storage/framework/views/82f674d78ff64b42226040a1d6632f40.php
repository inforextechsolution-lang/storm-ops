<?php $__env->startSection('content'); ?>
  <div style="text-align:center;padding:34px 10px">
    <div style="font-size:44px">🚫</div>
    <h3>This signing link is no longer valid</h3>
    <p class="muted">It may have been replaced by a newer link or cancelled. Please contact the shop and they’ll send you a fresh one.</p>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sign', ['title' => 'Link unavailable', 'companyName' => $instance?->company?->name ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/sign/invalid.blade.php ENDPATH**/ ?>