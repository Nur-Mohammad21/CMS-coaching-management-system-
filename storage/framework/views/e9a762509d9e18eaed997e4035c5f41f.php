<?php $__env->startSection('style'); ?>
    <style>
        .available-course-image img{
            width: 50px;
            height: 50px;
            border-radius: 50px;
            border: 2px solid var(--primary);
            overflow: hidden;
        }
        .buyIcon{
            width: 60px;
            height: 60px;
            border-radius: 50px;
            box-shadow: 0 0 1px 3px var(--primary);
        }
        .buyIcon img{
            width: 100%;
            height: 100%;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        @media (max-width: 768px) {
            .controls {
                bottom: -41px !important;
                
            }
        }

    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('frontend.v2.components.home.hero',['sliders'=>$sliders], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
	
	
<section class="py-4 container" style="background-color: #1f4f82; color: white; width: 55%; margin:auto;">
    <div class="container d-flex justify-content-around align-items-center flex-wrap text-center">

        <!-- Prospectus -->
        <a href="<?php echo e(route('prospectus')); ?>" class="text-white text-decoration-none">
            <div class="d-flex flex-column align-items-center">
                <i class="fas fa-book fa-2x mb-2"></i>
                <h4 class="mb-0" style="color: white!important;">Prospectus</h4>
            </div>
        </a>
        <a href="<?php echo e(route('services')); ?>" class="text-white text-decoration-none">
            <div class="d-flex flex-column align-items-center">
                <i class="fas fa-book fa-2x mb-2"></i>
                <h4 class="mb-0" style="color: white!important;">Services</h4>
            </div>
        </a>

        <!-- Publications -->
        <a href="<?php echo e(route('publications')); ?>" class="text-white text-decoration-none">
            <div class="d-flex flex-column align-items-center">
                <i class="fas fa-file-alt fa-2x mb-2"></i>
                <h4 class="mb-0" style="color: white!important;">Publications</h4>
            </div>
        </a>

    </div>
</section>


    <?php echo $__env->make('frontend.v2.components.home.about_us', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    
	
		
			
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        $(document).ready(function () {
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                $(".courseSlider#courseSlider-<?php echo e($loop->index); ?>").length && tns(
                    {
                        container: ".courseSlider#courseSlider-<?php echo e($loop->index); ?>",
                        loop: false,
                        startIndex: 2,
                        slideBy: "page",
                        items: 1,
                        nav: !1,
                        autoplay: 1,
                        speed: 400,
                        autoplayButtonOutput: !1,
                        mouseDrag: 1,
                        lazyload: 1,
                        gutter: 20,
                        swipeAngle: false,
                        controlsContainer: ".courseSliderControls#courseSliderControlsId-<?php echo e($loop->index); ?>",
                        responsive:
                            {
                                768: { items: 2 },
                                990: { items: 3 },
                                1024: { items: 4 }
                            }
                    });
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            $(".availableCourseSlider").length && tns(
                {
                    container: ".availableCourseSlider",
                    loop: true,
                    startIndex: 2,
                    items: 1,
                    nav: !1,
                    autoplay: 1,
                    swipeAngle: !1,
                    speed: 400,
                    autoplayButtonOutput: !1,
                    mouseDrag: true,
                    lazyload: 1,
                    gutter: 20,
                    controlsContainer: ".availableCourseSliderController",
                    responsive:
                        {
                            768: { items: 2 },
                            990: { items: 3 },
                            1024: { items: 4 }
                        }
            });

            $(".instrucorSlider").length && tns(
                {
                    container: ".instrucorSlider",
                    loop: true,
                    startIndex: 2,
                    items: 1,
                    nav: !1,
                    autoplay: 1,
                    swipeAngle: !1,
                    speed: 400,
                    autoplayButtonOutput: !1,
                    mouseDrag: true,
                    lazyload: 1,
                    gutter: 20,
                    controlsContainer: ".instrucorSliderController",
                    responsive:
                        {
                            768: { items: 2 },
                            990: { items: 3 },
                            1024: { items: 4 }
                        }
            });


            $(".opinionsSlider").length && tns(
                {
                    container: ".opinionsSlider",
                    loop: true,
                    startIndex: 2,
                    items: 1,
                    nav: !1,
                    autoplay: 1,
                    swipeAngle: !1,
                    speed: 400,
                    autoplayButtonOutput: !1,
                    mouseDrag: true,
                    lazyload: 1,
                    gutter: 20,
                    controlsContainer: ".opinionsSliderController",
                    responsive:
                        {
                            768: { items: 2 },
                            990: { items: 3 },
                            1024: { items: 4 }
                        }
            });
        })
    </script>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/home/home.blade.php ENDPATH**/ ?>