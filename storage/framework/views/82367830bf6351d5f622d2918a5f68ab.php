<?php

    $canViewOrCreateNewCourse = auth()->user()->can('Course.Create');
    $canViewOrCreateCourseSetup = auth()->user()->can('Course.Details');
    $canViewOrCreateCourseDuplicate = auth()->user()->can('Course.Copy');
    $canViewOrCreateAddEditBookShop = auth()->user()->can('Add.Book') || auth()->user()->can('Edit.Book');

    $canViewOrCreateMakeQuestion = auth()->user()->can('Question.Create');

    $canViewOrCreateEditCourseContent =
        auth()->user()->can('Edit.Course') ||
        auth()->user()->can('Add.Edit.Course.Content') ||
        auth()->user()->can('Add.Live.Video') ||
        auth()->user()->can('Add.Chapter') ||
        auth()->user()->can('PDF.Lecture.Notes') ||
        auth()->user()->can('PDF.CQ.Questions') ||
        auth()->user()->can('PDF.CQ.Questions.Solve') ||
        auth()->user()->can('PDF.Questions') ||
        auth()->user()->can('PDF.Questions.Solve') ||
        auth()->user()->can('OMR.Form.Essentials') ||
        auth()->user()->can('Opinion');
    $canViewOrCreateCoursePreviewCourse = auth()->user()->can('Preview.Course');
    $canViewOrCreateClassAttendanceDashboard = auth()->user()->can('Attendance.Dashboard');
    $canViewOrCreateCourseResultDashboard = auth()->user()->can('Course.Result.Dashboard');
    $canViewOrCreateFreeExamResult = auth()->user()->can('Free.Exam.Result.Dashboard');
    $canViewOrCreateReplyClassComments = auth()->user()->can('Reply.Class.Comments');
    $canViewOrCreateComplainBox = auth()->user()->can('Complain.Show');
    $canViewOrTransferStudent = auth()->user()->can('Transfer.Student');

    $canViewOrCommunityPost =
        auth()->user()->can('Post.List') ||
        auth()->user()->can('Post.Show') ||
        auth()->user()->can('Post.Create') ||
        auth()->user()->can('Post.Delete') ||
        auth()->user()->can('Post.Status');
    $canViewOrDownloadStudentDatabase = auth()->user()->can('Download.Student.Database');
    $canViewOrChangeCourseFee = auth()->user()->can('Change.Course.Fee');
    $canViewOrAddStudentManually = auth()->user()->can('Add.Student.Manually');
    $canViewOrGenerateDiscountCard =
        auth()->user()->can('Discount.List') ||
        auth()->user()->can('Discount.Create') ||
        auth()->user()->can('Discount.Edit') ||
        auth()->user()->can('Discount.Show') ||
        auth()->user()->can('Discount.Delete');

    $canViewOrDisableCourse = auth()->user()->can('Disable.Course');
    $canViewOrDeleteCourse = auth()->user()->can('Delete.Course');
    $canViewOrSettings = auth()->user()->can('Settings');
    $canViewOrRoleManagement = auth()->user()->can('Role.Create');
    $canViewOrUserManagement = auth()->user()->can('User.Create');
    $canViewOrGoToLiveVideoClass =
        auth()->user()->can('Live.Go_To_Live') ||
        auth()->user()->can('Live.Set_Live_Timing') ||
        auth()->user()->can('FB_Group_Live') ||
        auth()->user()->can('FB_Group_Access_Code') ||
        auth()->user()->can('Push_Notification');

    $canViewOrSetLiveTimingWithDate = auth()->user()->can('Set.Live.Timing.With.Date');
    $canViewOrFacebookGroupLive = auth()->user()->can('Facebook.Group.Live');
    $canViewOrFBGroupAccessCode = auth()->user()->can('FB.Group.Access.Code');
    $canViewOrPushNotification = auth()->user()->can('Push.Notification');
    $canViewOrContactMessage = auth()->user()->can('Contact.Message');

    // $canViewOrFaq = auth()->user()->can('Faq.List') || auth()->user()->can('Faq.Create') auth()->user()->can('Faq.Edit') || auth()->user()->can('Faq.Delete');

    $canViewOrFaq =
        auth()->user()->can('Faq.List') ||
        auth()->user()->can('Faq.Create') ||
        auth()->user()->can('Faq.Edit') ||
        auth()->user()->can('Faq.Delete');

    $canViewOrTutorial = auth()->user()->can('Tutorial');
    $canViewOrArchivedCourse = auth()->user()->can('Archived.Course');
    $canViewOrCourseRating = auth()->user()->can('Course.Rating');

?>











<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <h3 class="header-title d-inline">Admin Tools</h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="<?php echo e(route('admin.slider.index')); ?>">
                            <h4
                                class="text-center text-white <?php echo e(Route::is('admin.slider.index') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                Cover Image Slider</h4>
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
                            <a href="<?php echo e(route('admin.success.details')); ?>">
                                <h4
                                    class="text-center text-white <?php echo e(Route::is('admin.success.details') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                    আমাদের সফলতার গল্প</h4>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.success.details')); ?>">
                                <h4
                                    class="text-center text-white <?php echo e(Route::is('admin.success.details') ? 'bg-primary' : 'bg-success'); ?> p-2">
                                    আমাদের সফলতার গল্প</h4>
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

                    <div class="col-md-3">
                        <a href="<?php echo e(route('gallery.index')); ?>">
                            <h4 class="text-center text-white bg-success p-2">Gallery</h4>
                        </a>
                    </div>


                    <?php if($canViewOrCreateCourseSetup): ?>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.course-details.create')); ?>">
                                <h4 class="text-center text-white bg-success p-2">Course Update</h4>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if(Auth::user()->type == 'super_admin'): ?>
                        <div class="col-md-3">

                            <a onclick="deleteCourseData()">
                                <h4 class="text-center text-white bg-danger p-2"> Delete Course </h4>
                            </a>
                            <form action="<?php echo e(route('admin.course.delete.soft')); ?>" id="delete-form" method="get"
                                class="d-none">
                                <?php echo method_field('DELETE'); ?>
                            </form>
                        </div>
                    <?php endif; ?>
            </div>
        </div>











        
    </div>
</div>
</div>
<?php /**PATH C:\xampp\htdocs\marinevoyagebd\resources\views/backend/admin/components/module/dashboard/admin_tools.blade.php ENDPATH**/ ?>