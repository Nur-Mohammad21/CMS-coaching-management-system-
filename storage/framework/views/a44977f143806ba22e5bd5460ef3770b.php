

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Upload Prospectus (PDF/Image)</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.publications.store')); ?>" method="POST" enctype="multipart/form-data" class="mb-4">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <input type="text" name="name" class="form-control" >
        </div>
        <div class="mb-3">
            <input type="file" name="file_path" class="form-control" required>
            <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <h4>Uploaded Files</h4>
    <ul class="list-group">
    <?php $__currentLoopData = $prospectuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <?php
                    $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                ?>

                <?php if($isImage): ?>
                    <img src="<?php echo e(asset($item->file_path)); ?>" alt="Image" style="width: 50px; height: auto;">
                <?php else: ?>
                    <img src="https://techterms.com/img/lg/pdf_109.png" alt="PDF" style="width: 50px; height: auto;">
                <?php endif; ?>

                <a href="<?php echo e(asset($item->file_path)); ?>" target="_blank">
                    <?php echo e($item->name ?? 'View File'); ?>

                </a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-muted"><?php echo e($item->created_at->format('d M Y, h:i A')); ?></span>

                <form action="<?php echo e(route('admin.publications.destroy', $item->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this file?');">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>


</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/publications/index.blade.php ENDPATH**/ ?>