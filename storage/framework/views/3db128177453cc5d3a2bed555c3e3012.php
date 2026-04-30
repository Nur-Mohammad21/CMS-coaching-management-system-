
<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <!-- Gallery List -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow border">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Gallery List</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="col-md-3">
                                <div class="card mb-3">

                                    <!-- Button to Open Modal -->
                                    <button type="button" class="btn p-0 border-0" data-bs-toggle="modal" data-bs-target="#galleryModal<?php echo e($gallery->id); ?>">
                                        <video class="card-img-top" style="height:200px; object-fit:cover;" controls>
                        <source src="<?php echo e(asset($gallery->image_path)); ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                                    </button>

                                    <div class="card-body">
                                        <h5 class="card-title text-center"><?php echo e($gallery->title); ?></h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="galleryModal<?php echo e($gallery->id); ?>" tabindex="-1" aria-labelledby="galleryModalLabel<?php echo e($gallery->id); ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-body p-0">
                                            <img src="<?php echo e(asset($gallery->image_path)); ?>" alt="<?php echo e($gallery->title); ?>" class="img-fluid w-100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-12">
                                <p class="text-center text-muted">No gallery items found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/gallery/frontvideo.blade.php ENDPATH**/ ?>