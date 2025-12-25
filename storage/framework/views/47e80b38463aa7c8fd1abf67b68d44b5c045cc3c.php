<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row justify-content-start">
            <?php echo $__env->make('layouts.left-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
                <div class="row pt-2">
                    <div class="col ps-4">

                        <h1 class="display-6 mb-3">
                            <i class="bi bi-people"></i> My Children
                        </h1>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">My Children</li>
                            </ol>
                        </nav>

                        <?php echo $__env->make('session-messages', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <div class="card p-3 shadow-sm">
                            <input type="text" id="searchInput" class="form-control mb-3"
                                   placeholder="ابحث باسم ابنك أو بريده...">

                            <table class="table table-bordered table-hover" id="childrenTable">
                                <thead class="table-light">
                                <tr>
                                    <th>Photo</th>
                                    <th>Child First Name</th>
                                    <th>Child Last Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php $student = $child->student; ?>

                                    <?php if($student): ?>
                                        <tr>
                                            <td>
                                                <?php if($student->photo): ?>
                                                    <img src="<?php echo e(asset('/storage'.$student->photo)); ?>" width="35" class="rounded">
                                                <?php else: ?>
                                                    <i class="bi bi-person-square"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td class="student-name"><?php echo e($student->first_name); ?></td>
                                            <td><?php echo e($student->last_name); ?></td>
                                            <td class="student-email"><?php echo e($student->email); ?></td>
                                            <td><?php echo e($student->phone); ?></td>
                                            <td>
                                                <a href="<?php echo e(route('student.profile.show', $student->id)); ?>"
                                                   class="btn btn-sm btn-outline-primary">
                                                    View Profile
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            لا يوجد أبناء مرتبطين بحسابك حالياً.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>

    <script>
        // 🔎 بحث سريع باسم أو إيميل الطفل
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            const rows = document.querySelectorAll('#childrenTable tbody tr');

            rows.forEach(row => {
                const name  = row.querySelector('.student-name')?.textContent.toLowerCase() || '';
                const email = row.querySelector('.student-email')?.textContent.toLowerCase() || '';

                row.style.display = (name.includes(term) || email.includes(term)) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/parent/children-list.blade.php ENDPATH**/ ?>