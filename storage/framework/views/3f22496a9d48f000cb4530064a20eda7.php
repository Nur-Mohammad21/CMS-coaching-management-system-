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
    <section class="py-lg-10 py-7">
        <div class="container">
            <div class="row">
                <div class="offset-md-2 col-md-8 col-12">
                    <div class="mb-4">
                        <h2 class="mb-0 fw-semibold">Most asked</h2>
                    </div>
                    <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="accordion accordion-flush" id="accordionExample">
                            <div class="border p-3 rounded-3" id="heading-<?php echo e($key); ?>">
                                <h3 class="mb-0 fs-4">
                                    <a href="#" class="d-flex align-items-center text-inherit text-decoration-none <?php echo e($key == 0 ? 'active' : ''); ?>"
                                       data-bs-toggle="collapse"
                                       data-bs-target="#collapse-<?php echo e($key); ?>"
                                       aria-expanded="true"
                                       aria-controls="collapse-<?php echo e($key); ?>">
                                        <span class="me-auto"><?php echo $faq->title ?? ''; ?></span>
                                        <span class="collapse-toggle ms-4">
                                            <i class="fe fe-chevron-down text-muted"></i>
                                        </span>
                                    </a>
                                </h3>

                                <div id="collapse-<?php echo e($key); ?>"
                                     class="collapse <?php echo e($key ==0 ? 'show' : ''); ?>"
                                     aria-labelledby="heading-<?php echo e($key); ?>"
                                     data-bs-parent="#accordionExample">
                                    <div class="pt-2">
                                        <hr style="" />
                                        <?php echo $faq->description ?? ''; ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <h1 class="py-5 mt-3 text-center">No FAQ Found</h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/footer/faq.blade.php ENDPATH**/ ?>