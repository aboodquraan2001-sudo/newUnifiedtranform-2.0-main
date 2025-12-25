<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Staff</h3>
            <a href="<?php echo e(route('staff.create')); ?>" class="btn btn-primary">Add Staff</a>
        </div>

        <?php if(session('status')): ?> <div class="alert alert-success"><?php echo e(session('status')); ?></div> <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Job</th><th>Salary</th><th>Type</th><th>Status</th><th>Join</th><th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($s->id); ?></td>
                        <td><?php echo e($s->full_name); ?></td>
                        <td><?php echo e($s->email ?? '-'); ?></td>
                        <td><?php echo e($s->phone ?? '-'); ?></td>
                        <td><?php echo e($s->job_title); ?></td>
                        <td><?php echo e(number_format($s->base_salary,2)); ?></td>
                        <td><?php echo e($s->salary_type); ?></td>
                        <td><span class="badge bg-<?php echo e($s->status==='active'?'success':'secondary'); ?>"><?php echo e($s->status); ?></span></td>
                        <td><?php echo e(optional($s->join_date)->format('Y-m-d')); ?></td>
                        <td class="text-end d-flex gap-1 justify-content-end">
                            <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('staff.edit',$s)); ?>">Edit</a>
                            <form method="POST" action="<?php echo e(route('staff.destroy',$s)); ?>" onsubmit="return confirm('Delete staff?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="10" class="text-center">No staff</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php echo e($staff->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/staff/index.blade.php ENDPATH**/ ?>