
<?php $__env->startSection('title', 'Student Admission'); ?>
<?php $__env->startSection('content'); ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1 class="mb-3">Student Admission</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-4">
            <h2>Admission List</h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>SN</th>
                            <th>Branch</th>
                            <th>Name (Eng)</th>
                            <th>Name (Bng)</th>
                            <th>DOB</th>
                            <th>Father</th>
                            <th>Mother</th>
                            <th>Course</th>
                            <th>Institution</th>
                            <th>Contact (Cell)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $admission; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($admission->firstItem() + $key); ?></td>
                                <td><?php echo e($student->branchName); ?></td>
                                <td><?php echo e($student->fullNameInEnglish); ?></td>
                                <td><?php echo e($student->fullNameInBangla); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($student->dob)->format('d M Y')); ?></td>
                                <td><?php echo e($student->fatherName); ?></td>
                                <td><?php echo e($student->motherName); ?></td>
                                <td><?php echo e(ucfirst($student->course_name)); ?></td>
                                <td><?php echo e($student->institution); ?></td>
                                <td><?php echo e($student->contactNumCell); ?></td>
                                <td>
                                    <form action="<?php echo e(route('admission.approve', $student->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="11" class="text-center">No admissions found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($admission->links('pagination::bootstrap-5')); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/pages/admission/admission.blade.php ENDPATH**/ ?>