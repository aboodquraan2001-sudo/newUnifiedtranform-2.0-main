<?php $__env->startSection('content'); ?>
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Gradebook</h4>
                <div class="text-muted">Select a course to view students</div>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Class</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($i+1); ?></td>
                            <td><?php echo e($c->course_name); ?></td>
                            <td><?php echo e($c->course_type ?? '-'); ?></td>
                            <td><?php echo e($c->class_id ?? '-'); ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-dark" href="<?php echo e(route('gradebook.course', $c->id)); ?>">
                                    Open
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">No courses found for this session.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/gradebook/index.blade.php ENDPATH**/ ?>