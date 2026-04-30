<?php
$user = App\Models\User::with(
'approvedCourses',
'approvedCourses.courseDetails:id,course_id,enrollment_validity',
)->findOrFail(Auth::id());

$deviceLimitation = $user->device_limitation;

$userUsagesdevice = App\Models\UserIp::where('user_id',Auth::id())->count();

$limitationCross = $userUsagesdevice >= $deviceLimitation; 

// $userCourse = User::where('selected_course_id',courseId())->with('approvedCourses', 'approvedCourses.courseDetails:id,course_id,enrollment_validity')->findOrFail(Auth::id());
$userApi = App\Models\UserIp::where('user_id',Auth::id())->where('device_id',request()->cookie('deviceId'))->first();

$userCourse = App\Models\Enrole::where('user_id', $user->id)
->where('course_id', courseId())
->where('status', 'approve')
->get();
?>
<?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if($userCoursePermission->is_suspend == 1): ?>
<small class="text-danger text-center">You are Suspended from this course. Please contact with office.</small>
<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<style>
    @media screen and (max-width: 880px) {
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 100% !important;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .modal-body {
            padding: 0px !important;
        }
    }

</style>

<div class="col-lg-3 col-md-4 col-12 responsive_student_sidebar">
    <!-- Side navbar -->
    <nav class="navbar navbar-expand-md navbar-light shadow-sm mb-4 mb-lg-0 sidenav">
        <!-- Menu -->
        <a class="d-xl-none d-lg-none d-md-none text-inherit fw-bold" href="#">Menu</a>
        <!-- Button -->
        <button class="navbar-toggler d-md-none icon-shape icon-sm rounded bg-primary text-light" type="button" data-bs-toggle="collapse" data-bs-target="#sidenav" aria-controls="sidenav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="fe fe-menu"></span>
        </button>
        <!-- Collapse navbar -->
        <div class="collapse navbar-collapse" id="sidenav">
            <div class="navbar-nav flex-column">
                <span class="navbar-header">Student Menu</span>
                <!-- List -->
                <ul class="list-unstyled ms-n2 mb-4">
                    <!-- Nav item -->
                    <li class="nav-item <?php echo e(Route::is('student.dashboard') ? 'active' : ''); ?>">
                        <a class="nav-link" href="<?php echo e(route('student.dashboard')); ?>">
                            <i class="fe fe-home nav-icon"></i>
                            Dashboard </a>
                    </li>

                   

                    <li class="nav-item <?php echo e(Route::is('student.profile') ? 'active' : ''); ?>">
                        <a class="nav-link" href="<?php echo e(route('student.profile')); ?>">
                            <i class="fe fe-user nav-icon"></i>
                           My Profile</a>
                    </li>

                    <li class="nav-item <?php echo e(Route::is('student.profile.device') ? 'active' : ''); ?>">
                        <a class="nav-link" href="<?php echo e(route('student.profile.device')); ?>">
                            <i class="fe fe-tablet nav-icon"></i>
                           My Device Login </a>
                    </li>

                    <?php if($user->email_verified_at): ?>

                    <li class="nav-item d-flex">
                        <a class="nav-link" id="sendEmailOtp" href="#">
                            <i class="mdi mdi-email nav-icon text-success"></i>
                            Email Verified
                        </a>
                        <a class="nav-link" style="color: green !important;"> <i class="mdi mdi-check-decagram"></i> </a>
                    </li>

                    <?php else: ?>
                    <li class="nav-item d-flex">
                        <a class="nav-link" id="sendEmailOtp" href="<?php echo e(route('student.send.email.otp')); ?>" data-bs-toggle="modal" data-bs-target="#verifyEmail">
                            <i class="mdi mdi-email nav-icon"></i>
                            Verify Email
                        </a>
                        <a class="nav-link" style="color: red !important;"> Unverified</a>
                    </li>
                    <?php endif; ?>

                   
                    <?php if($userApi): ?>
                    <li class="nav-item d-flex">
                        <a class="nav-link" id="" href="#">
                            <i class="mdi mdi-email nav-icon text-success"></i>
                            Device Verified
                        </a>
                        <a class="nav-link" style="color: green !important;"> <i class="mdi mdi-check-decagram"></i> </a>
                    </li>
                    <?php elseif($limitationCross ): ?>
                    <li class="nav-item d-flex">
                        <a class="nav-link" id="" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                            <i class="fe fe-tablet nav-icon"></i>
                            Device Verification
                        </a>
                        
                        <a class="nav-link" style="color: red !important;" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice"> Unverified</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item d-flex">
                        <a class="nav-link" id="" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                            <i class="fe fe-tablet nav-icon"></i>
                            Device Verification
                        </a>
                        
                        <a class="nav-link" style="color: red !important;" data-bs-toggle="modal" data-bs-target="#verifyDevice"> Unverified</a>
                    </li>
                    <?php endif; ?>


                    <li class="nav-item <?php echo e(Route::is('student.courses') ? 'active' : ''); ?>">
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.courses')); ?>">
                            <i class="mdi mdi-book-account-outline nav-icon"></i>
                            My Courses
                        </a>
                        <?php else: ?>
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                            <i class="mdi mdi-book-account-outline nav-icon"></i>
                            My Courses
                        </a>
                        <?php endif; ?>
                    </li>
                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_suspend == 0): ?>
                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$classVideos)): ?>
                    <li class="nav-item <?php echo e(Route::is('student.chapter.*') ? 'active' : ''); ?>">
                         
                     
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.chapter')); ?>">
                            <i class="mdi mdi-play-box nav-icon"></i>
                            View Class Videos</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-play-box nav-icon"></i>
                                View Class Videos</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>

                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-play-box nav-icon"></i>
                                    View Class Videos</a>
        
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                <i class="mdi mdi-play-box nav-icon"></i>
                                View Class Videos</a>
                            <?php endif; ?>



                    </li>
                    <?php endif; ?>
                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$liveVideos)): ?>
                    <li class="nav-item <?php echo e(Route::is('student.live-video') ? 'active' : ''); ?>">
                        
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.live-video')); ?>">
                            <i class="fe fe-video nav-icon"></i>
                            View All Live Videos</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="fe fe-video nav-icon"></i>
                                View All Live Videos</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="fe fe-video nav-icon"></i> 
                                    View All Live Videos</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="fe fe-video nav-icon"></i>
                                    View All Live Videos</a>
                                <?php endif; ?>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <li class="nav-item <?php echo e(Route::is('student.buy-course') ? 'active' : ''); ?>">
                        <a class="nav-link" href="<?php echo e(route('frontend.v2.all-course', 'all')); ?>">
                            <i class="mdi mdi-cart-heart nav-icon"></i>Buy New Courses</a>
                    </li>

                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_post_approval == 0): ?>
                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$communityPost)): ?>
                    <li class="nav-item <?php echo e(Route::is('student.post.*') ? 'active' : ''); ?>">
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.post.index')); ?>">
                            <i class="mdi mdi-pencil-box-multiple nav-icon"></i>Community Post</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-pencil-box-multiple nav-icon"></i>Community Post</a>
                                <?php endif; ?>
                        <?php elseif($limitationCross): ?>
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                            <i class="mdi mdi-pencil-box-multiple nav-icon"></i>Community Post</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                <i class="mdi mdi-pencil-box-multiple nav-icon"></i>Community Post</a>
                            <?php endif; ?>

                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item <?php echo e(Route::is('student.complain.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.complain.index')); ?>">
                            <i class="mdi mdi-comment-plus nav-icon"></i>Complain Box</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-comment-plus nav-icon"></i>Complain Box</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>

                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-comment-plus nav-icon"></i>Complain Box</a>
                        <?php else: ?>
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                            <i class="mdi mdi-comment-plus nav-icon"></i>Complain Box</a>
                        <?php endif; ?>

                    </li>

                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_suspend == 0): ?>
                    <li class="nav-item <?php echo e(Route::is('student.class-comment-notification') ? 'active' : ''); ?>">

                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.class-comment-notification')); ?>">
                            <i class="mdi mdi-chat-question nav-icon"></i>My Class Comments</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-chat-question nav-icon"></i>My Class Comments</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>

                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-chat-question nav-icon"></i>My Class Comments</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-chat-question nav-icon"></i>My Class Comments</a>
                                <?php endif; ?>

                    </li>


                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$examsFeatures)): ?>
                    <li class="nav-item <?php echo e(Route::is('student.exam.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.exam.index')); ?>">
                            <i class="mdi mdi-pencil-box-multiple nav-icon"></i>MCQ Exams</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-pencil-box-multiple nav-icon"></i>MCQ Exams</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-pencil-box-multiple nav-icon"></i>MCQ Exams</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-pencil-box-multiple nav-icon"></i>MCQ Exams</a>
                                <?php endif; ?>

                    </li>
                    <?php endif; ?>

                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$examsFeatures)): ?>
                    <li class="nav-item <?php echo e(Route::is('student.exam.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.discussion.group')); ?>">
                            <i class="mdi mdi-chart-bar nav-icon"></i>Discussion group</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-chart-bar nav-icon"></i>Discussion group</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-chart-bar nav-icon"></i>Discussion group</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-chart-bar nav-icon"></i>Discussion group</a>
                                <?php endif; ?>
                    </li>
                    <?php endif; ?>

                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_suspend == 0): ?>
                    <li class="nav-item">


                        <a data-bs-toggle="collapse" href="#sidebarEcommerce" aria-expanded="false" aria-controls="sidebarEcommerce" class="nav-link">
                            <i class="dripicons-cloud-download"></i>
                            <i class="fe fe-download nav-icon"></i> Download
                            <i class="mdi mdi-arrow-down float-end"></i>
                        </a>


                        <div class="collapse" id="sidebarEcommerce">
                            <ul class="side-nav-second-level">
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$lectureNotes)): ?>
                                <li class="nav-item">
                                   
                                    <?php if($userApi): ?>
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'lecture-notes')); ?>">Lecture
                                        Notes </a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">Lecture
                                            Notes </a>
                                            <?php endif; ?>
                                            <?php elseif($limitationCross): ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">Lecture
                                                Notes </a>
                                            <?php else: ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">Lecture
                                                Notes </a>
                                            <?php endif; ?>
                                </li>
                                <?php endif; ?>
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$cqQuestions)): ?>
                                <li class="nav-item">
                                   
                                    <?php if($userApi): ?>
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'cq-questions')); ?>">CQ
                                        Questions</a>
                                    <?php else: ?>
                                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">CQ
                                        Questions</a>
                                        <?php endif; ?>
                                        <?php elseif($limitationCross): ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">CQ
                                            Questions</a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">CQ
                                            Questions</a>
                                        <?php endif; ?>
                                </li>
                                <?php endif; ?>
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$cqQuestionsSolve)): ?>
                                <li class="nav-item">
                                   
                                    <?php if($userApi): ?>
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'cq-questions-solve')); ?>">CQ
                                        Questions
                                        Solves</a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">CQ
                                            Questions
                                            Solves</a>
                                        <?php endif; ?>
                                        <?php elseif($limitationCross): ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">CQ
                                            Questions
                                            Solves</a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">CQ
                                            Questions
                                            Solves</a>
                                        <?php endif; ?>
                                </li>
                                <?php endif; ?>
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$pdfQuestions)): ?>
                                <li class="nav-item">
                                   
                                      <?php if($userApi): ?>
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'pdf-questions')); ?>">PDF
                                        Questions</a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">PDF
                                            Questions</a>
                                            <?php endif; ?>
                                            <?php elseif($limitationCross): ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">PDF
                                                Questions</a>
                                            <?php else: ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">PDF
                                                Questions</a>
                                            <?php endif; ?>
                                </li>
                                <?php endif; ?>
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$pdfSolve)): ?>
                                <li class="nav-item">
                                   
                                    <?php if($userApi): ?>
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'pdf-questions-solve')); ?>">PDF
                                        Solves</a>
                                        <?php else: ?>
                                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">PDF
                                            Solves</a>
                                            <?php endif; ?>
                                            <?php elseif($limitationCross): ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">PDF
                                                Solves</a>
                                            <?php else: ?>
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">PDF
                                                Solves</a>
                                            <?php endif; ?>
                                </li>
                                <?php endif; ?>
                                <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$omrForm)): ?>
                                <li class="nav-item">
                                    
                                    <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                                    <a class="nav-link" href="<?php echo e(route('student.pdf', 'omr-form-essentials')); ?>">Essentials</a>
                                    <?php else: ?>
                                    <a class="nav-link" href="<?php echo e(route('student.invoice')); ?>">
                                        <i class="mdi mdi-currency-usd nav-icon"></i>Essentials</a>
                                        <?php endif; ?>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <hr />

                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_suspend == 0): ?>
                    <li class="nav-item <?php echo e(Route::is('student.progress.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.progress.index')); ?>">
                            <i class="mdi mdi-progress-download nav-icon"></i>Progress Report</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-progress-download nav-icon"></i>Progress Report</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-progress-download nav-icon"></i>Progress Report</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-progress-download nav-icon"></i>Progress Report</a>
                                <?php endif; ?>
                    </li>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                    <?php $__currentLoopData = $userCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userCoursePermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($userCoursePermission->is_suspend == 0): ?>

                    <?php if(getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$classVideos)): ?>

                    <li class="nav-item <?php echo e(Route::is('student.invoice.*') ? 'active' : ''); ?>">
                      
                       <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) &&  !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.invoice')); ?>">
                            <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                <?php endif; ?>
                            
                    </li>

                    <?php endif; ?>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <li class="nav-item <?php echo e(Route::is('student.tutorial.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="<?php echo e(route('student.tutorial')); ?>">
                            <i class="mdi mdi-youtube nav-icon"></i>Tutorial</a>
                            <?php else: ?> 
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-youtube nav-icon"></i>Tutorial</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                <?php endif; ?>
                    </li>

                    <li class="nav-item <?php echo e(Route::is('student.tutorial.*') ? 'active' : ''); ?>">
                      
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class="mdi mdi-message nav-icon"></i>Contact Us</a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-message nav-icon"></i>Contact Us</a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-message nav-icon"></i>Contact Us</a>
                                <?php else: ?>   
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-message nav-icon"></i>Contact Us</a>
                                <?php endif; ?>

                    </li>


    
                    <li class="nav-item <?php echo e(Route::is('student.tutorial.*') ? 'active' : ''); ?>">
                       
                        <?php if($userApi): ?>
                        <?php if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender)): ?>
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalReview">
                            <i class="mdi mdi-star nav-icon"></i>Leave a Review </a>
                            <?php else: ?>
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
                                <i class="mdi mdi-star nav-icon"></i>Leave a Review </a>
                                <?php endif; ?>
                                <?php elseif($limitationCross): ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
                                    <i class="mdi mdi-star nav-icon"></i>Leave a Review </a>
                                <?php else: ?>
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
                                    <i class="mdi mdi-star nav-icon"></i>Leave a Review </a>
                                <?php endif; ?>
                    </li>


                </ul>
            </div>
        </div>
    </nav>
