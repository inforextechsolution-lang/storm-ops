<?php $__env->startSection('content'); ?>
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:220px">
      <label>Search customers</label>
      <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Name, phone, email…">
    </div>
    <button class="btn">Search</button>
    <span class="faint">Customers are born from converted leads — see <a href="<?php echo e(route('leads.index')); ?>">Leads</a>.</span>
  </form>
</div>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Customer</th><th>Contact</th><th>Vehicles</th><th>Repair Orders</th><th>Since</th><th></th></tr></thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><b><a href="<?php echo e(route('customers.show', $c)); ?>"><?php echo e($c->name); ?></a></b>
          <?php if($c->address): ?><div class="faint">📍 <?php echo e($c->address); ?></div><?php endif; ?></td>
        <td class="muted">
          <?php if($c->phone): ?><div><?php echo e($c->phone); ?></div><?php endif; ?>
          <?php if($c->email): ?><div class="faint"><?php echo e($c->email); ?></div><?php endif; ?>
        </td>
        <td><b><?php echo e($c->vehicles_count); ?></b></td>
        <td><b><?php echo e($c->repair_orders_count); ?></b></td>
        <td class="faint"><?php echo e($c->created_at->format('M j, Y')); ?></td>
        <td style="text-align:right"><a class="btn btn-ghost btn-sm" href="<?php echo e(route('customers.show', $c)); ?>">Open 360°</a></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="6" class="muted" style="text-align:center;padding:36px">No customers yet — convert a signed lead and the record creates itself.</td></tr>
    <?php endif; ?>
  </tbody>
</table></div>
<?php echo e($customers->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Customers'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/customers/index.blade.php ENDPATH**/ ?>