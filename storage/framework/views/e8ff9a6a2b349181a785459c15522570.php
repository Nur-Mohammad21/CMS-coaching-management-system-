<?php $__env->startSection('title','Profile-',$user->name ?? ''); ?>
<?php $__env->startSection('style'); ?>
    <style>
        .profileImage{
            width: 85px;
            height: 85px;
            border-radius: 50px;
            border: 2px solid white;
            overflow: hidden;
        }
        .profileImage img{
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
    </style>
<?php $__env->stopSection(); ?>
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
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <div class="profileImage text-center mx-auto mt-2">
                            <img src="<?php echo e(asset($user->image) ?? defaultImage()); ?>" alt="">
                        </div>
                        <div class="card-body">
                            <h4 class="mb-2">Account Type : <?php echo e($user->type ?? "Account type"); ?></h4>
                            <h4 class="mb-2">Account Holder : <?php echo e($user->name ?? "Account holder"); ?></h4>
                            <h4 class="mb-2">Phone Number : <?php echo e($user->phone ?? "Phone number"); ?></h4>

                            <a href="<?php echo e(route('admin.setting.profile.edit',$user->id)); ?>" class="mt-3 float-end btn btn-secondary">Manage profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/pages/setting/profile.blade.php ENDPATH**/ ?>