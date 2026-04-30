<?php

use App\Http\Controllers\Backend\AllStudentController;
use App\Http\Controllers\Backend\BusinessSettingController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ChapterExamController;
use App\Http\Controllers\Backend\CommentController;
use App\Http\Controllers\Backend\ComplainController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\CourierController;
use App\Http\Controllers\Backend\CourierExcelController;
use App\Http\Controllers\Backend\CourseChapterController;
use App\Http\Controllers\Backend\CourseController;
use App\Http\Controllers\Backend\CourseDetailsController;
use App\Http\Controllers\Backend\CourseFetureController;
use App\Http\Controllers\Backend\CourseOpinionController;
use App\Http\Controllers\Backend\CourseRatingController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\DeviceController;
use App\Http\Controllers\Backend\DiscountController;
use App\Http\Controllers\Backend\EnrolmentController;
use App\Http\Controllers\Backend\ExamController;
use App\Http\Controllers\Backend\ExamQuestionController;
use App\Http\Controllers\Backend\ExamResultController;
use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\FreeClassController;
use App\Http\Controllers\Backend\LiveVideoController;
use App\Http\Controllers\Backend\LiveVideosController;
use App\Http\Controllers\Backend\NewsCategoryrController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\NewsYoutubeController;
use App\Http\Controllers\Backend\NewsYoutubeSuperAdminController;
use App\Http\Controllers\Backend\OpinionController;
use App\Http\Controllers\Backend\PdfController;
use App\Http\Controllers\Backend\PdfsController;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\StudentAdmissionController;
use App\Http\Controllers\Backend\StudentController;
use App\Http\Controllers\Backend\SuperAdminNewsController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\TeacherExamController;
use App\Http\Controllers\Backend\TeacherExamQuestionController;
use App\Http\Controllers\Backend\TeacherController;
use App\Http\Controllers\Backend\SuccessDetailsController;  
use App\Http\Controllers\Backend\TransferController;
use App\Http\Controllers\Backend\TutorialController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\VideoCommentController;
use App\Http\Controllers\Backend\VideoController;
use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VideoComment;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/archive', [DashboardController::class, 'dashboardArchive'])->name('dashboard.archive');

    Route::get('/dashboard/recycle', [DashboardController::class, 'dashboardrRecycle'])->name('dashboard.recycle');

    Route::resource('/slider', SliderController::class);
    Route::resource('/teacher', TeacherController::class);
    Route::get('/our-talk', [DashboardController::class, 'ourTalk'])->name('our-talk');
    // Route::get('success', SuccessDetailsController::class);
    // Route::get('/success', [SuccessDetailsController::class, 'create'])->name('success.details');
    Route::get('/success', [SuccessDetailsController::class, 'index'])->name('success.index');
    Route::get('/success/create', [SuccessDetailsController::class, 'create'])->name('success.details');
    Route::post('/store', [SuccessDetailsController::class, 'store'])->name('success.store');
    Route::get('/edit/{id}', [SuccessDetailsController::class, 'edit'])->name('success.edit');
    Route::post('/update/{id}', [SuccessDetailsController::class, 'update'])->name('success.update');
    Route::delete('/delete/{id}', [SuccessDetailsController::class, 'destroy'])->name('success.destroy');
    Route::post('/success', [SuccessDetailsController::class, 'store'])->name('success.store');
    Route::resource('/opinion', OpinionController::class);

    Route::view('/form', 'backend.admin.pages.form.form')->name('form');
    Route::post('/form-submit', [DashboardController::class, 'formSubmit'])->name('form-submit');

    //Category
    Route::resource('/tag', TagController::class);

    Route::resource('/category', CategoryController::class);
    //COURSE
    Route::resource('/course', CourseController::class);

    Route::get('/course/courseselect/{id}', [CourseController::class, 'courseCourseselect'])->name('course.courseselect');


    Route::resource('/courier', CourierController::class);


    Route::get('/excel/download', [CourierExcelController::class, 'index'])->name('download.courier.excel');

    Route::get('/generate/excel/student', [CourierExcelController::class, 'generateexcelStudent'])->name('generate.excel.student');


    Route::get('/generate/all/student', [CourierController::class, 'generateAllStudent'])->name('generate.all.student');
    Route::get('/generate/specific/student', [CourierController::class, 'generateSpecificStudent'])->name('generate.specific.student');



    Route::resource('/rating', CourseRatingController::class);
    Route::get('/divice/controll', [DeviceController::class, 'diviceControll'])->name('divice.controll');
    Route::post('/divice/delete', [DeviceController::class, 'diviceDelete'])->name('divice.delete');

    Route::get('check/divice/email', [DeviceController::class, 'checkDiviceEmail'])->name('check.divice.email');

    Route::post('add/divice/limit', [DeviceController::class, 'addDiviceLimit'])->name('add.divice.limit');

    Route::post('/rating/courseselect', [CourseRatingController::class, 'courseSelect'])->name('course.select');

    Route::get('/rating/active/{id}', [CourseRatingController::class, 'ratingActive'])->name('rating.active');

    Route::resource('/contact', ContactController::class);
    Route::get('/span/message', [ContactController::class, 'spanStudentMessage'])->name('span.student.message');
    Route::post('delete/span/message', [ContactController::class, 'deleteSpanStudentMessage'])->name('delete.span.student.message');

    Route::delete('/messages/bulk-delete', [ContactController::class, 'bulkDelete'])->name('messages.bulkDelete');

    Route::get('/reply/student/message', [CommentController::class, 'replyStudentMessage'])->name('reply.student.message');

    Route::post('/send/mail/student', [ContactController::class, 'sendMail'])->name('send.mail.student');

    Route::resource('/faq', FaqController::class);
    Route::post('/save/pdf', [PdfController::class, 'savePdf'])->name('save.pdf');
    //Comments Video
    Route::get('/all-comments', [CommentController::class, 'allComments'])->name('all-comments');
    Route::post('/video-comment-store', [CommentController::class, 'videoCommentStore'])->name('video-comment-store');
    Route::post('/video-reply-store', [CommentController::class, 'videoReplyStore'])->name('video-reply-store');
    Route::get('/single-video-comment/{id}', [CommentController::class, 'singleVideoComment'])->name('single-video-comment');
    Route::get('/video-comment-delete/{id}', [CommentController::class, 'videoCommentDelete'])->name('video-comment-delete');
    Route::get('/remove-all-comment/{id}', [CommentController::class, 'removeAllComment'])->name('remove-all-comment');

    Route::get('/video-comment-load-video', [CommentController::class, 'videoCommentLoadVideo'])->name('video-comment.load.video');

    // Admin Cnitroll Video Ajaz Start
    Route::get('/video-comments/refresh', [VideoCommentController::class, 'videoCommentRefresh'])->name('video.comments.refresh');
    Route::post('/video-comments/store', [VideoCommentController::class, 'videoCommentStore'])->name('video.comments.store');
    Route::post('/video-comments/update', [VideoCommentController::class, 'videoCommentUpdate'])->name('video.comments.update');

    Route::get('/video-comments/delete/{commentId}/{videoId}', [VideoCommentController::class, 'videoCommentDelete'])->name('video.comments.delete');

    // Admin Cnitroll Video Ajaz End 

    //Post Section Start 
    Route::resource('/post', PostController::class);
    //Comments Post
    Route::post('/post-comment-store', [CommentController::class, 'postCommentStore'])->name('post-comment-store');

    Route::post('/post-replay-store', [CommentController::class, 'postCommentReplayStore'])->name('post-replay-store');

    Route::resource('/pdf', PdfController::class);
    Route::get('/main/pdf/delete/{id}', [PdfController::class, 'mainPdfDelete'])->name('pdf.delete.main.pdf');

    Route::post('/update/pdf', [PdfController::class, 'updatePdf'])->name('pdf.updatepdf');

    Route::post('/pdf/update', [PdfController::class, 'pdfUpdate'])->name('pdf.pdfupdate');

    Route::get('/edit-course', [CourseController::class, 'editCourse'])->name('course.edit-course');
    Route::get('/all-pdf/{type}', [PdfController::class, 'lectureNotes'])->name('pdf.all-pdf');
    Route::get('/pdf-create/{type}', [PdfController::class, 'pdfCreate'])->name('pdf.pdf-create');
    Route::post('/pdf-store', [PdfController::class, 'pdfStore'])->name('pdf.pdf-store');
    Route::get('/edit/pdf/{id}', [PdfController::class, 'editPdf'])->name('edit.pdf');




    Route::group(['middleware' => 'course_id'], function () {
        //Preview Course
        Route::get('/preview-course', [CourseController::class, 'previewCourse'])->name('course.preview-course');

        //Course Published & Disable
        Route::get('/published', [CourseController::class, 'published'])->name('course.published');
        Route::get('/disable', [CourseController::class, 'disable'])->name('course.disable');
        Route::get('/enable', [CourseController::class, 'enable'])->name('course.enable');
        Route::resource('course-details', CourseDetailsController::class);

        //Change Course Free
        Route::get('/change-course-free', [CourseDetailsController::class, 'changeCourseFree'])->name('change-course-free');
        Route::post('/update-course-free', [CourseDetailsController::class, 'updateCourseFree'])->name('update-course-free');
        Route::get('/create-by-course/{id}', [CourseDetailsController::class, 'createByCourse'])->name('create-by-course');

        //Chapters 
        Route::resource('/chapters', CourseChapterController::class);



        Route::resource('/freeclass', FreeClassController::class);
        Route::get('/freeclass/video/{id}', [FreeClassController::class, 'freeclassVideo'])->name('freeclass.video');
        Route::get('/freevideo/create/{id}', [FreeClassController::class, 'freeVideoCreate'])->name('free.video.create');
        Route::get('/freevideo/edit/{id}', [FreeClassController::class, 'freeVideoEdit'])->name('free.video.edit');
        Route::post('/freevideo/delete/{id}', [FreeClassController::class, 'freeVideoDelete'])->name('free.video.delete');
        Route::post('/freevideo/store', [FreeClassController::class, 'freeVideoStore'])->name('free.video.store');
        Route::post('/freevideo/update', [FreeClassController::class, 'freeVideoUpdate'])->name('free.video.update');

        //Video
        Route::resource('/video', VideoController::class);
        Route::get('/video-index/{id}', [VideoController::class, 'videoIndex'])->name('video-index');
        Route::get('/video-create/{id}', [VideoController::class, 'videoCreate'])->name('video-create');
        Route::get('/video-edit/{id}/{chapter_id?}', [VideoController::class, 'videoEdit'])->name('video-edit');
        Route::get('/video-show/{id}/{chapter_id?}', [VideoController::class, 'videoShow'])->name('video-show');

        Route::get('/admin/video/show/ajax', [FreeClassController::class, 'adminVideoShowAjax'])->name('video.show.ajax');

        //Live Video
        Route::resource('/live-video', LiveVideoController::class);

        //Chaptar Exam
        Route::get('/chapter-exam/{id}', [ChapterExamController::class, 'chapterExamIndex'])->name('chapter-exam-index');
        Route::get('/chapter-exam/create/{id}', [ChapterExamController::class, 'chapterExamCreate'])->name('chapter-exam-create');
        Route::post('/chapter-exam/store', [ChapterExamController::class, 'chapterExamStore'])->name('chapter-exam-store');
        Route::get('/chapter-exam/edit/{id}/{chapter_id?}', [ChapterExamController::class, 'chapterExamEdit'])->name('chapter-exam-edit');
        Route::get('/chapter-exam/show/{id}/{chapter_id?}', [ChapterExamController::class, 'chapterExamShow'])->name('chapter-exam-show');
        Route::put('/chapter-exam/update/{id}', [ChapterExamController::class, 'chapterExamUpdate'])->name('chapter-exam-update');
        Route::delete('/chapter-exam/delete/{id}', [ChapterExamController::class, 'chapterExamDelete'])->name('chapter-exam-delete');
        Route::get('/free-exam-result', [ChapterExamController::class, 'freeExamResult'])->name('free-exam-result');
        Route::get('/chapter-exam/create/admin/exam/link/check', [ChapterExamController::class, 'examLinkCheck'])->name('exam-link-check');
        Route::get('/chapter-exam/create/admin/exam/link/check/edit', [ChapterExamController::class, 'examLinkEditCheck'])->name('exam-link-check-edit');
        Route::get('/chapter-exam/create/admin/exam/link/check/loop', [ChapterExamController::class, 'examLinkCheckLoop'])->name('exam-link-check-loop');

        //Course Copy
        Route::get('/course-copy', [CourseController::class, 'courseCopy'])->name('course-copy');
        //Delete All Course Content
        Route::get('/course-delete', [CourseController::class, 'courseDelete'])->name('course-delete');
        Route::get('/course-delete-soft', [CourseController::class, 'courseDeleteSoft'])->name('course.delete.soft');

        Route::get('/recycle-restore', [CourseController::class, 'recycleRestore'])->name('recycle.restore');

        //FB Private Discussion Group
        Route::get('/fb-private-discussion-group', [CourseDetailsController::class, 'fbPrivateDiscussionGroup'])->name('fb-private-discussion-group');

        //Edit Course Tags


        Route::get('/pdf-create/admin/pdf/link/check/edit', [PdfController::class, 'pdfLinkEditCheck']);
        Route::get('/pdf-create/admin/pdf/link/check/loop', [PdfController::class, 'pdfLinkCheckLoop']);

        Route::get('/edit/pdf/admin/pdf/link/check/edit', [PdfController::class, 'pdfLinkEditCheckEdit']);

        //Complain 
        Route::resource('/complain', ComplainController::class);
        Route::get('/complain-comment-refresh', [ComplainController::class, 'complainCommentRefresh'])->name('complain.comment.refresh');


        Route::post('/comnent-replay-update', [ComplainController::class, 'commentReplayUpdate'])->name('comment-replay-update');
        Route::get('/complain/delete/{complainId}/{videoId}', [ComplainController::class, 'complainCommentDelete'])->name('complain.comments.delete');

        Route::post('/complain-replay-update', [ComplainController::class, 'complainReplayUpdate'])->name('complain-replay-update');
        Route::get('/comments/delete/{complainId}/{videoId}', [ComplainController::class, 'commentsCommentDelete'])->name('comments.comments.delete');


        Route::get('/complain/delete/{id}', [ComplainController::class, 'complanDelete'])->name('complain.delete');

        Route::post('/complain/profile-edit/file/up', [ComplainController::class, 'fileUpload']);

        Route::post('/complain-comment-store', [CommentController::class, 'complainCommentStore'])->name('complain-comment-store');
        Route::post('/complain-replay-store', [CommentController::class, 'complainReplayStore'])->name('complain-replay-store');
        Route::get('/course-complain/{id}', [ComplainController::class, 'courseComplain'])->name('single-course-complain');

        Route::resource('/student', StudentController::class);
        Route::resource('/allstudent', AllStudentController::class);


        Route::get('/database-download', [StudentController::class, 'databaseDownload'])->name('student.database-download');

        //Video Comment
        Route::resource('/video-comment', VideoComment::class);
        Route::post('/video-comment-replay', [VideoComment::class, 'videoCommentStoreReplay'])->name('video-comment.store-replay');

        //Course Discount Card
        Route::resource('/discount', DiscountController::class);

        Route::resource('/coupon', CouponController::class);

        //Transfer Student
        Route::group(['prefix' => 'transfer', 'as' => 'transfer.'], function () {
            Route::get('/student', [TransferController::class, 'transferStudent'])->name('student');
            Route::get('/remove/{id}', [TransferController::class, 'remove'])->name('remove');
            Route::post('/suspend', [TransferController::class, 'suspend'])->name('suspend');
            Route::post('/community-post', [TransferController::class, 'communityPost'])->name('community-post');
            Route::get('/transfer/{id}', [TransferController::class, 'transfer'])->name('transfer');
            Route::post('/transfer-store', [TransferController::class, 'transferStore'])->name('transfer-store');
            Route::get('/profile/{id}', [TransferController::class, 'profile'])->name('profile');
            Route::get('/email/{id}', [TransferController::class, 'email'])->name('email');
            Route::post('/send-email', [TransferController::class, 'sendEmail'])->name('send-email');
            Route::get('/admin.transfer.notification/{id}', [TransferController::class, 'notification'])->name('notification');
            Route::post('/send-notification', [TransferController::class, 'sendNotification'])->name('send-notification');
        });

        //Course Notification
        Route::get('/course-notification', [TransferController::class, 'courseNotification'])->name('course-notification');
        Route::post('/course-notification', [TransferController::class, 'courseNotificationSend']);

        //Add Edit Course Content
        Route::resource('/course-feture', CourseFetureController::class);

        //Exam Result
        Route::resource('/exam-result', ExamResultController::class);

        //Class Attendance
        Route::get('/class-attendance', [StudentController::class, 'classAttendance'])->name('class-attendance');
        Route::get('/progress-report-view/{id}', [StudentController::class, 'progressReportView'])->name('progress-report-view');
        Route::get('/progress-report-download/{id}', [StudentController::class, 'progressReportDwonload'])->name('progress-report-download');

        //Course Opinion
        Route::resource('/course-opinion', CourseOpinionController::class);
    });

    //Facebook Group Access Code
    Route::get('/fb-group-access-code', [StudentController::class, 'fbGroupAccessCode'])->name('fb-group-access-code');
    Route::get('/course-fb-group-code/{id}', [StudentController::class, 'courseFbGroupAccessCode'])->name('course-fb-group-code');
    Route::delete('/fb-group-access-code/delete/{id}', [StudentController::class, 'fbGroupAccessCodeDelete'])->name('fb-group-access-code.delete');

    //Enrol Course
    Route::get('/enrole', [EnrolmentController::class, 'enrole'])->name('enrole.approve');
    Route::get('/enrole-approve/{id}', [EnrolmentController::class, 'enroleApprove'])->name('enrole-approve');
    Route::get('/restore/{id}', [EnrolmentController::class, 'enroleRestore'])->name('enrole-restore');

    Route::get('/recycle/bin', [EnrolmentController::class, 'recycleBin'])->name('recycle.bin');
    Route::get('/recycle/bin/restore/{id}', [EnrolmentController::class, 'recycleBinRestore'])->name('recycle.bin.restore');
    Route::get('/recycle/bin/delete/{id}', [EnrolmentController::class, 'recycleBinDelete'])->name('recycle.bin.delete');
    Route::get('/enrole-decline/{id}', [EnrolmentController::class, 'enroleDecline'])->name('enrole-decline');

    Route::delete('/messages/enrole-delete', [EnrolmentController::class, 'enroleDelete'])->name('enrole.bulkDelete');

    //All User
    Route::resource('/user', UserController::class);

    //Role Management
    Route::resource('/role', RoleController::class);

    //Tutorial
    Route::resource('/tutorial', TutorialController::class);

    //Make question by teacher
    Route::group(['prefix' => 'teacher-exam', 'as' => 'teacher_exam.'], function () {
        Route::resource('teacher-exam', TeacherExamController::class);
        Route::get('teacher-exam-publish/{id}', [TeacherExamController::class, 'publish'])->name('publish');

        //Question Management
        Route::get('/exam-question/{id}', [TeacherExamQuestionController::class, 'questionIndex'])->name('question-index');
        Route::get('/create-question/{id}', [TeacherExamQuestionController::class, 'createQuestion'])->name('question-create');
        Route::post('/store-questions/{id}', [TeacherExamQuestionController::class, 'storeQuestion'])->name('question-store');
        Route::get('/edit-questions/{id}/{questionId}', [TeacherExamQuestionController::class, 'editQuestion'])->name('question-edit');
        Route::put('/update-questions/{id}/{questionId}', [TeacherExamQuestionController::class, 'updateQuestion'])->name('question-update');
        Route::delete('/delete-questions/{id}', [TeacherExamQuestionController::class, 'deleteQuestion'])->name('question-delete');
    });

    //Exam Management
    Route::group(['prefix' => 'exam', 'as' => 'exam.'], function () {
        Route::resource('exam', ExamController::class);

        //Question Management
        Route::get('/exam-question/{id}', [ExamQuestionController::class, 'questionIndex'])->name('question-index');
        Route::get('/create-question/{id}', [ExamQuestionController::class, 'createQuestion'])->name('question-create');


        Route::post('/store-questions/{id}', [ExamQuestionController::class, 'storeQuestion'])->name('question-store');
        Route::get('/edit-questions/{id}/{questionId}', [ExamQuestionController::class, 'editQuestion'])->name('question-edit');
        Route::put('/update-questions/{id}/{questionId}', [ExamQuestionController::class, 'updateQuestion'])->name('question-update');
        Route::delete('/delete-questions/{id}', [ExamQuestionController::class, 'deleteQuestion'])->name('question-delete');

        Route::post('/update-question/final', [ExamQuestionController::class, 'updateQuestionFinal'])->name('question-update-final');
    });

    //All Settings
    Route::get('/setting-index', [BusinessSettingController::class, 'index'])->name('setting.index');
    Route::get('/account', [BusinessSettingController::class, 'account'])->name('setting.account');
    Route::post('/change-email', [BusinessSettingController::class, 'changeEmail'])->name('setting.change-email');
    Route::post('/change-password', [BusinessSettingController::class, 'changePassword'])->name('setting.change-password');
    Route::get('/setting-basic', [BusinessSettingController::class, 'basicSetting'])->name('setting.basic');
    Route::get('/profile', [BusinessSettingController::class, 'profile'])->name('setting.profile');
    Route::get('/profile-edit/{id}', [BusinessSettingController::class, 'profileEdit'])->name('setting.profile.edit');
    Route::post('/profile-update/{id}', [BusinessSettingController::class, 'profileUpdate'])->name('setting.profile.update');

    //Footer Setting
    Route::get('/footer-info', [BusinessSettingController::class, 'footerInfo'])->name('setting.footer-info');
    Route::get('/our-services', [BusinessSettingController::class, 'ourServices'])->name('setting.our-services');
    Route::get('/refund-policy', [BusinessSettingController::class, 'refundPolicy'])->name('setting.refund-policy');
    Route::get('/privacy-policy', [BusinessSettingController::class, 'privacyPolicy'])->name('setting.privacy-policy');
    Route::get('/rules', [BusinessSettingController::class, 'rules'])->name('setting.rules');
    Route::get('/community', [BusinessSettingController::class, 'community'])->name('setting.community');
    Route::get('/how-to-buy', [BusinessSettingController::class, 'howToBuy'])->name('setting.how-to-buy');
    Route::get('/service-info', [BusinessSettingController::class, 'serviceInfo'])->name('setting.service-info');
    Route::get('/disclaimer', [BusinessSettingController::class, 'disclaimer'])->name('setting.disclaimer');
    Route::get('/notice-board', [BusinessSettingController::class, 'noticeBoard'])->name('setting.notice-board');
    Route::get('/join-as-teacher', [BusinessSettingController::class, 'joinAsTeacher'])->name('setting.join-as-teacher');
    Route::get('/carrier', [BusinessSettingController::class, 'carrier'])->name('setting.carrier');
    Route::get('/drop-cv', [BusinessSettingController::class, 'dropCv'])->name('setting.drop-cv');
    Route::get('/invoice-content', [BusinessSettingController::class, 'invoiceContent'])->name('setting.invoice-content');
    Route::get('/manual-payment', [BusinessSettingController::class, 'manualPayment'])->name('setting.manual-payment');

    //Setting Start
    Route::group(['prefix' => 'setting', 'as' => 'setting.'], function () {
        Route::post('/update', [BusinessSettingController::class, 'update'])->name('update');
        Route::post('/web-controls', [BusinessSettingController::class, 'webControls'])->name('web-controls');
        Route::post('/edit-course', [BusinessSettingController::class, 'editCourse'])->name('edit-course');
    });


    // NewsRoom Category Start 

    Route::resource('/newscategory', NewsCategoryrController::class);
    // NewsRoom Category End 

    // News Start
    Route::resource('/news', NewsController::class);
    Route::resource('/newsadmin', SuperAdminNewsController::class);

    Route::post('/set-course-id', [DashboardController::class, 'setCourseId'])->name('set-course-id');

    Route::resource('/newsyoutube', NewsYoutubeController::class);
    Route::resource('/newsyoutubeadmin', NewsYoutubeSuperAdminController::class);


    Route::get('/published/news/{id}', [SuperAdminNewsController::class, 'publishedNews'])->name('published.news');
    Route::get('/un/published/news/{id}', [SuperAdminNewsController::class, 'unpublishedNews'])->name('unpublished.news');

    // News End 

});

