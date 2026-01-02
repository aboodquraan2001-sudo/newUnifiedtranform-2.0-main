<div class="mb-3">
    <label class="form-label">Student</label>
    <select name="student_id" class="form-select" required>
        <option value="">-- Select Student --</option>
        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->id); ?>"
                @selected(old('student_id', $invoice->student_id ?? '') == $s->id)>
                <?php echo e($s->first_name); ?> <?php echo e($s->last_name); ?> (ID: <?php echo e($s->id); ?>)
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Class (optional)</label>
    <select name="class_id" class="form-select">
        <option value="">-- None --</option>
        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c->id); ?>"
                @selected(old('class_id', $invoice->class_id ?? '') == $c->id)>
                <?php echo e($c->class_name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control"
           value="<?php echo e(old('title', $invoice->title ?? 'Tuition Fee')); ?>" required>
</div>

<div class="mb-3">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" min="0.01" name="amount" class="form-control"
           value="<?php echo e(old('amount', $invoice->amount ?? '')); ?>" required>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <?php
        $statuses = ['unpaid'=>'Unpaid','partial'=>'Partial','paid'=>'Paid','overdue'=>'Overdue'];
        $current  = old('status', $invoice->status ?? 'unpaid');
    ?>
    <select name="status" class="form-select" required>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k); ?>" @selected($current === $k)><?php echo e($v); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Due date</label>
    <input type="date" name="due_date" class="form-control"
           value="<?php echo e(old('due_date', optional($invoice->due_date)->format('Y-m-d'))); ?>">
</div>

<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control" rows="3"><?php echo e(old('notes', $invoice->notes ?? '')); ?></textarea>
</div>

<div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">
        <?php echo e(isset($invoice->id) ? 'Update' : 'Create'); ?>

    </button>
    <a href="<?php echo e(route('finance.invoices.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
</div>
<?php /**PATH /var/www/resources/views/finance/invoices/_form.blade.php ENDPATH**/ ?>