<?php $__env->startSection('content'); ?>
    <div class="container">
        <h4 class="mb-3">My Available Exams</h4>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Kind</th>
                        <th>Mode</th>
                        <th>Total</th>
                        <th>Dates</th>
                        <th style="width:160px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($a->id); ?></td>
                            <td><?php echo e($a->title); ?></td>
                            <td><?php echo e(strtoupper($a->kind)); ?></td>
                            <td><?php echo e(strtoupper($a->mode)); ?></td>
                            <td><?php echo e($a->total_marks); ?></td>
                            <td>
                                <div>Start: <?php echo e($a->start_date? $a->start_date->format('Y-m-d H:i') : '-'); ?></div>
                                <div>End: <?php echo e($a->end_date? $a->end_date->format('Y-m-d H:i') : '-'); ?></div>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="<?php echo e(route('student.assessments.start', $a->id)); ?>">
                                    Start
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center py-4">No published exams.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3"><?php echo e($assessments->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/student/assessments/available.blade.php ENDPATH**/ ?>