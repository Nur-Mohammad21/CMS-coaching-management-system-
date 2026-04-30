
<?php $__env->startSection('title', 'Admission'); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card  text-white border shadow text-center">
                    <div class="card-body">
                        <h1>Faculty Members</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white" style="background-color: rgb(59, 59, 59)">
                        <h3 class="header-title d-inline text-white">All Members: <span class=""><?php echo e($teachers->count()); ?></span></h3>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100">
                                        <div class="card-header p-4">
                                            <img src="<?php echo e(asset($teacher->image) ?? defaultImage()); ?>" class="card-img-top rounded" alt="<?php echo e($teacher->name ?? ''); ?>">
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray"><?php echo e($teacher->name ?? "Teacher Name"); ?></span>
                                            <br/>
                                            <span class="h5 font-weight-normal text-gray"><?php echo e($teacher->line2 ?? ''); ?></span>
                                            <div class="mt-2">
                                                <div class=""><?php echo e($teacher->line3 ?? ''); ?></div>
                                                <div class=""><?php echo e($teacher->line4 ?? ''); ?></div>
                                                <div class=""><?php echo e($teacher->line5 ?? ''); ?></div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="">
                                                    <a href="<?php echo e($teacher->fb_page ?? ''); ?>"><i class="mdi mdi-facebook" style="font-size: 30px;color: #0866FF;"></i></a>
                                                    <a href="<?php echo e($teacher->youtube_channel ?? ''); ?>"><i class="mdi mdi-youtube" style="font-size: 34px;color: #ff0600;"></i></a>
                                                </div>
                                                <div class="">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/faculty/index.blade.php ENDPATH**/ ?>