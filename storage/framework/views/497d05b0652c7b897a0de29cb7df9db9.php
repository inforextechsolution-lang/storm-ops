<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:760px">
  <?php if(! $lead->exists): ?>
    <p class="muted" style="margin-top:0">Built for the driveway: minimum taps, capture fast, details later. <b>Name + phone</b> is all you really need.</p>
  <?php endif; ?>
  <form method="post" action="<?php echo e($lead->exists ? route('leads.update', $lead) : route('leads.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($lead->exists): ?> <?php echo method_field('put'); ?> <?php endif; ?>
    <div class="form-grid">
      <div class="field">
        <label>First name *</label>
        <input class="input" name="first_name" value="<?php echo e(old('first_name', $lead->first_name)); ?>" required autofocus inputmode="text">
        <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="field">
        <label>Last name</label>
        <input class="input" name="last_name" value="<?php echo e(old('last_name', $lead->last_name)); ?>">
      </div>
      <div class="field">
        <label>Phone</label>
        <input class="input" type="tel" name="phone" value="<?php echo e(old('phone', $lead->phone)); ?>" inputmode="tel" placeholder="(469) 555-0134">
      </div>
      <div class="field">
        <label>Email</label>
        <input class="input" type="email" name="email" value="<?php echo e(old('email', $lead->email)); ?>" inputmode="email">
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="field" style="grid-column:1/-1">
        <label>Address</label>
        <input class="input" name="address" value="<?php echo e(old('address', $lead->address)); ?>" placeholder="Street, City, TX">
      </div>
      <div class="field">
        <label>Storm</label>
        <select class="input" name="storm_id">
          <option value="">— not storm-linked —</option>
          <?php $__currentLoopData = $storms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($storm->id); ?>" <?php if((string) old('storm_id', $lead->storm_id) === (string) $storm->id): echo 'selected'; endif; ?>><?php echo e($storm->name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field">
        <label>Source</label>
        <select class="input" name="source">
          <option value="">—</option>
          <?php $__currentLoopData = $sources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($src); ?>" <?php if(old('source', $lead->source) === $src): echo 'selected'; endif; ?>><?php echo e($src); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field">
        <label>Assigned agent</label>
        <select class="input" name="agent_id">
          <option value="">— unassigned —</option>
          <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($a->id); ?>" <?php if((string) old('agent_id', $lead->agent_id) === (string) $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?> (<?php echo e($a->roleLabel()); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field">
        <label>Status</label>
        <select class="input" name="status">
          <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($st->key); ?>" <?php if(old('status', $lead->status ?? 'new') === $st->key): echo 'selected'; endif; ?>><?php echo e($st->label); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="field">
        <label>Follow-up date</label>
        <input class="input" type="datetime-local" name="follow_up_at" value="<?php echo e(old('follow_up_at', $lead->follow_up_at?->format('Y-m-d\TH:i'))); ?>">
      </div>
      <div class="field" style="grid-column:1/-1">
        <label>Notes</label>
        <textarea class="input" name="notes" placeholder="Truck has roof damage, wants loaner, insurance is…"><?php echo e(old('notes', $lead->notes)); ?></textarea>
      </div>
    </div>
    <div style="display:flex;gap:10px">
      <button class="btn btn-primary"><?php echo e($lead->exists ? 'Save lead' : '⚡ Capture lead'); ?></button>
      <a class="btn btn-ghost" href="<?php echo e($lead->exists ? route('leads.show', $lead) : route('leads.index')); ?>">Cancel</a>
    </div>
  </form>
  <?php if($lead->exists && empty($hasCustomer)): ?>
    <form method="post" action="<?php echo e(route('leads.destroy', $lead)); ?>" data-confirm="Delete this lead permanently?" style="margin-top:18px">
      <?php echo csrf_field(); ?> <?php echo method_field('delete'); ?>
      <button class="btn btn-danger btn-sm">Delete lead</button>
    </form>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => $lead->exists ? 'Edit Lead' : '⚡ Capture Lead'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/leads/form.blade.php ENDPATH**/ ?>