<?php $__env->startSection('title', 'Category Course'); ?>
<?php $__env->startSection('content'); ?>
<style>
    /* Ensure the iframe is responsive */
    .video-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
        max-width: 100%;
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    @media screen and (min-width: 780px) {
        .desktopmargin {
            padding-left: 20px !important;
        }
    }

    @media screen and (min-width: 780px) {
        .desktopDevice {
            width: 70% !important;
            margin: auto !important;
        }
    }

</style>
<section class="py-4 py-lg-12 bg-primary">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div>
                    <h1 class="text-white mb-1 display-4"> Free Class Videos</h1>
                    <p class="mb-0 text-white lead"> <?php echo e($freeVideo->name ?? 'Default Title'); ?> </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-7 desktopmargin">
    <div class="desktopDevice">
    <div class="row mb-12">
        <div class="col-lg-12 col-md-12 col-12 mb-3">
            <!-- Card -->
            <div class="card h-100">
                <div class="text-center py-2 px-2">
                    <h4 class="text-dark"><?php echo e($freeVideo->title ?? 'Default Title'); ?></h4>
                </div>
                <div class="video-container">
                    <iframe <?php echo $freeVideo->link ?? ''; ?> allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/course/freesingleclass.blade.php ENDPATH**/ ?>