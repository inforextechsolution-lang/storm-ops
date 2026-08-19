<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:760px">
  <?php if($preset['type']): ?>
    <p class="muted" style="margin-top:0">Issuing a form against the <b><?php echo e(str_replace('_', ' ', $preset['type'])); ?></b> you came from — the right entity is preselected below.</p>
  <?php endif; ?>
  <form method="post" action="<?php echo e(route('documents.store')); ?>">
    <?php echo csrf_field(); ?>
    <div class="field">
      <label>Template <span class="faint">(newest live version of each is used)</span></label>
      <select class="input" name="template_key" required>
        <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tpl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($tpl->key); ?>" <?php if(old('template_key') === $tpl->key): echo 'selected'; endif; ?>>
            <?php echo e($tpl->name); ?> — v<?php echo e($tpl->version); ?> <?php echo e($tpl->requires_signature ? '✍️' : ''); ?>

          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['template_key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
      <label>Attach to the lifecycle</label>
      <select class="input" name="attach_to" required>
        <?php $__currentLoopData = ['repair_order' => '🔧 Repair Order (carries customer + vehicle automatically)', 'customer' => '👤 Customer profile', 'vehicle' => '🚗 Vehicle file']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k); ?>" <?php if((string) old('attach_to', $preset['type']) === $k): echo 'selected'; endif; ?>><?php echo e($lbl); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['attach_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-grid">
      <div class="field">
        <label>…repair order</label>
        <select class="input" name="repair_order_id">
          <option value="">— choose —</option>
          <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($ro->id); ?>" <?php if($preset['type'] === 'repair_order' && $preset['id'] === $ro->id || (string) old('repair_order_id') === (string) $ro->id): echo 'selected'; endif; ?>><?php echo e($ro->ro_no); ?> — <?php echo e($ro->customer->name); ?> (<?php echo e($ro->vehicle->label); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['repair_order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="field">
        <label>…customer</label>
        <select class="input" name="customer_id">
          <option value="">— choose —</option>
          <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c->id); ?>" <?php if($preset['type'] === 'customer' && $preset['id'] === $c->id || (string) old('customer_id') === (string) $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="field">
        <label>…vehicle</label>
        <select class="input" name="vehicle_id">
          <option value="">— choose —</option>
          <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($v->id); ?>" <?php if($preset['type'] === 'vehicle' && $preset['id'] === $v->id || (string) old('vehicle_id') === (string) $v->id): echo 'selected'; endif; ?>><?php echo e($v->label); ?> — <?php echo e($v->customer->name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['vehicle_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <p class="faint">Only the list matching your lifecycle choice is used. The form starts as a <b>draft</b> — fill answers next, and it locks into a sealed snapshot on completion.</p>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <button class="btn btn-primary">📄 Issue form</button>
      <a class="btn btn-ghost" href="<?php echo e(route('documents.index')); ?>">Cancel</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'New form'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/documents/create.blade.php ENDPATH**/ ?>