//admission infromation
Route::get('/student-admission', [StudentAdmissionController::class, 'getStudentAdmission'])->name('get.all.addmission');
// Route::post('/admission/approve/{id}', [StudentAdmissionController::class, 'approve'])->name('admission.approve');


//Ajax
Route::post('/set-course-id', [DashboardController::class, 'setCourseId'])->name('set-course-id');
Route::post('/set-chapter-id', [CourseChapterController::class, 'setChapterId'])->name('set-chapter-id');
Route::post('/editor-image-upload', [DashboardController::class, 'editorImageUpload'])->name('editor.image.upload');
Route::get('/exam-link/{id}', [ExamController::class, 'publishLink'])->name('exam-publishlink');



Route::get('/admission-back', [AdmissionController::class, 'showBack'])->name('showBack.admission');
Route::post('/admission-create' , [AdmissionController::class, 'store'])->name('store.admission');
// Approve Admission
Route::get('/admission/{id}/approve', [AdmissionController::class, 'approve'])->name('admission.approve');

// Reject Admission
Route::get('/admission/{id}/reject', [AdmissionController::class, 'reject'])->name('admission.reject');

// View Payment Transaction
Route::get('/admission/{id}/transaction', [AdmissionController::class, 'viewTransaction'])->name('admission.transaction.view');

// Add Payment
Route::get('/admission/{id}/payment/add', [AdmissionController::class, 'addPayment'])->name('admission.payment.add');

// Delete Admission
Route::delete('/admission/{id}', [AdmissionController::class, 'destroy'])->name('admission.destroy');

Route::post('/payment/store', [AdmissionController::class, 'storePayment'])->name('admin.payment.store');

Route::get('/admin/payment/invoice/{id}', [AdmissionController::class, 'printInvoice'])->name('admin.payment.invoice');


Route::get('/backend/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/backend/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('/backend/gallery/{id}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/backend/gallery/{id}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/backend/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::get('/frontend/photo-gallery', [GalleryController::class, 'front'])->name('gallery.front');
    Route::get('/frontend/video-gallery', [GalleryController::class, 'frontvideo'])->name('gallery.frontvideo');



