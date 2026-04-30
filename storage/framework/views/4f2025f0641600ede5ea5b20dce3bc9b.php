
<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form action="<?php echo e(route('gallery.store')); ?>" method="post" enctype="multipart/form-data" class="card border shadow">
                <?php echo csrf_field(); ?>
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline"><?php echo e($title); ?></h3>
                    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end">
                        <i class="mdi mdi-arrow-left"></i> Go Back
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                        <i class="mdi mdi-content-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Gallery List -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow border">
                <div class="card-header bg-dark text-white">
                    <h4>Gallery List</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            
                            <div class="col-md-3">
                                <div class="card mb-3">
                                    <img src="<?php echo e(asset($gallery->image_path)); ?>" class="card-img-top" alt="<?php echo e($gallery->title); ?>" style="height:200px; object-fit:cover;">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo e($gallery->title); ?></h5>
                                        <a href="<?php echo e(route('gallery.edit', $gallery->id)); ?>" class="btn btn-sm btn-primary">Edit</a>
                            
                                        <form action="<?php echo e(route('gallery.destroy', $gallery->id)); ?>" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this gallery?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-12">
                                <p>No gallery items found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/backend/gallery/gallery.blade.php ENDPATH**/ ?>