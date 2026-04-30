<?php

use App\Http\Controllers\Student\ComplainController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ExamController;
use App\Http\Controllers\Student\InvoiceController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\PostController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\ProgressController;
use App\Http\Controllers\Student\SettingController;
use App\Http\Controllers\Student\VideoController;
use App\Http\Controllers\Student\ClassCommentNotificationController;
use App\Http\Controllers\Student\CommentController;
use App\Http\Controllers\Student\VideoSocketController;
use App\Http\Controllers\Student\DeleteCommunityPost;
use App\Http\Controllers\Student\VideoTestController;
use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Middleware\UserVisite;
use Illuminate\Support\Facades\Route;


// Route::group(['middleware' => [UserVisite::class]], function () { 

Route::group(['prefix' => 'student', 'as' => 'student.', 'middleware' => ['auth', 'student']], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
  
    //Student Courses
    Route::get('/courses', [CourseController::class, 'courses'])->name('courses');
    Route::get('/course-details/{slug}', [CourseController::class, 'courseDetails'])->name('course-details');
    Route::get('/class-video/{slug}', [CourseController::class, 'classVideo'])->name('class-video');

    //Bye A NEW Course
    Route::get('/buy-course', [CourseController::class, 'buyCourse'])->name('buy-course');
    Route::get('/buy-course/details/{slug}', [CourseController::class, 'buyCourseDetails'])->name('buy-course.details');
 
    //SET Course Id Here
    Route::group(['middleware' => 'student_course_id'], function () {
        //Post Section
        Route::resource('/post', PostController::class);
        
        Route::get('/post/delete/mypost/{id}', [DeleteCommunityPost::class, 'myPostDeletePost'])->name('mypost.delete');
      
        Route::get('/post/delete/post/{id}', [PostController::class, 'postDeletePost'])->name('post.delete');

        Route::post('/post/edit/post', [PostController::class, 'postEditPost'])->name('post.edit.post');

        Route::post('/post/reply/store', [PostController::class, 'postReplyStore'])->name('post.reply.store');
        
        Route::post('/post/reply/update', [PostController::class, 'postReplyUpdate'])->name('post.reply.update');

        Route::get('post/data/load', [PostController::class, 'postDataLoad'])->name('post.data.load');

        Route::get('post/data/load/about', [PostController::class, 'postDataLoadAbout'])->name('post.data.load.about');

        Route::post('post/share', [PostController::class, 'postShare'])->name('post.share');

        Route::get('post/data/like', [PostController::class, 'postDataLike'])->name('post.data.like');

        Route::get('post/data/dislike', [PostController::class, 'postDataDisLike'])->name('post.data.dislike');


        Route::get('post/data/notification', [PostController::class, 'postDataLoadNotification'])->name('post.data.notification');



        Route::get('user/profile/follow', [PostController::class, 'userProfileFollow'])->name('user.profile.follow');

        Route::get('user/profile/unfollow', [PostController::class, 'userProfileUnfollow'])->name('user.profile.unfollow');

        Route::get('/about/{id}', [PostController::class, 'about'])->name('about');
        
        Route::get('/community/post/ready', [PostController::class, 'communityPostReady'])->name('community.post.ready');
     
        Route::get('/community/post/replay', [PostController::class, 'communityPostReplay'])->name('community.post.replay');

        Route::get('/my-post', [PostController::class, 'myPost'])->name('post.my-post');

        Route::get('/today-post', [PostController::class, 'todayPost'])->name('post.today-post');

        Route::post('post-comment-store', [PostController::class, 'postCommentStore'])->name('post-comment-store');
        
        Route::post('/post-replay-store', [PostController::class, 'postReplayStore'])->name('post-replay-store');

        Route::get('/chapter', [CourseController::class, 'chapter'])->name('chapter');

        Route::get('/pdf/{type}', [CourseController::class, 'pdf'])->name('pdf');
        Route::get('/pdf-show/{id}', [CourseController::class, 'pdfShow'])->name('pdf.show');
        Route::get('/show-video/{id}', [VideoController::class, 'showVideo'])->name('show-video')->middleware('idm.detect');

        Route::get('/show/video/count', [VideoController::class, 'showVideoCount'])->name('show.video.count');

        // Compress Image Video Comment Start  
        Route::post('/video/post/compress', [VideoController::class, 'videoPostCompress'])->name('video.post.compress');
        // Compress Image Video Comment End 
        Route::post('/video-comment-store', [VideoSocketController::class, 'videoCommentStore'])->name('video-comment.store');

        Route::get('/video-comment-refresh', [VideoTestController::class, 'videoCommentRefresh'])->name('video-comment.refresh');
        Route::get('/video-comment-load', [VideoController::class, 'videoCommentLoad'])->name('video-comment.load');
        Route::get('/video-comment-load-video', [VideoController::class, 'videoCommentLoadVideo'])->name('video-comment.load.video');

        Route::post('/video-comment-update', [VideoController::class, 'videoCommentUpdate'])->name('video-comment.update');
        Route::post('/video-comment-store-replay', [VideoController::class, 'videoCommentStoreReplay'])->name('video-comment.store-replay');
        Route::get('/video-comment-delete/{commentId}/{videoId}', [VideoController::class, 'videoCommentDelete'])->name('video.comment.delete');
        Route::get('/video-comment-edit/{commentId}', [VideoController::class, 'videoCommentEdit'])->name('video.comment.edit');
 
        //Live Video 
        Route::get('/live-video', [VideoController::class, 'liveVideo'])->name('live-video');
        Route::get('/single-live-video/{id}', [VideoController::class, 'singleLiveVideo'])->name('single-live-video');

        Route::get('/single/live/video/ajax', [VideoController::class, 'singleLiveVideoAjax'])->name('single.live.video.ajax');

        //Student Course Exam
        Route::resource('/exam', ExamController::class);
        Route::get('/discussion/group', [ExamController::class, 'discussionGroup'])->name('discussion.group');

        Route::post('/submit-questions', [ExamController::class, 'submitQuestions'])->name('submit-questions');
        Route::get('/complete-question/{id}', [ExamController::class, 'completeQuestions'])->name('complete-questions');

        Route::get('/complete-question-result/{id}', [ExamController::class, 'completeQuestionsRresult'])->name('complete-questions-result');
        //Progress Report
        Route::get('/progress', [ProgressController::class, 'progress'])->name('progress.index');
        
        Route::get('/progress-print-view', [ProgressController::class, 'progressPrint'])->name('progress.print_view');

        //Class Comment Notification
        Route::get('/class-comment-notification', [ClassCommentNotificationController::class, 'index'])->name('class-comment-notification');
        Route::get('/class-comment-notification-read/{id}', [ClassCommentNotificationController::class, 'read'])->name('classcomments.read');
    });

    //Complain Section
    Route::resource('/complain', ComplainController::class);   

    // Route::get('/video-comments/delete/{complainId}', [ComplainController::class, 'videoCommentDelete'])->name('video.complain.delete');

    Route::get('/complain/read/{id}', [ComplainController::class, 'complainRead'])->name('complain.read');

    Route::get('/video/notification/read/{id}', [ComplainController::class, 'videoNotificationRead'])->name('video.notification.read');

    Route::get('/comment/delete/{id}', [ComplainController::class, 'commentDelete'])->name('comment.delete');

    Route::get('/complain-comment-refresh', [ComplainController::class, 'complainCommentRefresh'])->name('complain.comment.refresh');

    Route::get('/complain/delete/{complainId}/{videoId}', [ComplainController::class, 'complainCommentDelete'])->name('complain.comments.delete');

    Route::get('/comments/delete/{complainId}/{videoId}', [ComplainController::class, 'commentsCommentDelete'])->name('comments.comments.delete');

    Route::get('/fetch', [CommentController::class, 'fetch'])->name('fetch');

    //Reply Comment 
    Route::post('/complain-replay-store', [CommentController::class, 'complainReplayStore'])->name('complain-replay-store');

    Route::get('/complain-replay-edit', [CommentController::class, 'complainReplayEdit'])->name('complain-replay-edit');

    // Main Conplain 
    Route::post('/complain-replay-update', [CommentController::class, 'complainReplayUpdate'])->name('complain-replay-update');
    Route::post('/comnent-replay-update', [CommentController::class, 'commentReplayUpdate'])->name('comment-replay-update');

    //Student Profile
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    
    Route::get('/profile-edit/{id}', [ProfileController::class, 'profileEdit'])->name('profile.edit');

    Route::post('/profile-update/{id}', [ProfileController::class, 'profileUpdate'])->name('profile.update');

    Route::get('/send/email/otp', [ProfileController::class, 'sendEmailOtp'])->name('send.email.otp');


    Route::get('/profile/device', [ProfileController::class, 'profileDevice'])->name('profile.device');

    Route::post('/device/verification', [ProfileController::class, 'deviceVerification'])->name('device.verification');

    Route::post('/verify/email/otp', [ProfileController::class, 'verifyEmailOtp'])->name('verify.email.otp');

    Route::get('/enrole/check/enrole/mail',[ProfileController::class,'checkEnroleMail'])->name('check.enrole.mail');

    Route::post('/profile-edit/file/up', [ProfileController::class, 'fileUpload'])->name('profile.edit.file.up');

    Route::get('/profile/image/show', [ProfileController::class, 'profileImageShow']);

    Route::get('ajax-file-upload-progress-bar', [ProfileController::class, 'ajaxFoleUpload']);

    //Set Change Course Id
    Route::delete('/change-course/{id}', [DashboardController::class, 'setStudentCourseId'])->name('change-course');

    //Notifications
    Route::group(['prefix' => 'notification', 'as' => 'notification.'], function () {
        Route::get('/read/{id}', [NotificationController::class, 'read'])->name('read');
        Route::get('/all', [NotificationController::class, 'all'])->name('all');
        Route::get('/unseen', [NotificationController::class, 'unseen'])->name('unseen');
        Route::get('/seen', [NotificationController::class, 'seen'])->name('seen');
    });


    Route::group(['prefix' => 'notice', 'as' => 'notice.'], function () {
        Route::get('/all', [NotificationController::class, 'allNotice'])->name('allnotice');
    });
    //Invoice
    Route::get('/invoices', [InvoiceController::class, 'allInvoice'])->name('invoice');
    Route::get('/invoices/details/{id}', [InvoiceController::class, 'invoiceDetails'])->name('invoice.details');
    Route::get('/invoices/print-view/{id}', [InvoiceController::class, 'invoicePrintView'])->name('invoice.print_view');

    //Tutorial
    Route::get('/tutorial', [DashboardController::class, 'tutorials'])->name('tutorial');

    //Manage Account
    Route::get('/manage-account', [DashboardController::class, 'manageAccount'])->name('manage-account');
    Route::get('/change-password', [DashboardController::class, 'changePassword'])->name('change-password');

    //Settings
    Route::get('/account', [SettingController::class, 'settingAccount'])->name('setting.account');
    Route::post('/change-email', [SettingController::class, 'changeEmail'])->name('change-email');
    Route::post('/change-password', [SettingController::class, 'changePassword'])->name('change-password');
});

    //Admission
    Route::get('/admission', [AdmissionController::class, 'show'])->name('show.admission');
    Route::post('/admission-create' , [AdmissionController::class, 'store'])->name('store.admission');

