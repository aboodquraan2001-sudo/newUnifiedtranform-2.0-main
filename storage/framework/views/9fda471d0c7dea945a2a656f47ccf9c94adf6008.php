<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row justify-content-start">
            <?php echo $__env->make('layouts.left-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
                <div class="row pt-2">
                    <div class="col ps-4">

                        <h1 class="display-6 mb-3">
                            <i class="bi bi-people"></i> Parent Dashboard
                        </h1>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Parent Dashboard</li>
                            </ol>
                        </nav>

                        <?php echo $__env->make('session-messages', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        
                        <div class="row mb-4">
                            
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2 text-muted">Children</h6>
                                        <h3 class="card-title"><?php echo e($childrenCount ?? 0); ?></h3>
                                        <p class="mb-0 small text-muted">
                                            Number of children linked to your account
                                        </p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2 text-muted">Teachers</h6>
                                        <h3 class="card-title"><?php echo e($teacherCount ?? 0); ?></h3>
                                        <p class="mb-0 small text-muted">
                                            Teachers teaching your active child
                                        </p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2 text-muted">Class & Section</h6>
                                        <?php if($activeChild && $promotion_info && $promotion_info->section && $promotion_info->section->schoolClass): ?>
                                            <h5 class="card-title mb-1">
                                                <?php echo e($promotion_info->section->schoolClass->class_name); ?>

                                                - <?php echo e($promotion_info->section->section_name); ?>

                                            </h5>
                                            <p class="mb-0 small text-muted">
                                                Active child: <?php echo e($activeChild->first_name); ?> <?php echo e($activeChild->last_name); ?>

                                            </p>
                                        <?php else: ?>
                                            <p class="mb-0 text-muted">No active child selected.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="row mb-4">
                            <div class="row row-cols-2 mt-4">
                                <div class="col">
                                    <div class="card mb-3">
                                        <div class="card-header bg-transparent"><i class="bi bi-calendar-event me-2"></i> Events</div>
                                        <div class="card-body text-dark">
                                            <?php echo $__env->make('components.events.event-calendar', ['editable' => 'false', 'selectable' => 'false'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                            
                                        </div>
                                    </div>
                                </div>

                            <div class="col-md-5">
                                <div class="card shadow-sm mb-3">
                                    <div class="card-header">
                                        <i class="bi bi-megaphone"></i> Latest Notices
                                    </div>
                                    <div class="card-body">
                                        <?php $__empty_1 = true; $__currentLoopData = $notices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <div class="mb-2">
                                                <strong><?php echo e($notice->title ?? 'Notice'); ?></strong>
                                                <div class="small text-muted">
                                                    <?php echo e(optional($notice->created_at)->format('d M Y')); ?>

                                                </div>
                                            </div>
                                            <?php if(!$loop->last): ?>
                                                <hr class="my-2">
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <p class="text-muted mb-0">No notices available.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            To view detailed information about your children, use the
                            <strong>Students → View Students</strong> menu on the left.
                            To see their teachers, use <strong>Teachers → View Teachers</strong>.
                        </div>

                    </div>
                </div>

                <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/parent/dashboard.blade.php ENDPATH**/ ?>