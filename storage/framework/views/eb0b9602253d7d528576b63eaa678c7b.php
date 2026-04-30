

<?php $__env->startSection('style'); ?>
<style>
    .prospectus-item {
        margin-bottom: 30px;
    }
    .prospectus-pdf, .prospectus-image {
        width: 100%;
        height: 600px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-4">Publications</h2>

    <?php $__currentLoopData = $prospectuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prospectus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="prospectus-item">
            <?php
                $file = $prospectus->file_path; // assuming this contains just the filename, like "abc.pdf"
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $filePath = asset($file);
            ?>

            <?php if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                <img src="<?php echo e($filePath); ?>" alt="Prospectus Image" class="prospectus-image">
            <?php elseif($extension === 'pdf'): ?>
                <embed src="<?php echo e($filePath); ?>" type="application/pdf" class="prospectus-pdf">
            <?php else: ?>
                <p>Unsupported file type: <?php echo e($extension); ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/publications.blade.php ENDPATH**/ ?>