<style>
    .avatar img{
        border: 0.2px solid gray;
    }
</style>

<li class="dropdown ms-2 d-inline-block position-static">
    <?php if(auth()->check()): ?>
        <?php if(auth()->user()->type == 'super_admin' || auth()->user()->type == 'admin'): ?>
            <a class="rounded-circle" href="<?php echo e(route('admin.dashboard')); ?>">
                <div class="avatar avatar-md avatar-indicators avatar-online">
                    <img alt="avatar" src="<?php echo e(auth()->user()->image ? asset(auth()->user()->image) : asset('frontend/images/Ensiner_Admin_logo.png')); ?>"
                         class="rounded-circle">
                </div>
            </a>
        <?php elseif(auth()->user()->type == 'student'): ?>
            <a class="rounded-circle" href="#" data-bs-toggle="dropdown" data-bs-display="static"
               aria-expanded="false">
                <div class="avatar avatar-md avatar-indicators avatar-online">
                    <img alt="avatar" src="<?php echo e(auth()->user()->image ? asset(auth()->user()->image) : defaultUserImage()); ?>"
                         class="rounded-circle">
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end position-absolute mx-3 my-5">
                <div class="dropdown-item">
                    <div class="d-flex">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="avatar" src="<?php echo e(auth()->user()->image ? asset(auth()->user()->image) : defaultUserImage()); ?>"
                                 class="rounded-circle" >
                        </div>
                        <div class="ms-3 lh-1">
                            <h5 class="mb-1"><?php echo e(auth()->user()->name ?? 'Student Name'); ?></h5>
                            <p class="mb-0 text-muted"><?php echo e(auth()->user()->email ?? 'example@email.com'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <?php if(auth()->user()->is_approve): ?>
                    <ul class="list-unstyled">
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('student.dashboard')); ?>">
                            <i class="fe fe-user me-2"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('student.invoice')); ?>">
                            <i class="fe fe-star me-2"></i>Subscription
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('student.manage-account')); ?>">
                            <i class="fe fe-settings me-2"></i>Manage Password
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
                <div class="dropdown-divider"></div>
                <ul class="list-unstyled">
                    <li>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault();document.getElementById('logoutFormStudent').submit();">
                            <form action="<?php echo e(route('logout')); ?>" method="post" class="d-none" id="logoutFormStudent"><?php echo csrf_field(); ?></form>
                            <i class="fe fe-power me-2"></i>Sign Out
                        </a>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    <?php else: ?>
        
        <a class="rounded-circle" href="<?php echo e(route('login')); ?>" style="display: inline-block; padding: 10px;">
            <div class="avatar avatar-md avatar-indicators avatar-online">
                <img alt="avatar" src="<?php echo e(asset('frontend/images/avatar/login_png.png')); ?>" class="rounded-circle">
            </div>
        </a>
        
    <?php endif; ?>   
</li>


<?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/components/nav/account.blade.php ENDPATH**/ ?>