</div>



<!-- Warning Modal -->



<div class="modal fade" id="phoneWarningModal" tabindex="-1" aria-labelledby="phoneWarningModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="logo modal-title" id="phoneWarningModalLabel">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 80%; margin: auto;">
                </div>
                <h4 class="mt-3 text-danger" style="text-align : justify;">Please go to "Edit Profile" and update all of your information for full access.. </h4>
             
                    <a href="<?php echo e(route('student.profile.edit',$user->id)); ?>" class="btn btn-primary" type="submit">Edit Profile</a>
                
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="ipWarningModal" tabindex="-1" aria-labelledby="ipWarningModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="logo modal-title" id="ipWarningModalLabel">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 80%; margin: auto;">
                </div>
                <h4 class="mt-3 text-danger" style="text-align : justify;">Please go to "Edit Profile" and update all of your information for full access.. </h4>
             
                    <a href="<?php echo e(route('student.profile.edit',$user->id)); ?>" class="btn btn-primary" type="submit">Edit Profile</a>
                
            </div>

        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="verifyEmail" tabindex="-1" aria-labelledby="verifyEmailModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="logo modal-title" id="verifyEmailModal">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 80%; margin: auto;">
                </div>
                <h5 class="mt-3" style="text-align : justify;">Please Check your Email Inbox and copy the OTP. Enter the OTP bellow we sent to you and submit the Verify button. Its very important for your Email Verification. </h5>
                <form id="contactFormTwo" action="<?php echo e(route('student.verify.email.otp')); ?>" method="post" style="">
                    <?php echo csrf_field(); ?>
                    <input type="text" id="otp" name="otp" placeholder="Insert the OTP" required="">
                    
                    <button class="btn btn-primary" type="submit">Verify Email</button>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="verifyDevice" tabindex="-1" aria-labelledby="verifyDeviceModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <div class="logo modal-title" id="verifyDeviceModal">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 60%; margin: auto;">
                </div>
                <p class="text-justify mt-3" style="text-align: justify;">Dear, <span class="fw-bold"> <?php echo e(Auth::user()->name); ?> </span>,  Ensiner App এর Device and Browser ভেরিফিকেশনে আপনাকে স্বাগতম। আপনি আপনার এই প্রোফাইলটি সর্বোচ্চ <span class="fw-bold text-primary"> <?php echo e(Auth::user()->device_limitation); ?> </span> টি ওয়েব-ব্রাউজারে ব্যবহার করতে পারবেন। <?php echo e(Auth::user()->device_limitation); ?> টি ব্রাউজারেই ভেরিফিকেশন হয়ে গেলে আপনি আর কোনভাবেই নতুন ডিভাইস বা নতুন ব্রাউজারে আপনার আইডি ব্যবহার করতে পারবেন না। খুব সতর্কভাবে ওয়েব ব্রাউজার ভেরিফাই করুন । Better Experience এর জন্য <span class="fw-bold"> Google Chrome </span> ওয়েব ব্রাউজার ব্যবহার করুন । 

                    <br /><br /> 
                  <span class="text-danger">Alert: </span>  আপনি যে Web Browser টি Verify করতে চান, তা Verify করার পরে তার History, Cookies বা এই জাতীয় ব্রাউজিং তথ্য কোন অবস্থাতেই Delete করবেন না। Delete করার সাথে সাথেই আপনার Device Unverified হয়ে যাবে। আপনি আর নতুন ডিভাইস অ্যাড করতে পারবেন না। এই জাতীয় ভুল যদি হয়, তবে আমাদের অফিসে সাপোর্ট টিমের সাথে কথা বলে দরখাস্ত জমা দিয়ে নতুন ডিভাইস ভেরিফাই করাতে পারবেন । <br /> <br>


                    আপনাকে অসংখ্য ধন্যবাদ। <br /> <br /> Ensiner এর সাথে আপনার যাত্রা শুভ হোক।.</p>
              
                <form id="aa" class="mt-2" action="<?php echo e(route('student.device.verification')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" id="otp" name="otp" placeholder="Insert the OTP" required="">
                    <input type="hidden" id="device_id" name="device_id">
                    <button class="btn btn-primary" type="submit">Click Here to Verify this Device</button>
                </form>
            </div>

        </div>
    </div>
