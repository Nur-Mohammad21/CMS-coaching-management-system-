<div class="card h-100">
    <div class="card-header p-4">
        <a href="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>">   <img src="<?php echo e(asset($teacher->image) ?? defaultImage()); ?>" class="card-img-top rounded" alt="<?php echo e($teacher->name ?? ''); ?>"> </a>
    </div>

    <div class="card-body">

       <a href="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>">  <span class="h4 font-weight-normal text-gray"><?php echo e($teacher->name ?? "Teacher Name"); ?></span></a>
        <br/>
        <a href="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>"> <span class="h5 font-weight-normal text-gray"><?php echo e($teacher->line2 ?? ''); ?></span> </a>

        
        <div class="mt-2">
            <a href="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>" style="color: black;">
            <div class=""><?php echo e($teacher->line3 ?? ''); ?></div>
            <div class=""><?php echo e($teacher->line4 ?? ''); ?></div>
            <div class=""><?php echo e($teacher->line5 ?? ''); ?></div>
        </a>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <div class="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>">
                <a href="<?php echo e($teacher->fb_page ??''); ?>"><i class="mdi mdi-facebook" style="font-size: 30px;color: #0866FF;"></i></a>
                <a href="<?php echo e($teacher->youtube_channel ?? ''); ?>"><i class="mdi mdi-youtube" style="font-size: 34px;color: #ff0600;"></i></a> &nbsp; &nbsp;&nbsp; &nbsp;
                <a href="<?php echo e(route('frontend.v2.teacher.profile',$teacher->id)); ?>"><i class="mdi mdi-eye" style="font-size: 30px; color: gray;"></i></a>
                

            </div>
            <div class="">
                <a href="<?php echo e(route('frontend.v2.teacher-course',$teacher->id)); ?>" class="btn btn-sm">All Courses</a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/components/instructor/teacher_card.blade.php ENDPATH**/ ?>