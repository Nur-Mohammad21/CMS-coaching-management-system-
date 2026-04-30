<?php if(Auth::user()->type == 'super_admin'): ?>
    <div class="row">
        <div class="col-12">
            <div class="card border shadow">
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title text-white">Web Front Page Dashboard</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.slider.index')); ?>">
                                <h4 class="text-center text-white <?php echo e(Route::is('admin.slider.index') ? 'bg-primary' : 'bg-success'); ?> p-2">Cover Image Slider</h4>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.our-talk')); ?>">
                                <h4
                                    class="text-center text-white <?php echo e(Route::is('admin.our-talk') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                    আমাদের কথা</h4>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.teacher.index')); ?>">
                                <h4
                                    class="text-center text-white <?php echo e(Route::is('admin.teacher.index') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                    Our Course Teacher’s</h4>
                            </a>
                        </div>
                        
                        <div class="col-md-3">
                            <a href="<?php echo e(route('get.all.addmission')); ?>" onclick="">
                                <h4
                                    class="text-center text-white <?php echo e(Route::is('get.all.addmission') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                    Student Admission</h4>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.course.create')); ?>">
                                <h4 class="text-center text-white bg-success p-2">Add New Course</h4>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/components/module/dashboard/front_dashboard.blade.php ENDPATH**/ ?>