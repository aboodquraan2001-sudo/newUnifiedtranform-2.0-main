<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Invoice Management 💳</h2>

            
            <?php if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('accountant')): ?>
                <a href="<?php echo e(route('finance.invoices.create')); ?>" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus fa-sm"></i> Create New Invoice
                </a>
            <?php endif; ?>
        </div>

        <?php if(session('status')): ?>
            <div class="alert alert-success shadow-sm border-0">
                <i class="fas fa-check-circle me-2"></i> <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body">
                <form action="<?php echo e(route('finance.invoices.index')); ?>" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="small fw-bold">Search Student</label>
                        <input type="text" name="search" class="form-control" placeholder="Enter name..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold">Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>Paid ✅</option>
                            <option value="partial" <?php echo e(request('status') == 'partial' ? 'selected' : ''); ?>>Partial ⚠️</option>
                            <option value="unpaid" <?php echo e(request('status') == 'unpaid' ? 'selected' : ''); ?>>Unpaid ❌</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Inv #</th>
                            <th>Student</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <?php if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('accountant')): ?>
                                <th>Quick Payment</th>
                            <?php endif; ?>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3 text-muted">#<?php echo e($invoice->invoice_number); ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo e($invoice->student->first_name); ?> <?php echo e($invoice->student->last_name); ?></div>
                                    <small class="text-muted"><?php echo e($invoice->title); ?></small>
                                </td>
                                <td class="fw-bold text-primary">$<?php echo e(number_format($invoice->amount, 2)); ?></td>
                                <td class="text-success">$<?php echo e(number_format($invoice->paid_amount, 2)); ?></td>
                                <td class="text-danger fw-bold">$<?php echo e(number_format($invoice->amount - $invoice->paid_amount, 2)); ?></td>
                                <td>
                                    <?php $badge = ['unpaid'=>'danger','partial'=>'warning text-dark','paid'=>'success'][$invoice->status] ?? 'secondary'; ?>
                                    <span class="badge bg-<?php echo e($badge); ?>"><?php echo e(strtoupper($invoice->status)); ?></span>
                                </td>

                                <?php if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('accountant')): ?>
                                    <td>
                                        <form method="POST" action="<?php echo e(route('finance.invoices.quickPayment', $invoice->id)); ?>" class="d-flex gap-1">
                                            <?php echo csrf_field(); ?>
                                            <input type="number" step="0.01" name="amount" placeholder="Amt" class="form-control form-control-sm" style="width:70px" required>
                                            <button type="submit" class="btn btn-sm btn-success px-2">Pay</button>
                                        </form>
                                    </td>
                                <?php endif; ?>

                                <td class="text-end pe-3">
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('finance.invoices.print', $invoice->id)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-print"></i> Print
                                        </a>
                                        <?php if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('accountant')): ?>
                                            <a href="<?php echo e(route('finance.invoices.edit', $invoice->id)); ?>" class="btn btn-sm btn-outline-primary ms-1">Edit</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="8" class="text-center py-4">No invoices found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/finance/invoices/index.blade.php ENDPATH**/ ?>