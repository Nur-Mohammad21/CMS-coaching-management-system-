<?php $__env->startSection('title',$title); ?>
<?php $__env->startSection('content'); ?>
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4"><?php echo e($title); ?></h1>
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
                    <p><?php echo get_setting('privacy_policy'); ?></p>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/footer/privacy_policy.blade.php ENDPATH**/ ?>