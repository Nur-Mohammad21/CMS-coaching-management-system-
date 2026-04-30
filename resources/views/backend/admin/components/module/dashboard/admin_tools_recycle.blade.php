@php

    $canViewOrCreateNewCourse = auth()->user()->can('Course.Create');
    $canViewOrCreateCourseSetup = auth()->user()->can('Course.Details');
    $canViewOrCreateCourseDuplicate = auth()->user()->can('Course.Copy');
    $canViewOrCreateAddEditBookShop = auth()->user()->can('Add.Book') || auth()->user()->can('Edit.Book');

    $canViewOrCreateMakeQuestion =auth()->user()->can('Question.Create');
    
   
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
    $canViewOrContact =
        auth()->user()->can('Contact.List') ||
        auth()->user()->can('Contact.Edit') ||
        auth()->user()->can('Contact.Delete');

    // $canViewOrFaq = auth()->user()->can('Faq.List') || auth()->user()->can('Faq.Create') auth()->user()->can('Faq.Edit') || auth()->user()->can('Faq.Delete');

    $canViewOrFaq =
        auth()->user()->can('Faq.List') ||
        auth()->user()->can('Faq.Create') ||
        auth()->user()->can('Faq.Edit') ||
        auth()->user()->can('Faq.Delete');

    $canViewOrDashboard = auth()->user()->can('Dashboard.View');
    $canViewOrArchivedCourse = auth()->user()->can('Archived.Course');

@endphp






<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <h3 class="header-title d-inline">Admin Tools</h3>
            </div>
            <div class="card-body">
                <div class="row">

                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.recycle.restore') }}">
                                <h4 class="text-center text-white bg-success p-2">Restore Course</h4>
                            </a>
                        </div>
                    @endif
                    
                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        {{-- <a href="{{ route('admin.course-delete') }}">
                            <h4 class="text-center text-white bg-danger p-2">Delete Course</h4>
                        </a> --}}

                        <a onclick="deleteCourseData()"> <h4 class="text-center text-white bg-danger p-2">Delete Permanently </h4> </a>
                        <form action="{{ route('admin.course-delete') }}" id="delete-form" method="get" class="d-none">
                            @method('DELETE')
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>
