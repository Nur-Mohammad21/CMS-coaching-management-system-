@php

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

@endphp











<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <h3 class="header-title d-inline">Admin Tools</h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('admin.slider.index') }}">
                            <h4
                                class="text-center text-white {{ Route::is('admin.slider.index') ? 'bg-primary' : 'bg-success' }} p-2">
                                Cover Image Slider</h4>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('admin.our-talk') }}">
                            <h4
                                class="text-center text-white {{ Route::is('admin.our-talk') ? 'bg-primary' : 'bg-success' }} p-2">
                                আমাদের কথা</h4>
                        </a>
                    </div>
                         <div class="col-md-3">
                            <a href="{{ route('admin.success.details') }}">
                                <h4
                                    class="text-center text-white {{ Route::is('admin.success.details') ? 'bg-primary' : 'bg-success' }} p-2">
                                    আমাদের সফলতার গল্প</h4>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.success.details') }}">
                                <h4
                                    class="text-center text-white {{ Route::is('admin.success.details') ? 'bg-primary' : 'bg-success' }} p-2">
                                    আমাদের সফলতার গল্প</h4>
                            </a>
                        </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.teacher.index') }}">
                            <h4
                                class="text-center text-white {{ Route::is('admin.teacher.index') ? 'bg-primary' : 'bg-success' }} p-2">
                                Our Course Teacher’s</h4>
                        </a>
                    </div>
                    {{-- <div class="col-md-3">
            <a href="{{ route('admin.opinion.index') }}" onclick="">
                <h4 class="text-center text-white {{ Route::is('admin.opinion.*') ? 'bg-primary' : 'bg-success'  }} p-2">Student Opinion</h4>
            </a>
        </div> --}}
                    <div class="col-md-3">
                        <a href="{{ route('get.all.addmission') }}" onclick="">
                            <h4
                                class="text-center text-white {{ Route::is('get.all.addmission') ? 'bg-primary' : 'bg-success' }} p-2">
                                Student Admission</h4>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.course.create') }}">
                            <h4 class="text-center text-white bg-success p-2">Add New Course</h4>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('gallery.index') }}">
                            <h4 class="text-center text-white bg-success p-2">Gallery</h4>
                        </a>
                    </div>


                    @if ($canViewOrCreateCourseSetup)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course-details.create') }}">
                                <h4 class="text-center text-white bg-success p-2">Course Update</h4>
                            </a>
                        </div>
                    @endcan
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">

                            <a onclick="deleteCourseData()">
                                <h4 class="text-center text-white bg-danger p-2"> Delete Course </h4>
                            </a>
                            <form action="{{ route('admin.course.delete.soft') }}" id="delete-form" method="get"
                                class="d-none">
                                @method('DELETE')
                            </form>
                        </div>
                    @endif
            </div>
        </div>











        {{-- 
            <div class="card-body">
                <div class="row">

                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.tag.index') }}">
                                <h4 class="text-center text-white bg-success p-2">Available Tag</h4>
                            </a>
                        </div>
                    @endif


                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.category.index') }}">
                                <h4 class="text-center text-white bg-success p-2">Category</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCreateNewCourse)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course.create') }}">
                                <h4 class="text-center text-white bg-success p-2">Add New Course</h4>
                            </a>
                        </div>
                    @endif


     

                    @if ($canViewOrCreateCourseSetup)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course-details.create') }}">
                                <h4 class="text-center text-white bg-success p-2">Course Setup</h4>
                            </a>
                        </div>
                    @endcan

                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.course-copy') }}">
                                <h4 class="text-center text-white bg-success p-2">Duplicate Course</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCreateAddEditBookShop)
                        <div class="col-md-3">
                            <a href="{{ route('admin.dashboard') }}">
                                <h4 class="text-center text-white bg-warning p-2"> Add / Edit Book Shop</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCreateMakeQuestion)
                        <div class="col-md-3">
                            <a href="{{ route('admin.teacher_exam.teacher-exam.index') }}">
                                <h4 class="text-center text-white bg-warning p-2"> Make Question</h4>
                            </a>
                        </div>
                    @endif
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.exam.exam.index') }}">
                                <h4 class="text-center text-white bg-danger p-2">Exam Dashboard (Super Admin)</h4>
                            </a>
                        </div>
                    @endif
                    
                    @if ($canViewOrCreateEditCourseContent)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course.edit-course') }}">
                                <h4 class="text-center text-white bg-info p-2">Edit Course Content</h4>
                            </a>
                        </div>
                    @endif


                    @if ($canViewOrCreateCoursePreviewCourse)
                        <div class="col-md-3">
                            <a target="_blank" href="{{ route('admin.course.preview-course') }}">
                                <h4 class="text-center text-white bg-info p-2">Preview Course</h4>
                            </a>
                        </div>
                    @endif



                    @if ($canViewOrCreateClassAttendanceDashboard)
                        <div class="col-md-3">
                            <a href="{{ route('admin.class-attendance') }}">
                                <h4 class="text-center text-white bg-dark p-2">Class Attendance Dashboard</h4>
                            </a>
                        </div>
                    @endif


                 


                    @if ($canViewOrCreateCourseResultDashboard)
                        <div class="col-md-3">
                            <a href="{{ route('admin.exam-result.index') }}">
                                <h4 class="text-center text-white bg-dark p-2">Course Result Dashboard</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCreateFreeExamResult)
                        <div class="col-md-3">
                            <a href="{{ route('admin.free-exam-result') }}">
                                <h4 class="text-center text-white bg-dark p-2">Free Exam Result</h4>
                            </a>
                        </div>
                    @endif
                   
                 
                    @if ($canViewOrCreateReplyClassComments)
                        <div class="col-md-3">
                            <a href="{{ route('admin.all-comments') }}">
                                <h4 class="text-center text-white bg-primary p-2">Reply Class Comments</h4>
                            </a>
                        </div>
                    @endif

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.pdf.index') }}">
                            <h4 class="text-center text-white bg-secondary p-2">Pdf Setup</h4>
                        </a>
                    </div>
                    @endif

                    @if ($canViewOrCreateComplainBox)
                        <div class="col-md-3">
                            <a href="{{ route('admin.complain.index') }}">
                                <h4 class="text-center text-white bg-success p-2">Complain Box</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrTransferStudent)
                        <div class="col-md-3">
                            <a href="{{ route('admin.transfer.student') }}">
                                <h4 class="text-center text-white bg-success p-2">Transfer Student</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCommunityPost)
                        <div class="col-md-3">
                            <a href="{{ route('admin.post.index') }}">
                                <h4 class="text-center text-white bg-danger p-2">Community Post</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrDownloadStudentDatabase)
                        <div class="col-md-3">
                            <a href="{{ route('admin.student.index') }}">
                                <h4 class="text-center text-white bg-info p-2">Download Student Database</h4>
                            </a>
                        </div>
                    @endif

                    @if ($canViewOrDownloadStudentDatabase)
                    <div class="col-md-3">
                        <a href="{{ route('admin.allstudent.index') }}">
                            <h4 class="text-center text-white bg-info p-2">Download All Student Database</h4>
                        </a>
                    </div>
                  @endif


                    @if ($canViewOrChangeCourseFee)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course.published') }}">
                                <h4 class="text-center text-white bg-dark p-2">Publish Course</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrChangeCourseFee)
                        <div class="col-md-3">
                            <a href="{{ route('admin.change-course-free') }}">
                                <h4 class="text-center text-white bg-info p-2">Change Course Fee</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrAddStudentManually)
                        <div class="col-md-3">
                            <a href="{{ route('admin.enrole.approve') }}">
                                <h4 class="text-center text-white bg-secondary p-2">Add Student Manually</h4>
                            </a>
                        </div>
                    @endif
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.discount.index') }}">
                                <h4 class="text-center text-white bg-success p-2">Generate Discount Card</h4>
                            </a>
                        </div>
                    @endif


                      @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.coupon.index') }}">
                                <h4 class="text-center text-white bg-danger p-2">All Course Cupon</h4>
                            </a>
                        </div>
                        @endif

                 



                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.course.disable') }}">
                                <h4 class="text-center text-white bg-warning p-2">Disable Course</h4>
                            </a>
                        </div>
                    @endif



              

                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                         

                            <a onclick="deleteCourseData()"> <h4 class="text-center text-white bg-danger p-2"> Delete Course </h4> </a>
                            <form action="{{ route('admin.course.delete.soft') }}" id="delete-form" method="get" class="d-none">
                                @method('DELETE')
                            </form>
                        </div>
                    @endif
                    

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.dashboard.recycle') }}">
                            <h4 class="text-center text-white bg-danger p-2"> Course Recycle Bin</h4>
                        </a>
                    </div>
                @endif


                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.setting.account') }}">
                                <h4 class="text-center text-white bg-dark p-2">Settings</h4>
                            </a>
                        </div>
                    @endif
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.role.index') }}">
                                <h4 class="text-center text-white bg-success p-2">Roles Management</h4>
                            </a>
                        </div>
                    @endif
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.user.index') }}">
                                <h4 class="text-center text-white bg-success p-2">User Management</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrGoToLiveVideoClass)
                        <div class="col-md-3">
                            <a href="{{ route('admin.dashboard') }}">
                                <h4 class="text-center text-white bg-warning p-2"> <i class="mdi mdi-video"></i> Go
                                    To Live Video Class</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrSetLiveTimingWithDate)
                        <div class="col-md-3">
                            <a href="{{ route('admin.dashboard') }}">
                                <h4 class="text-center text-white bg-dark p-2"> Set Live Timing With Date</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrFacebookGroupLive)
                        <div class="col-md-3">
                            <a href="{{ route('admin.fb-private-discussion-group') }}">
                                <h4 class="text-center text-white bg-warning p-2"> <i class="mdi mdi-video"></i>
                                    Facebook Group Live </h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrFBGroupAccessCode)
                        <div class="col-md-3">
                            <a href="{{ route('admin.fb-group-access-code') }}">
                                <h4 class="text-center text-white bg-warning p-2">FB Group Access Code</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrPushNotification)
                        <div class="col-md-3">
                            <a href="{{ route('admin.course-notification') }}">
                                <h4 class="text-center text-white bg-warning p-2"> Push Notification</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrContactMessage)
                        <div class="col-md-3">
                            <a href="{{ route('admin.contact.index') }}">
                                <h4 class="text-center text-white bg-warning p-2">Contact Message</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrFaq)
                        <div class="col-md-3">
                            <a href="{{ route('admin.faq.index') }}">
                                <h4 class="text-center text-white bg-warning p-2">Faq</h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrTutorial)
                        <div class="col-md-3">
                            <a href="{{ route('admin.tutorial.index') }}">
                                <h4 class="text-center text-white bg-warning p-2">Tutiorial</h4>
                            </a>
                        </div>
                    @endif
                    @if (Auth::user()->type == 'super_admin')
                        <div class="col-md-3">
                            <a href="{{ route('admin.dashboard.archive') }}">
                                <h4 class="text-center text-white bg-primary p-2">Archived Course </h4>
                            </a>
                        </div>
                    @endif
                    @if ($canViewOrCourseRating)
                    <div class="col-md-3">
                        <a href="{{ route('admin.rating.index') }}">
                            <h4 class="text-center text-white bg-primary p-2">Course Rating</h4>
                        </a>
                    </div>
                    @endif

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.divice.controll') }}">
                            <h4 class="text-center text-white bg-primary p-2">Student Device Control</h4>
                        </a>
                    </div>
                    @endif


                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.freeclass.index') }}">
                            <h4 class="text-center text-white bg-success p-2">Free Class</h4>
                        </a>
                    </div>
                    @endif

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.newscategory.index') }}">
                            <h4 class="text-center text-white bg-primary p-2">News Room Category</h4>
                        </a>
                    </div>
                    @endif

                    <div class="col-md-3">
                        <a href="{{ route('admin.news.index') }}">
                            <h4 class="text-center text-white bg-secondary p-2">News Room</h4>
                        </a>
                    </div>

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.newsadmin.index') }}">
                            <h4 class="text-center text-white bg-secondary p-2">News Room (Super Admin)</h4>
                        </a>
                    </div>
                    @endif
                    <div class="col-md-3">
                        <a href="{{ route('admin.newsyoutube.index') }}">
                            <h4 class="text-center text-white bg-secondary p-2">News Youtube Video</h4>
                        </a>
                    </div>

                    @if (Auth::user()->type == 'super_admin')
                    <div class="col-md-3">
                        <a href="{{ route('admin.newsyoutubeadmin.index') }}">
                            <h4 class="text-center text-white bg-secondary p-2">News Youtube Video (Super Admin)</h4>
                        </a>
                    </div>
                    @endif

            </div>
        </div> --}}
    </div>
</div>
</div>
