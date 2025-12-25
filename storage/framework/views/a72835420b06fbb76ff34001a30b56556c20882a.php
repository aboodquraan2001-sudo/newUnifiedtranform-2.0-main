<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Create Assessment</h3>
                <small class="text-muted">Teacher creates an assessment and assigns weight + marks</small>
            </div>
            <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-outline-secondary">Back</a>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following:</strong>
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($e); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('assessments.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <input type="hidden" name="session_id" value="<?php echo e($sessionId ?? ''); ?>">

                    <div class="row g-3">
                        
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo e(old('title')); ?>" required>
                        </div>

                        
                        <div class="col-md-6">
                            <label class="form-label">Mode</label>
                            <select name="mode" class="form-select" required>
                                <option value="manual" <?php echo e(old('mode','manual')=='manual' ? 'selected' : ''); ?>>Manual</option>
                                <option value="online" <?php echo e(old('mode')=='online' ? 'selected' : ''); ?>>Online</option>
                            </select>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Class</label>
                            <select id="class_id" name="class_id" class="form-select" required
                                    onchange="window.location='<?php echo e(url('/assessments/create')); ?>?class_id=' + this.value;">
                                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($c->id); ?>"
                                        <?php echo e((int)($defaultClassId ?? 0) === (int)$c->id ? 'selected' : ''); ?>>
                                        <?php echo e($c->class_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Course</label>
                            <select id="course_id" name="course_id" class="form-select" required>
                                <option value="">-- Select Course --</option>
                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $co): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($co->id); ?>"
                                        <?php echo e((string)old('course_id') === (string)$co->id ? 'selected' : ''); ?>>
                                        <?php echo e($co->course_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <small class="text-muted">Courses are filtered by selected class.</small>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Section (optional)</label>
                            <select name="section_id" class="form-select">
                                <option value="">-- Select --</option>
                                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sec->id); ?>"
                                        <?php echo e((string)old('section_id') === (string)$sec->id ? 'selected' : ''); ?>>
                                        <?php echo e($sec->section_name); ?> (ID: <?php echo e($sec->id); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Total Marks</label>
                            <input type="number" step="0.01" min="0" name="total_marks" class="form-control"
                                   value="<?php echo e(old('total_marks', 100)); ?>" required>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Weight %</label>
                            <input type="number" step="0.01" min="0" max="100" name="weight_percent" class="form-control"
                                   value="<?php echo e(old('weight_percent', 0)); ?>" required>
                            <small class="text-muted">Example: Mid 30%, Final 40%, etc.</small>
                        </div>

                        
                        <div class="col-md-4">
                            <label class="form-label">Passing Marks (optional)</label>
                            <input type="number" step="0.01" min="0" name="passing_marks" class="form-control"
                                   value="<?php echo e(old('passing_marks')); ?>">
                            <small class="text-muted">If set, it must be ≤ Total Marks.</small>
                        </div>

                        
                        <div class="col-md-6">
                            <label class="form-label">Start Date (optional)</label>
                            <input type="datetime-local" name="start_date" class="form-control"
                                   value="<?php echo e(old('start_date')); ?>">
                        </div>

                        
                        <div class="col-md-6">
                            <label class="form-label">Due/End Date (optional)</label>
                            <input type="datetime-local" name="end_date" class="form-control"
                                   value="<?php echo e(old('end_date')); ?>">
                        </div>

                        
                        <div class="col-md-6">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" min="1" name="duration_minutes" class="form-control"
                                   value="<?php echo e(old('duration_minutes', 60)); ?>">
                        </div>

                        
                        <div class="col-md-6">
                            <label class="form-label">Attempts Allowed</label>
                            <input type="number" min="1" name="attempts_allowed" class="form-control"
                                   value="<?php echo e(old('attempts_allowed', 1)); ?>">
                        </div>

                        
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="randomize_questions" value="1"
                                    <?php echo e(old('randomize_questions') ? 'checked' : ''); ?>>
                                <label class="form-check-label">Randomize Questions</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Create Assessment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/assessments/create.blade.php ENDPATH**/ ?>