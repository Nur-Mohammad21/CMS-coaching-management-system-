
<?php $__env->startSection('title', 'Add Payment'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Add Payment for: <?php echo e($student->fullNameInEnglish); ?></h4>
        </div>
        <div class="card-body">
            <div class="alert alert-warning">
                <strong>Due Amount:</strong> <?php echo e(number_format($transaction->due_amount, 2)); ?> ৳
            </div>
            
            <form action="<?php echo e(route('admin.payment.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="student_id" value="<?php echo e($student->id); ?>">
                <input type="hidden" name="due_amount" value="<?php echo e($transaction->due_amount); ?>">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="payment_mobile">Mobile Number</label>
                        <input type="text" name="payment_mobile" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="payment_amount">Amount</label>
                        <input type="number" step="0.01" name="payment_amount" class="form-control" placeholder="Enter Amount" required>
                    </div>
                    <div class="col-md-4">
                        <label for="transaction_id">Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control" required>
                    </div>
                </div>

                <div class="alert alert-info">
                    First, send money using <strong>bKash (0145485465545)</strong> or <strong>Nagad (0154587545)</strong>.
                    Then, copy the transaction ID and paste it in the field above.
                </div>

                <button type="submit" class="btn btn-primary">Submit Payment</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/admission/add_payment.blade.php ENDPATH**/ ?>