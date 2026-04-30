
<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="card text-white bg-white shadow text-center mb-4">
                    <div class="card-body">
                        <h1 class="display-5">Courses</h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow">
                        <img src="<?php echo e(asset($course->image ?? 'default-course.jpg')); ?>" class="card-img-top" alt="<?php echo e($course->title); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo e($course->title); ?></h5>
                            <p class="mb-1 text-muted"><del>Regular Fee: <?php echo e(number_format($course->regular_course_fee, 2)); ?> Tk</del></p>
                            <p class="mb-1 text-danger">Discount: <?php echo e(number_format($course->discount_fee ?? 0, 2)); ?> Tk</p>
                            <p class="mb-3 fw-bold text-success">
                                Current Fee: <?php echo e(number_format(($course->regular_course_fee ?? 0) - ($course->discount_fee ?? 0), 2)); ?> Tk
                            </p>
                                                        <a href="<?php echo e(route('courseDetails.details', $course->slug)); ?>" class="btn btn-primary">View Details</a>

                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center">
                    <p>No courses available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/course/course.blade.php ENDPATH**/ ?>