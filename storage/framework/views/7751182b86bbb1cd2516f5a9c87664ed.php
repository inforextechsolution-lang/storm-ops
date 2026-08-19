<?php if(session('success')): ?> <div class="flash success">✅ <?php echo e(session('success')); ?></div> <?php endif; ?>
<?php if(session('info')): ?>    <div class="flash info">⚡ <?php echo e(session('info')); ?></div> <?php endif; ?>
<?php if(session('status')): ?>  <div class="flash success">✅ <?php echo e(session('status')); ?></div> <?php endif; ?>
<?php if($errors->any()): ?>     <div class="flash error">⚠️ <?php echo e($errors->first()); ?></div> <?php endif; ?>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/partials/flash.blade.php ENDPATH**/ ?>