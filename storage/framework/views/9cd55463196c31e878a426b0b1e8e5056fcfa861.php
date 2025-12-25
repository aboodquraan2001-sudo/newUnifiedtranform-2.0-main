<?php $__env->startSection('content'); ?>
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Assessments Dashboard</h4>
                <div class="text-muted">Create, publish, enter marks, and publish results</div>
            </div>

            <?php if(in_array(Auth::user()->role, ['admin','teacher'])): ?>
                <a class="btn btn-dark" href="<?php echo e(route('assessments.create')); ?>">+ Create Assessment</a>
            <?php endif; ?>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted">Total</div>
                        <div class="fs-4 fw-bold"><?php echo e($total ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted">Published</div>
                        <div class="fs-4 fw-bold"><?php echo e($published ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted">Results Visible</div>
                        <div class="fs-4 fw-bold"><?php echo e($resultsPublished ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted">Upcoming</div>
                        <div class="fs-4 fw-bold"><?php echo e($upcoming ?? 0); ?></div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Kind</th>
                        <th>Mode</th>
                        <th>Class</th>
                        <th>Course</th>
                        <th>Total</th>
                        <th>Weight</th>
                        <th>Status</th>
                        <th>Results</th>
                        <th>Graded</th>
                        <th>Avg%</th>
                        <th>Pass%</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = ($rows ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $a = $row['a']; ?>
                        <tr>
                            <td><?php echo e($i + 1); ?></td>
                            <td class="fw-semibold"><?php echo e($a->title); ?></td>
                            <td><?php echo e(strtoupper($a->kind)); ?></td>
                            <td><?php echo e(strtoupper($a->mode)); ?></td>
                            <td><?php echo e($row['class_name'] ?? '-'); ?></td>
                            <td><?php echo e($row['course_name'] ?? '-'); ?></td>
                            <td><?php echo e($a->total_marks); ?></td>
                            <td><?php echo e($a->weight_percent ?? 0); ?>%</td>

                            <td>
                            <span class="badge <?php echo e($a->status == 'published' ? 'bg-success' : 'bg-secondary'); ?>">
                                <?php echo e(strtoupper($a->status)); ?>

                            </span>
                            </td>

                            <td>
                            <span class="badge <?php echo e($a->results_published ? 'bg-primary' : 'bg-warning text-dark'); ?>">
                                <?php echo e($a->results_published ? 'VISIBLE' : 'HIDDEN'); ?>

                            </span>
                            </td>

                            <td><?php echo e($row['graded'] ?? 0); ?></td>
                            <td><?php echo e($row['avg_percent'] ?? 0); ?></td>
                            <td><?php echo e($row['pass_rate'] ?? 0); ?></td>

                            <td class="text-end">

                                
                                <a class="btn btn-sm btn-outline-dark"
                                   href="<?php echo e(route('assessments.marks.edit', $a->id)); ?>">
                                    Enter Marks
                                </a>

                                
                                <?php if($a->status !== 'published'): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('assessments.publish', $a->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-success">Publish</button>
                                    </form>
                                <?php endif; ?>

                                
                                <?php if(!$a->results_published): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('assessments.results.publish', $a->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-primary">Publish Results</button>
                                    </form>
                                <?php endif; ?>

                                <a class="btn btn-sm btn-dark" href="<?php echo e(route('reports.assessment.csv', $a->id)); ?>">CSV</a>
                                <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('reports.assessment.pdf', $a->id)); ?>">PDF</a>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="14" class="text-center py-4">No assessments yet.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/assessments/dashboard.blade.php ENDPATH**/ ?>