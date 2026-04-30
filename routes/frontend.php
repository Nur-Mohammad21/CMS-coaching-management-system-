<?php

use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\EnroleController;
use App\Http\Controllers\Frontend\HomeContoller;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;



// Route::group(['middleware' => [UserVisite::class]], function () {

Route::group(['as'=>'frontend.'],function (){

    Route::get('/v1',function (){
        return redirect()->route('frontend.v2.home');
    })->name('home');
    Route::get('/details/{slug}',[CourseController::class,'details'])->name('details');
    Route::get('/instructor',[HomeContoller::class,'allInstructor'])->name('instructor');
    //Enrol
    Route::get('/enrole/{slug}',[EnroleController::class,'enrole'])->name('enrole');
    Route::post('/enrole-store',[EnroleController::class,'storeEnrole'])->name('enrole.store');
    Route::get('/complete-enrole/{id}',[EnroleController::class,'completeEnrole'])->name('complete-enrole');
    
});

Route::group(['as'=>'frontend.v2.'],function(){

    Route::get('/',[HomeContoller::class,'home'])->name('home');
    Route::get('/all-course/{all}',[HomeContoller::class,'allCourse'])->name('all-course');
    Route::get('/tutorial',[HomeContoller::class,'tutorial'])->name('tutorial');
    Route::post('/course-search',[HomeContoller::class,'courseSearch'])->name('course-search');

    Route::get('/details/{slug}',[HomeContoller::class,'details'])->name('details');

    Route::get('/freeclass/{slug}',[HomeContoller::class,'showFreeclass'])->name('freeclass.show');

    Route::get('/free/class/menu',[HomeContoller::class,'showFreeMenu'])->name('freeclass.menu');
      
    Route::get('/freeclas/{slug}',[HomeContoller::class,'showSingleFreeclass'])->name('single.freeclass.show');
 
    Route::get('/video/{id}/{slug}',[HomeContoller::class,'video'])->name('video');


    Route::get('/free/video/load',[EnroleController::class,'freeVideoLoad'])->name('free.video.load');


    
    Route::get('/student-exam/{id}/{slug}',[HomeContoller::class,'exam'])->name('exam');
    Route::post('/free-exam-store',[HomeContoller::class,'freeExamStore'])->name('free-exam-store');
    Route::post('/free-exam-result',[HomeContoller::class,'freeExamResult'])->name('free-exam-result');
    Route::get('/free-exam-result/{id}',[HomeContoller::class,'freeExamEnd'])->name('free-exam-end');

    Route::get('/tag-course/{id}',[HomeContoller::class,'tagCourse'])->name('tag-course');
    Route::get('/teacher-courses/{id}',[HomeContoller::class,'teacherCourse'])->name('teacher-course');

    Route::get('/teacher-profile/{id}',[HomeContoller::class,'teacherProfil'])->name('teacher.profile');

    Route::get('/enrole/check/enrole/mail',[EnroleController::class,'checkEnroleMail'])->name('check-enrole-mail');


    Route::get('/enrole/{slug}',[EnroleController::class,'enrole'])->name('enrole');
    Route::post('/enrole-store',[EnroleController::class,'storeEnrole'])->name('enrole-store');
    Route::post('/payment-proceed',[EnroleController::class,'paymentProceed'])->name('payment-proceed');
    Route::post('/apply-cupon',[EnroleController::class,'applyCupon'])->name('apply-cupon');

    Route::get('/check/coupon',[EnroleController::class,'checkCoupon'])->name('check.coupon');

    Route::get('/instructors',[HomeContoller::class,'instructors'])->name('instructors');

    Route::get('/our-services',[HomeContoller::class,'ourServices'])->name('our-services');

    Route::get('/refund-policy',[HomeContoller::class,'refundPolicy'])->name('refund-policy');
    
    Route::get('/privacy-policy',[HomeContoller::class,'privacyPolicy'])->name('privacy-policy');
    Route::get('/rules',[HomeContoller::class,'rules'])->name('rules');


    Route::get('/community',[HomeContoller::class,'community'])->name('community');

    Route::get('/disclaimer',[HomeContoller::class,'disclaimer'])->name('disclaimer');
    Route::get('/notice-board',[HomeContoller::class,'noticeBoard'])->name('notice-board');
    Route::get('/join-as-teacher',[HomeContoller::class,'joinAsTeacher'])->name('join-as-teacher');
    Route::get('/carrier',[HomeContoller::class,'carrier'])->name('carrier');
    Route::get('/drop-cv',[HomeContoller::class,'dropCv'])->name('drop-cv');

    Route::get('/contact',[HomeContoller::class,'contact'])->name('contact');
    Route::post('/contact-message',[HomeContoller::class,'contactMessage'])->name('contact-message');

    Route::post('/submit/course/review',[HomeContoller::class,'submitCourseReview'])->name('submit.course.review');

    Route::get('/faq',[HomeContoller::class,'faq'])->name('faq');
    Route::get('/sitemap.xml', [SitemapController::class, 'index']);
 
    // Blog Section Start    
    Route::get('/blog',[BlogController::class,'index'])->name('blog');

    Route::get('/all/news',[BlogController::class,'allNews'])->name('all.news');

    // Route::get('/blog/{slug}',[BlogController::class,'details'])->name('blog.details');

    Route::get('/news/{slug}',[BlogController::class,'details'])->name('news.details');
    Route::get('/news/video/{slug}',[BlogController::class,'detailsVideo'])->name('news.video');

    Route::post('/news/comment',[BlogController::class,'newsComment'])->name('news.comment');
    Route::post('/news/comment/reply',[BlogController::class,'newsCommentReply'])->name('news.comment.reply');
    
  
    
    Route::get('/category/{slug}',[BlogController::class,'categoryDetails'])->name('category.details');
    
    // Blog Section End  

});

// });