<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Invoices</h3>
            <a href="<?php echo e(route('finance.invoices.create')); ?>" class="btn btn-primary">Create Invoice</a>
        </div>

        <?php if(session('status')): ?> <div class="alert alert-success"><?php echo e(session('status')); ?></div> <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Due</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($inv->id); ?></td>
                        <td><?php echo e(optional($inv->student)->first_name); ?> <?php echo e(optional($inv->student)->last_name); ?></td>
                        <td><?php echo e(optional($inv->class)->class_name ?? '-'); ?></td>
                        <td><?php echo e($inv->title); ?></td>
                        <td><?php echo e(number_format($inv->amount,2)); ?></td>
                        <td>
                            <?php $badge = ['unpaid'=>'warning','partial'=>'info','paid'=>'success','overdue'=>'danger'][$inv->status] ?? 'secondary'; ?>
                            <span class="badge bg-<?php echo e($badge); ?>"><?php echo e($inv->status); ?></span>
                        </td>
                        <td><?php echo e(optional($inv->due_date)->format('Y-m-d')); ?></td>
                        <td class="text-end d-flex gap-1 justify-content-end">
                            <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('finance.invoices.edit',$inv)); ?>">Edit</a>
                            <form method="POST" action="<?php echo e(route('finance.invoices.destroy',$inv)); ?>" onsubmit="return confirm('Delete invoice?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>

                            
                            <form method="POST" action="<?php echo e(route('finance.invoices.payments.store',$inv)); ?>" class="d-flex gap-1">
                                <?php echo csrf_field(); ?>
                                <input type="number" step="0.01" min="0.01" name="amount" placeholder="Pay" class="form-control form-control-sm" style="width:110px">
                                <select name="method" class="form-select form-select-sm" style="width:120px">
                                    <option value="cash">cash</option>
                                    <option value="card">card</option>
                                    <option value="transfer">transfer</option>
                                    <option value="online">online</option>
                                </select>
                                <button class="btn btn-sm btn-success">Add</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center">No invoices</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php echo e($invoices->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/finance/invoices/index.blade.php ENDPATH**/ ?>