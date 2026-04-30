
<?php $__env->startSection('title',$title); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1><?php echo e($title); ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">All Success Student <span class="badge badge-success-lighten"><?php echo e($students->count()); ?></span></h3>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <?php if(Auth::user()->type == 'super_admin'): ?>
                            <a href="" class="btn btn-success btn-sm float-end" style="margin-right: 20px;"><i class="mdi mdi-plus"></i>Add Student</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100">
                                        <div class="card-header p-4">
                                            <img src="<?php echo e(asset($student->image) ?? defaultImage()); ?>" class="card-img-top rounded" alt="<?php echo e($student->name ?? ''); ?>">
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray"><?php echo e($student->name ?? "student Name"); ?></span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray"><?php echo e($student->position ?? "student Name"); ?></span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray"><?php echo e($student->department ?? "student Name"); ?></span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray"><?php echo e($student-> college ?? "student Name"); ?></span>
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

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\marinevoyagebd\resources\views/backend/admin/pages/success/index.blade.php ENDPATH**/ ?>