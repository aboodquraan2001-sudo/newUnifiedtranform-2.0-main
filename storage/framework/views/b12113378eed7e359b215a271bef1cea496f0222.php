<?php $__env->startSection('content'); ?>
    <div class="container">
        <h4 class="mb-3">My Grades</h4>

        <?php if(!empty($warning)): ?>
            <div class="alert alert-warning"><?php echo e($warning); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Published Assessments</th>
                        <th>Final /100</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($i+1); ?></td>
                            <td><?php echo e($r['course']->course_name); ?></td>
                            <td><?php echo e($r['assessments_count']); ?></td>
                            <td><strong><?php echo e($r['final']); ?></strong></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center py-4">No grades yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a class="btn btn-outline-primary" href="<?php echo e(route('student.report.card')); ?>">Open Report Card</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/student/grades/index.blade.php ENDPATH**/ ?>