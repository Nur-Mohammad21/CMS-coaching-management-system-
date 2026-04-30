<?php $__env->startSection('title','Profile-',$user->name ?? ''); ?>
<?php $__env->startSection('style'); ?>
    <style>
        .profileImage {
            width: 85px;
            height: 85px;
            border-radius: 50px;
            border: 2px solid white;
            overflow: hidden;
        }

        .profileImage img {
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
                <div class="card bg-dark text-white border shadow text-center p-4">
                    <div class="profileImage mx-auto">
                        <img src="<?php echo e(asset($user->image) ?? defaultImage()); ?>" alt="">
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7 mx-auto">
                                <form action="<?php echo e(route('admin.setting.profile.update',$user->id)); ?>" method="post" enctype="multipart/form-data" class="form-horizontal">
                                    <?php echo csrf_field(); ?>
                                    <div class="row mb-3">
                                        <label for="" class="col-3 col-form-label">Account Type</label>
                                        <div class="col-9">
                                            <input type="text" readonly disabled class="form-control bg-dark" value="<?php echo e($user->type ?? "Account tpe"); ?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="" class="col-3 col-form-label">Account Holder</label>
                                        <div class="col-9">
                                            <input type="text" name="name" class="form-control bg-dark" value="<?php echo e($user->name  ?? old('name')); ?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-3 col-form-label">Phone Number</label>
                                        <div class="col-9">
                                            <input type="text" name="phone" class="form-control bg-dark" value="<?php echo e($user->phone ?? "Phone number"); ?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-3 col-form-label">Email</label>
                                        <div class="col-9">
                                            <input type="text" name="email" class="form-control bg-dark" value="<?php echo e($user->email ?? "Email"); ?>" readonly disabled>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-3 col-form-label">Upload Profile Image</label>
                                        <div class="col-9">
                                            <div class="input-group mb-3">
                                                <input type="file" name="image" class="form-control bg-dark">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="justify-content-end row">
                                        <div class="col-9">
                                            <button type="submit" class="btn btn-secondary float-end">Update Profile</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/pages/setting/profile_edit.blade.php ENDPATH**/ ?>