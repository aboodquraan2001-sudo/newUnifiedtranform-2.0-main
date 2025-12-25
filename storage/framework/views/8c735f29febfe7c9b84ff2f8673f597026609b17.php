<?php $__env->startSection('content'); ?>
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('status')): ?>
            <div class="alert alert-success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Assessments</h4>
            <?php if(in_array(Auth::user()->role, ['admin','teacher'])): ?>
                <a class="btn btn-primary" href="<?php echo e(route('assessments.create')); ?>">Create Assessment</a>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Course</th>
                        <th>Class / Section</th>
                        <th>Kind</th>
                        <th>Mode</th>
                        <th>Total</th>
                        <th>Weight%</th>
                        <th>Status</th>
                        <th style="width:320px;">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($a->id); ?></td>
                            <td><?php echo e($a->title); ?></td>

                            <td><?php echo e($a->course->course_name ?? ($a->course_id ?? '-')); ?></td>

                            <td>
                                <?php echo e($a->schoolClass->class_name ?? ($a->class_id ?? '-')); ?>

                                /
                                <?php echo e($a->section->section_name ?? ($a->section_id ?? '-')); ?>

                            </td>

                            <td><?php echo e(strtoupper($a->kind)); ?></td>
                            <td><?php echo e(strtoupper($a->mode)); ?></td>
                            <td><?php echo e($a->total_marks); ?></td>
                            <td><?php echo e($a->weight_percent); ?></td>
                            <td>
                                <span class="badge <?php echo e($a->status === 'published' ? 'bg-success' : ($a->status === 'closed' ? 'bg-dark' : 'bg-secondary')); ?>">
                                    <?php echo e(strtoupper($a->status)); ?>

                                </span>
                            </td>

                            <td class="d-flex gap-2 flex-wrap">

                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?php echo e(route('assessments.edit', $a->id)); ?>">Edit</a>

                                <?php if($a->mode === 'online'): ?>
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="<?php echo e(route('assessments.questions.index', $a->id)); ?>">Builder</a>
                                <?php endif; ?>

                                <?php if(in_array(Auth::user()->role, ['admin','teacher'])): ?>
                                    <a class="btn btn-sm btn-outline-dark"
                                       href="<?php echo e(route('teacher.assessments.attempts', $a->id)); ?>">Attempts</a>
                                <?php endif; ?>

                                
                                <a class="btn btn-sm btn-outline-warning"
                                   href="<?php echo e(route('assessments.marks.edit', $a->id)); ?>">Marks</a>

                                <?php if($a->course_id): ?>
                                    <a class="btn btn-sm btn-outline-success"
                                       href="<?php echo e(route('gradebook.course', $a->course_id)); ?>">Gradebook</a>
                                <?php endif; ?>

                                
                                <?php if($a->status !== 'published'): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('assessments.publish', $a->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-success">Publish</button>
                                    </form>
                                <?php else: ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('assessments.unpublish', $a->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-secondary">Unpublish</button>
                                    </form>
                                <?php endif; ?>

                                
                                <?php if($a->status !== 'closed'): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('assessments.close', $a->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-dark">Close</button>
                                    </form>
                                <?php endif; ?>

                                
                                <form class="d-inline" method="POST" action="<?php echo e(route('assessments.destroy', $a->id)); ?>"
                                      onsubmit="return confirm('Are you sure you want to delete this assessment?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="10" class="text-center py-4">No assessments.</td></tr>
                    <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>

        <div class="mt-3"><?php echo e($assessments->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/assessments/index.blade.php ENDPATH**/ ?>