<?php $__env->startSection('content'); ?>
<form method="post" action="<?php echo e(route('login')); ?>">
  <?php echo csrf_field(); ?>
  <div class="field">
    <label for="email">Work email</label>
    <input class="input" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username">
    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
  </div>
  <div class="field">
    <label for="password">Password</label>
    <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
  </div>
  <div class="field" style="display:flex;justify-content:space-between;align-items:center">
    <label class="check"><input type="checkbox" name="remember"> <span class="muted">Keep me signed in</span></label>
    <a href="<?php echo e(route('password.request')); ?>">Forgot password?</a>
  </div>
  <button class="btn btn-primary" style="width:100%;justify-content:center">⚡ Sign in to Storm-Ops</button>
  <p class="faint" style="text-align:center;margin:14px 0 0">Accounts are created by your company admin.<br>No self sign-up — this is your team's private system.</p>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', ['title' => 'Sign in'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/auth/login.blade.php ENDPATH**/ ?>