</div>



<div class="modal fade" id="limiteCrossDevice" tabindex="-1" aria-labelledby="limiteCrossDeviceModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div style="text-align: right !important;">
                
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <div class="logo modal-title" id="limiteCrossDeviceModal">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 60%; margin: auto;">
                </div>
                <div class="logo modal-title" id="limiteCrossDeviceModal">
                    <img class="img-fluid" src="<?php echo e(asset('images/icon/alertlogo.jpg')); ?>" alt="" style="width: 30%; margin: auto;">
                </div>
                <p class="text-justify mt-3" style="text-align: justify;">Dear, <span class="fw-bold"> <?php echo e(Auth::user()->name); ?> </span>,  ইতিমধ্যে আপনি আপনার নিজ আইডি থেকে <span class="fw-bold text-primary"> <?php echo e(Auth::user()->device_limitation); ?> </span>  টি ডিভাইস ব্রাউজার ভেরিফাই করে ফেলেছেন। আপনি নতুন করে কোন ডিভাইস বা ব্রাউজার ভেরিফাই করতে পারবেন না। আপনার ড্যাশবোর্ড থেকে My Device বাটনে ক্লিক করে দেখে নিন আপনার কোন কোন ডিভাইস ব্রাউজার ভেরিফাই করা হয়েছে । আপনি আপনার  বর্তমান আইডি কে ভেরিফাইড ডিভাইস থেকে কোন বাধা বিঘ্ন ছাড়াই ব্যবহার করতে পারবেন। ধন্যবাদ।.</p>
              
                <a href="<?php echo e(route('student.profile.device')); ?>" class="btn btn-primary" type="submit">My Device Login</a>
            </div>

        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" style="z-index: 999;" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="logo modal-title" id="exampleModalLabel">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 80%; margin: auto;">
                </div>
                <h2>We're Here For You</h2>
                <form id="aaaaa" action="<?php echo e(route('frontend.v2.contact-message')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="text" id="first_name" name="first_name" placeholder="Enter Your Full Name" required="">
                    <input type="number" id="phone" name="phone" placeholder="Give us your contact no so we can reach you out." required="">
                    <input type="email" id="email" name="email" placeholder="Email: (Reply will go to this email)" required="">
                    <input type="text" id="topic" name="topic" placeholder="Topic" required="">
                    <textarea id="message" name="message" rows="4" placeholder="Enter Your Message" required=""></textarea>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>

        </div>
    </div>
