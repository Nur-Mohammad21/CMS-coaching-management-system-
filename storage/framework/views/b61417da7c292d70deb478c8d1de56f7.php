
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

            <a href="<?php echo e(route('showBack.admission')); ?>">Add New Student</a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>SN</th>
                            <th>Branch</th>
                            <th>Name (Eng)</th>
                            <th>Name (Bng)</th>
                            
                            <th>Father</th>
                            
                            <th>Course</th>
                            <th>Institution</th>
                            <th>Contact Number</th>
                            <th>Payment Status</th>
                            <th>Due Amount</th>
                            <th>Approval Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $admissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($admissions->firstItem() + $key); ?></td>
                                <td><?php echo e($student->branchName); ?></td>
                                <td><?php echo e($student->fullNameInEnglish); ?></td>
                                <td><?php echo e($student->fullNameInBangla); ?></td>
                                
                                <td><?php echo e($student->fatherName); ?></td>
                                
                                <td><?php echo e(ucfirst($student->course_name)); ?></td>
                                <td><?php echo e($student->institution); ?></td>
                                <td><?php echo e($student->contactNumHome); ?></td>
                                <td>
                                    <?php if($student->due_amount == 0): ?>
                                        <span class="badge bg-success">Paid</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Due</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($student->due_amount); ?></td>
                                <td>
                                    <?php if($student->is_approve == 1): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                
                                
                                
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if($student->is_approve == 0): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?php echo e(route('admission.approve', $student->id)); ?>">Accept Approval</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="<?php echo e(route('admission.reject', $student->id)); ?>">Reject Approval</a>
                                                </li>
                                            <?php endif; ?>
                                            <li>
                                                <a class="dropdown-item" href="<?php echo e(route('admission.transaction.view', $student->id)); ?>">View Payment Transaction</a>
                                            </li>
                                            <?php if($student->due_amount > 0): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?php echo e(route('admission.payment.add', $student->id)); ?>">Add Payment</a>
                                                </li>
                                            <?php endif; ?>

                                            <li>
                                                <form action="<?php echo e(route('admission.destroy', $student->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this admission?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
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
                <?php echo e($admissions->links('pagination::bootstrap-5')); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/pages/admission/admission.blade.php ENDPATH**/ ?>