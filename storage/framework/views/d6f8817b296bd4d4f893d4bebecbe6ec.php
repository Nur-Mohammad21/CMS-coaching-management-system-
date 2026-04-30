<?php $__env->startSection('title',"Category Course"); ?>
<?php $__env->startSection('content'); ?>
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4">Find Your Target Course Here</h1>
                        <p class="mb-0 text-white lead"> Total Available Courses: <?php echo e(\App\Models\Course::count()); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Content -->
    <section class="py-7">
        <div class="container">
            <div class="row mb-6">
                <div class="col-md-12">
                    <!-- Nav -->
                    <ul class="nav nav-lb-tab mb-6" id="tab" role="tablist">
                        <li class="nav-item ms-0" role="presentation">
                            <a class="nav-link <?php echo e(isset($category) == null ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.all-course','all')); ?>">All Course</a>
                        </li>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item ms-0" role="presentation">
                                
                                <a class="nav-link <?php echo e(isset($category->id) && $cat->id == $category->id ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.all-course', $cat->slug)); ?>"><?php echo e($cat->name ?? ''); ?></a>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <!-- Tab Content -->
                    <div class="row">
                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <?php echo $__env->make('frontend.v2.components.course.course_card', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="float-end"><?php echo $courses->links(); ?></div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/course/category_course.blade.php ENDPATH**/ ?>