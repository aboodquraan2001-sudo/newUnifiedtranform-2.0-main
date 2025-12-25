<?php $__env->startSection('content'); ?>
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Enter Marks</h4>
                <div class="text-muted">
                    Assessment: <strong><?php echo e($assessment->title ?? ('#'.$assessment->id)); ?></strong>
                </div>
            </div>
            <a class="btn btn-outline-secondary" href="<?php echo e(route('assessments.index')); ?>">Back</a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($e); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('assessments.marks.update', $assessment->id)); ?>">
            <?php echo csrf_field(); ?>

            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <span class="badge bg-dark">Total Marks: <?php echo e($assessment->total_marks); ?></span>
                        <span class="badge bg-secondary">Mode: <?php echo e(strtoupper($assessment->mode)); ?></span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                            <tr>
                                <th style="width:110px;">Student ID</th>
                                <th>Student</th>
                                <th style="width:220px;">Marks Obtained</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    // إذا عندك مصفوفة marks جاهزة من الكنترولر
                                    $val = $marks[$s->id] ?? null;
                                ?>
                                <tr>
                                    <td><?php echo e($s->id); ?></td>
                                    <td><?php echo e($displayUserName($s) ?? ($s->email ?? '-')); ?></td>
                                    <td>
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            max="<?php echo e($assessment->total_marks ?? 100); ?>"
                                            name="marks[<?php echo e($s->id); ?>]"
                                            value="<?php echo e($resultsMap[$s->id]->marks_obtained ?? ''); ?>"
                                            class="form-control"
                                        />

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">No students found for this assessment scope.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="card-footer text-end">
                    <button class="btn btn-dark">Save Marks</button>
                </div>
            </div>
        </form>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/assessments/marks.blade.php ENDPATH**/ ?>