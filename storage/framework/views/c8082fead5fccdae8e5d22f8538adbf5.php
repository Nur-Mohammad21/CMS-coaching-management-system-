
<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <form action="<?php echo e(route('gallery.update', $gallery->id)); ?>" method="post" enctype="multipart/form-data" class="card border shadow">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline"><?php echo e($title); ?></h3>
                    <a href="<?php echo e(route('gallery.index')); ?>" class="btn btn-danger btn-sm float-end">
                        <i class="mdi mdi-arrow-left"></i> Back to List
                    </a>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="<?php echo e($gallery->title); ?>" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Change Image</label>
                                <input type="file" name="image" class="form-control">
                                <small class="text-muted">Leave blank to keep existing image.</small>
                            </div>
                            <div class="mb-3">
                                <img src="<?php echo e(asset($gallery->image_path)); ?>" width="150" height="auto" class="img-thumbnail">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                        <i class="mdi mdi-content-save"></i> Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/gallery/edit.blade.php ENDPATH**/ ?>