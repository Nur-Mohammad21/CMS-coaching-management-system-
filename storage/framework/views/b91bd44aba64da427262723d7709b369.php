
<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="card shadow">
        <img src="<?php echo e(asset($course->image ?? 'default-course.jpg')); ?>" class="card-img-top" alt="<?php echo e($course->title); ?>" style="height: 300px; object-fit: cover;">
        <div class="card-body">
            <h2 class="card-title"><?php echo e($course->title); ?></h2>
            <p><strong>Regular Fee:</strong> <del><?php echo e(number_format($course->regular_course_fee, 2)); ?> Tk</del></p>
            <p><strong>Discount:</strong> <?php echo e(number_format($course->discount_fee ?? 0, 2)); ?> Tk</p>
            <p><strong>Current Fee:</strong> <span class="text-success"><?php echo e(number_format(($course->regular_course_fee ?? 0) - ($course->discount_fee ?? 0), 2)); ?> Tk</span></p>

            <hr>

            <h5>Description</h5>
            <p><?php echo $course->courseDetails->course_description ?? 'No description available.'; ?></p>




            <a href="<?php echo e(route('show.admission')); ?>" class="btn btn-primary mt-3">Enroll Now</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/coursedetails.blade.php ENDPATH**/ ?>