</div>

<style>
    .star-rating .fa-star {
        color: #ccc;
        cursor: pointer;
    }

    .star-rating .fa-star.checked {
        color: #001aff;
    }

</style>
<?php
$reviewData = App\Models\Review::where('user_id',Auth::id())->where('course_id',stdCourseId())->first();

?>
<!-- Review Modal -->
<div class="modal fade" style="z-index: 999;" id="exampleModalReview" tabindex="-1" aria-labelledby="exampleModalLabelLeaveReview" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div style="text-align: right !important;">
                <button type="button" class="btn-close text-right" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="logo modal-title" id="exampleModalLabelLeaveReview">
                    <img class="img-fluid" src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="width: 40%; margin: auto;">
                </div>
                <h2 class="mt-3">Leave a Review to the course</h2>
                <form id="ghjfgj" action="<?php echo e(route('frontend.v2.submit.course.review')); ?>" method="post" onsubmit="return validateRating()">
                    <?php echo csrf_field(); ?>
                    <textarea id="review" name="review" rows="4" placeholder="Enter Your Message" required=""><?php echo e($reviewData?->review); ?></textarea>
                    <input type="hidden" name="course_id" value="<?php echo e(courseId()); ?>">
                    <div class="star-rating mb-3" style="font-size: 25px;">
                        <span class="fa fa-star" data-index="1"></span>
                        <span class="fa fa-star" data-index="2"></span>
                        <span class="fa fa-star" data-index="3"></span>
                        <span class="fa fa-star" data-index="4"></span>
                        <span class="fa fa-star" data-index="5"></span>
                    </div>
                    <!-- Hidden input to store the selected rating -->
                    <input type="hidden" name="rating" id="rating" value="<?php echo e($reviewData?->rating); ?>" required>
                    <p id="error-message" class="text-center text-danger" style="display: none;">Please select a rating before submitting!</p>
                  
                    <button type="submit" class="btn btn-danger" name="delete" value="1">Delete Review</button>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<script>
    const stars = document.querySelectorAll('.fa-star');
    const ratingInput = document.getElementById('rating');
    const errorMessage = document.getElementById('error-message');
    // Function to highlight stars based on the rating value
    function highlightStars(rating) {

        errorMessage.style.display = 'none'; 
        
        stars.forEach((star, index) => {
            // Add 'checked' class to stars less than the rating
            star.classList.toggle('checked', index < rating);
        });
    }
    // Get the initial rating from the hidden input
    const initialRating = parseInt(ratingInput.value);

    // If there is an initial rating, highlight the corresponding stars
    if (initialRating) {
        highlightStars(initialRating);
    }
    // Add click event listener to each star for selecting a new rating
    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            const newRating = index + 1;
            ratingInput.value = newRating;
            highlightStars(newRating);
        });
    });

   

    function validateRating() {
        if (!ratingInput.value) {
            //   alert('Please select a rating before submitting!');
            errorMessage.style.display = 'block';
            return false; // Prevent form submission
        }

        return true; // Allow form submission if rating is selected
    }

    function deleteReview(event, id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Set a hidden input value to indicate deletion
                const form = document.getElementById('contactForm');
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'delete';
                deleteInput.value = '1';
                form.appendChild(deleteInput);

                form.submit();
            }
        });
    }





// // Send Device ID to Backend
// getDeviceId().then(deviceId => {
//     document.getElementById("device_id").value = deviceId;
// });





</script>
<?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/pages/student/layout/student_sidebar.blade.php ENDPATH**/ ?>