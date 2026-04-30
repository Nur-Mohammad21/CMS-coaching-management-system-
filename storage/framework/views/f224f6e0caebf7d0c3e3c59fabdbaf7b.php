<section style="">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide-to="<?php echo e($key); ?>"
                        class="<?php echo e($key == 0 ? 'active' : ''); ?>"
                        aria-current="true"
                        aria-label="Slide 1"
                        style="width: 10px;height: 10px;border-radius: 100%; margin-top: 15px !important;"
                >
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="carousel-inner">
            <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                <div class="heroSlider">
                    <img src="<?php echo e(asset($slider->image) ?? defaultImage()); ?>" class="d-block w-100" height="550px" alt="Slider Image">
                </div>
                <?php if(!empty($slider->link)): ?>
                    <div class="carousel-caption mb-4" style="display: flex;
  justify-content: start;
  align-items: end;">
                        <div class="">
                            <a href="<?php echo e($slider->link ?? ''); ?>" class="btn btn-primary btn-sm float-end d-none d-md-block">View Details</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>


<style>
    .carousel-indicators [data-bs-target] {
    border-bottom: 0px solid transparent !important;
    border-top: 0px solid transparent !important;
}
</style><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/components/home/hero.blade.php ENDPATH**/ ?>