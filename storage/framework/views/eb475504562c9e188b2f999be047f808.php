
<?php $__env->startSection('title', 'Payment Transactions'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Transaction History for: <?php echo e($student->fullNameInEnglish); ?></h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Mobile</th>
                        <th>Amount</th>
                        <th>Transaction ID</th>
                        <th>Due Amount</th>
                        <th>Date</th>
                        <th>Invoice</th>

                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($tx->payment_mobile); ?></td>
                            <td><?php echo e(number_format($tx->payment_amount, 2)); ?></td>
                            <td><?php echo e($tx->transaction_id); ?></td>
                            <td><?php echo e(number_format($tx->due_amount, 2)); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($tx->created_at)->format('d M Y, h:i A')); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.payment.invoice', $tx->id)); ?>" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="bi bi-printer"></i> Print
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">No transactions found.</td>
                        </tr>
                        
                        
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/admission/transaction_view.blade.php ENDPATH**/ ?>