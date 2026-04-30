<?php $__env->startSection('title',"Category Course"); ?>
<?php $__env->startSection('content'); ?>
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4"> Course Tutorials</h1>
                        <p class="mb-0 text-white lead"> Total no of Tutorials for you : <?php echo e($tutorials->count()); ?> </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-7">
        <div class="container">
            <div class="row mb-6">
                <?php $__currentLoopData = $tutorials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutorial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-6 col-md-6 col-12 mb-3">
                    <!-- Card -->
                    <?php echo $__env->make('frontend.v2.components.tutorial.tutorial',['tutorial'=>$tutorial], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/course/tutorial.blade.php ENDPATH**/ ?>