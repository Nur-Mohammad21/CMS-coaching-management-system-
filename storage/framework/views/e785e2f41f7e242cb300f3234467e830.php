<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('style'); ?>
<style>
    .student-dashboard-menu {
        padding-top: 25px;
    }

    .student-dashboard-menu i {
        border: 1px solid #ddd;
        border-radius: 50%;
        padding: 13px;
    }

</style>
<?php $__env->stopSection(); ?>
<?php
$user = App\Models\User::with(
'approvedCourses',
'approvedCourses.courseDetails:id,course_id,enrollment_validity',
)->findOrFail(Auth::id());

$deviceLimitation = $user->device_limitation;

$userUsagesdevice = App\Models\UserIp::where('user_id',Auth::id())->count();

$limitationCross = $userUsagesdevice >= $deviceLimitation; 

// $userCourse = User::where('selected_course_id',courseId())->with('approvedCourses', 'approvedCourses.courseDetails:id,course_id,enrollment_validity')->findOrFail(Auth::id());

$userCourse = App\Models\Enrole::where('user_id', $user->id)
->where('course_id', courseId())->where('status','approve')
->get();
 
$userApi = App\Models\UserIp::where('user_id',Auth::id())->where('device_id',request()->cookie('deviceId'))->first();

?>

<?php $__env->startSection('student_content'); ?>

<div class="row">
    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($userCoursePermission->is_suspend == 0): ?>
    <div class="col-6 col-lg-2 mb-2">
       
        <?php if($userApi): ?>
        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
        <a href="<?php echo e(route('student.chapter')); ?>" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        <?php else: ?>
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        <?php endif; ?>


        <?php elseif($limitationCross): ?>
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        <?php else: ?>
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-lg-2 mb-2">
       
        <?php if($userApi): ?>
        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
        <a href="<?php echo e(route('frontend.v2.all-course','all')); ?>" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        <?php endif; ?>
        <?php elseif($limitationCross): ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        <?php endif; ?>
    </div>
    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($userCoursePermission->is_post_approval == 0): ?>
    <div class="col-6 col-lg-2 mb-2">
      
       <?php if($userApi): ?>
        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
        <a href="<?php echo e(route('student.post.index')); ?>" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        <?php endif; ?>
        <?php elseif($limitationCross): ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-lg-2 mb-2">
       
        <?php if($userApi): ?>
        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
        <a href="<?php echo e(route('student.complain.index')); ?>" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        <?php endif; ?>
        <?php elseif($limitationCross): ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        <?php endif; ?>
    </div>
    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <?php if($userCoursePermission->is_suspend == 0): ?>
    <div class="col-6 col-lg-2 mb-2">
       
        <?php if($userApi): ?>
        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
        <a href="<?php echo e(route('student.exam.index')); ?>" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        <?php endif; ?>
        <?php elseif($limitationCross): ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        <?php else: ?>
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        <?php endif; ?>
    </div>

    <div class="col-6 col-lg-2 mb-2">
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p>
                <i class="fe fe-bar-chart"></i>
            </p>
            <p><span>Discussion <br />group</span></p>
        </a>
    </div>
    <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="row mt-5">
    <?php $__currentLoopData = $user->approvedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrole): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


    <?php if($enrole->status == 'published'): ?>
    <div class="col-lg-4 col-md-4 col-12">
        <div class="card  mb-4 card-hover">
            <a <?php if($enrole->pivot->is_suspend): ?>
                onclick="sespendMessage()"
                <?php else: ?>
                <?php if($enrole->deactive): ?>
                onclick="alertMessage()"
                <?php else: ?>

                <?php if($user->selected_course_id == $enrole->id): ?>
                onclick="changeSelectedCourse(<?php echo e($enrole->id); ?>)"
                <?php else: ?>
               onclick="changeCourse(<?php echo e($enrole->id); ?>)"
                <?php endif; ?>

                <?php endif; ?>
                <?php endif; ?>
                class="card-img-top">
                <?php if($enrole->image): ?>
                <img src="<?php echo e(asset($enrole->image)); ?>" alt="course" class="card-img-top rounded-top-md">
                <?php else: ?>
                <img src="<?php echo e(asset(config('filesystems.noimage'))); ?>" alt="">
                <?php endif; ?>
            </a>
            <form action="<?php echo e(route('student.change-course',$enrole->id)); ?>" id="changeCourse-<?php echo e($enrole->id); ?>" method="post"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
            <!-- Card body -->
            <div class="card-body">
                <h3 class="h4 mb-2 text-truncate-line-2 "><a <?php if($enrole->pivot->is_suspend): ?>
                        onclick="sespendMessage()"
                        <?php else: ?>
                        <?php if($enrole->deactive): ?>
                        onclick="alertMessage()"
                        <?php else: ?>
                        <?php if($user->selected_course_id == $enrole->id): ?>
                        onclick="changeSelectedCourse(<?php echo e($enrole->id); ?>)"
                        <?php else: ?>
                        onclick="changeCourse(<?php echo e($enrole->id); ?>)"
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php endif; ?> class="text-inherit"><?php echo e(Str::limit($enrole->title,40) ?? ''); ?></a>
                </h3>
                <!-- List inline -->

                <ul class="mb-3  list-inline">
                    
                    সাবস্ক্রিপশন এর মেয়াদঃ <?php echo e($enrole->course_duration); ?>

                </ul>
                <div class="lh-1">
                    <span>
                        
                        <span style="font-size: 18px;" class="fw-bolder text-primary">You have enrolled in this course.</span>
                    </span>
                </div>
            </div>
            <!-- Card footer -->
            <?php if($user->selected_course_id == $enrole->id): ?>
            <div class="card-footer">
                <div class="row align-items-center g-0 text-success">
                    <div class="col-auto">
                        <a href="#" class="">
                            <i class="mdi mdi-check-circle mdi-18px"></i>
                        </a>
                        This Course is Selected Now.
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>


<script>
    function changeCourse(id) {
        Swal.fire({
            title: 'Are you sure?'
            , text: "Do you want to switch to this course ?"
            , icon: 'warning'
            , showCancelButton: true
            , confirmButtonColor: '#3085d6'
            , cancelButtonColor: '#d33'
            , confirmButtonText: 'Yes, Change It!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('changeCourse-' + id).submit();
            }
        })
    }


    function changeSelectedCourse(id) {
    Swal.fire({
        title: 'You have already selected this course',
        icon: 'warning',
        showCancelButton: true,
        showConfirmButton: false,
        cancelButtonColor: '#d33',
        cancelButtonText: 'Close'
    });
}


    function alertMessage() {
        Swal.fire({
            title: 'Sorry!'
            , text: "You course is date expired. contact administrator!"
            , icon: 'warning'
        , })
    }

    function sespendMessage() {
        Swal.fire({
            title: 'Sorry!'
            , text: "You are suspended from this course for some days. Please contact with administrator! "
            , icon: 'warning'
        , })
    }

    function copyLink() {
        const url = document.getElementById('copyLink').value;
        navigator.clipboard.writeText(url);
        alert("Shear Link Copid")
    }





    $(document).on('click', '#sendEmailOtp', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
       
        $.ajax({
            url: url
            , type: 'get'
            , success: function(data) {
                toastr.error(data)
                office__table.ajax.reload();
            }
            , error: function(err) {
                toastr.error(err.responseJSON)
                office__table.ajax.reload();
            }
        });

    })

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.pages.student.layout.student_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/pages/student/dashboard/approve_dashboard.blade.php ENDPATH**/ ?>