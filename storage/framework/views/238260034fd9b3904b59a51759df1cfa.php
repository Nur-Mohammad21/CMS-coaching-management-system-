<?php $__env->startSection('content'); ?>
    <section class="pt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                    <!-- Bg -->
                    <div class=" pt-16 rounded-top-md " style="
                   background: url(<?php echo e(asset('frontend/images/background/profile-bg.jpg')); ?>) no-repeat;
                    background-size: cover;">
                    </div>
                    <div class="card rounded-0 rounded-bottom  px-4  pt-2 pb-4 ">
                        <div
                            class="d-flex align-items-end justify-content-between  ">
                            <div class="d-flex align-items-center">
                                <div class="me-2 position-relative d-flex justify-content-end align-items-end mt-n5">
                                    <img src="<?php echo e(auth()->user()->image ? asset(auth()->user()->image) :  defaultUserImage()); ?>" class="avatar-xl rounded-circle border border-4 border-white"
                                         alt="avatar">
                                </div>
                                <div class="lh-1">
                                    <h2 class="mb-0"><?php echo e(auth()->user()->name ?? 'Student Name'); ?>

                                        <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-placement="top" title="Beginner">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                                <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                            </svg>
                                        </a>
                                    </h2>
                                    <p class=" mb-0 d-block"><?php echo e(auth()->user()->email ?? 'example@email.com'); ?></p>
                                </div>
                            </div>
                            <?php if(auth()->user()->is_approve): ?>
                                <div>
                                    <a href="<?php echo e(route('student.dashboard')); ?>" class="btn btn-primary btn-sm d-none d-md-block">Dashboard</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Content -->
    <section class="pb-5 py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-bdoy">
                            <div class="p-5">
                                <h1 class="text-center">Your Enrollment Request will be activated very Soon. Please Wait... </h1>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/student/dashboard/not_approve_dashboard.blade.php ENDPATH**/ ?>