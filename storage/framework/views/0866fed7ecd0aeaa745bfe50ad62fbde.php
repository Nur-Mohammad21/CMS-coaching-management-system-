<?php $__env->startSection('title', 'Course Details'); ?>
<?php $__env->startSection('meta'); ?>
<!-- Facebook Metas -->
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="article" />
<meta property="og:site_name" content="Ensiner" />
<meta property="og:title" content="<?php echo e($course->title); ?>" />
<meta property="og:description" content="Instructor: <?php echo e($course->teachers[0]['name']); ?>" />
<meta property="og:url" content="<?php echo e(url('details/' . $course->slug)); ?>" />
<meta property="og:image" content="<?php echo e(url($course->social_image)); ?>" />

<meta property="og:image:alt" content="<?php echo e($course->title); ?>" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="600" />
<meta property="og:image:type" content="image/jpeg" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?php echo e($course->title); ?>" />
<meta name="twitter:description" content="Instructor: <?php echo e($course->teachers[0]['name']); ?>" />

<meta name="twitter:image" content="<?php echo e(url($course->social_image)); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>
<style>
    .available-course-image img {
        width: 50px;
        height: 50px;
        border-radius: 50px;
        border: 2px solid var(--primary);
        overflow: hidden;
    }

    .buyIcon {
        width: 60px;
        height: 60px;
        border-radius: 50px;
        box-shadow: 0 0 1px 3px var(--primary);
    }

    .buyIcon img {
        width: 100%;
        height: 100%;
    }

    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .course-video {
        -webkit-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
        -moz-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
        box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
        border-radius: 5px;
    }

    @media only screen and (max-width: 992px) {
        .course_details_container {
            padding-left: 10px;
            padding-right: 10px;
        }

        .course_details_container .col8 {
            padding-left: 0;
            padding-right: 0;
        }

        .course_details_container .col8 .h3 {
            padding-left: 20px;
            padding-right: 20px;
        }

        .col-3 {
            text-align: center !important;
            width: 100% !important;
        }

        .col-9 {
            width: 100% !important;
            text-align: center !important;
        }

        .col-8 {
            width: 100% !important;
            text-align: center !important;
        }
    }

    .review-card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: all 0.3s ease-in-out;
        background-color: white;
        position: relative;
    }

    .review-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
    }

    .rating {
        color: #ffd700;
    }

    .customer-name {
        font-weight: bold;
        font-size: 1.2rem;
        color: #333;
    }

    .customer-image {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
    }

    .review-header {
        display: flex;
        align-items: center;
    }

    .review-content {
        font-size: 1rem;
        color: #555;
        line-height: 1.6;
        margin-top: 10px;
    }

    .quote-icon {
        position: absolute;
        top: -25px;
        left: 20px;
        font-size: 3rem;
        color: #ffd700;
        opacity: 0.2;
    }

    /* Flexbox layout for image on the left and review on the right */
    .review-item {

        align-items: center;
        text-align: center !important;
        gap: 20px;
        /* Space between image and text */
    }

    .review-item .review-header {
        flex-shrink: 0;
        /* Prevent image from shrinking */
    }

    /* Scrollable container for reviews */
    .reviews-container {
        max-height: 600px;
        /* Adjust to your preferred height */
        overflow-y: scroll;
    }



    .rating-summary {
        background-color: #fff;
        padding: 50px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin: 50px auto;
        font-family: Arial, sans-serif;
    }

    .rating-number {
        font-size: 48px;
        font-weight: bold;
        margin-right: 10px;
    }

    .rating-stars {
        color: #f8b400;
        font-size: 25px;
    }

    .rating-row {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .rating-label {
        width: 30px;
        text-align: left;
    }

    .rating-bar {
        flex: 1;
        margin: 0 10px;
        background-color: #e0e0e0;
        height: 10px;
        border-radius: 5px;
        position: relative;
    }

    .rating-bar-fill {
        height: 100%;
        background-color: #f8b400;
        border-radius: 5px;
    }

    .rating-text {
        width: 100px;
        text-align: right;
        color: #666;
        font-size: 14px;
    }

    .star-icon {
        color: #f8b400;
        font-size: 18px;
        margin-right: 5px;
    }

    .total-rating-text {
        font-size: 14px;
        color: #666;
    }

    .break-word {
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-word;
        white-space: normal;
    }

    .accordion-flush a {
        color: #0d6efd !important;
    }

    .accordion-flush a:hover {
        color: black !important;
    }

    #heading-1 {
        word-wrap: break-word !important;
        /* Break long words to fit within the container */
        overflow-wrap: break-word !important;
        /* Alternate property for better browser compatibility */
        word-break: break-word !important;
        /* Ensure compatibility with legacy browsers */
        white-space: normal !important;
        /* Allow text to wrap normally */
    }

    .video-wrapper {
        position: relative;
        padding-bottom: 56.25%;
        /* Aspect ratio: 16:9 */
        height: 0;
        overflow: hidden;
    }

    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }


    /* Styles for the popup container */
    .popup {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0 !important;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }


    .popup-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;

    }

    .close-btn {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }


    /* Styles for the popup container */


    /* Styles for the popup container */
    .popup {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }

    /* Center the popup image */
    .popup-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        /* Center the image */
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        max-height: 80%;
        object-fit: contain;
        /* Maintain aspect ratio */
    }

    /* Close button */
    .close-btn {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .popup-content {
            width: 90%;
            /* Slightly smaller width for mobile */
            max-width: 90%;
            max-height: 70%;
        }
    }

    @media (min-width: 768px) {
        .desktopHide{
            display: none;
        }
    }

</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section>
    <div>
        <img src="<?php echo e($course?->courseDetails?->image ? asset($course?->courseDetails?->image) : defaultImage()); ?>" class="img img-fluid" alt="">
    </div>
</section>

<div id="popup" class="popup">
    <span class="close-btn" id="close-btn">&times;</span>
    <img class="popup-content" id="popup-img" src="">
</div>
<section class="pb-10">
    <div class="container course_details_container">
        <div class="row my-2">
            <div class="col-md-12">
                <div class="card">
                    <div class="p-2 align-items-center">
                        <h2 class="text-dark" style="font-weight: bold;">
                            <?php echo e($course->title ?? 'Course Title'); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-12 col-12 mb-4 mb-lg-0 order-2 order-md-1 col8">
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="h3">Genius Course Teachers</h3>
                    </div>
                    <?php $__currentLoopData = $course->teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 mb-3">
                        <?php echo $__env->make('frontend.v2.components.instructor.teacher_card', [
                        'teacher' => $teacher,
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="accordion-flush" id="accordionExample">

                    <?php
                    $freeVideos = App\Models\Video::where('course_id', $course->id)->where('is_free', 1)->get();
                    ?>
                    <?php if( $freeVideos->count() > 0): ?>
                    <div class="border p-3 rounded-3 mb-2" id="heading-2" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-110" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto text-danger">ডেমো ক্লাস </span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
                        <div id="collapse-110" class="collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                <hr />
                                <ul class="list-group list-group-flush">
                                    <div class="pt-3 pb-2">
                                        <?php $__currentLoopData = $freeVideos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="my-3 d-flex justify-content-between course-video bg-white">
                                                <a href="<?php echo e(route('frontend.v2.video', [$video->id, $course->slug])); ?>" style="width: 100%; padding: 10px !important"  class="d-flex justify-content-between align-items-center text-inherit text-decoration-none">
                                                    <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                        <i class="fa-solid fa-play" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px"></i>
                                                        <p class="m-0" style="color: #475569">
                                                            <?php echo e($video->title ?? 'Video Title Not Found'); ?>

                                                        </p>
                                                    </div>
                                                    <div class="d-flex flex-column gap-2" style="float: right;">
                                                        <button class="btn btn-primary btn-sm border-black border-1">
                                                            <?php echo e($video->duration . ' Min' ?? 'm - s'); ?>

                                                        </button>
                                                        <button class="btn btn-success btn-sm float-end">
                                                            Free
                                                        </button>
                                                    </div>
                                                </a>
                                            </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>


                    <div class="border p-3 rounded-3 mb-2" id="heading-1" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true" aria-controls="collapse-1" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">কোর্সটি আমি কেন কিনবো?</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>

                        <div id="collapse-1" class="collapse" aria-labelledby="heading-1" data-bs-parent="#accordionExample">
                            <hr />
                            <div class="pt-2 p-4" style="padding-top: 0 !important; padding-bottom: 0 !important">

                                <?php echo $course->courseDetails->course_description ?? ''; ?>

                            </div>
                        </div>
                    </div>

                    <div class="border p-3 rounded-3 mb-2" id="heading-2" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">কোর্সের সকল ক্লাস</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
                       


                        <div id="collapse-2" class="collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                
                                <ul class="list-group list-group-flush">
                                    <?php $__currentLoopData = $course->chapters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($chapter->videos->count() > 0): ?>
                                    <li class="list-group-item px-0 pt-0">
                                        <!-- Toggle -->
                                        <a  class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" href="#courseTwo<?php echo e($key); ?>" aria-expanded="true" aria-controls="courseTwo<?php echo e($key); ?>" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                            <div class="me-auto">
                                                <span style="color: black !important;"> <?php echo e($chapter->serial ?? ''); ?>

                                                    . <?php echo e($chapter->name ?? ''); ?> </span>

                                                
                                                <p class="mb-0  fs-6 mt-1 fw-normal" style="color: #ff0000; font-size: 16px !important; padding-left: 15px !important;">

                                                    Total Videos in the chapter <?php echo e($chapter->videos->count()); ?></p>
                                            </div>
                                            <?php if($chapter->videos->count() > 0): ?>
                                            <!-- Chevron -->
                                            <span class="chevron-arrow ms-4">
                                                <i class="fe fe-chevron-down fs-4"></i>
                                            </span>
                                            <?php endif; ?>
                                        </a>
                                        <!-- Row -->
                                        <!-- Collapse -->
                                        <?php if($chapter->videos->count() > 0): ?>
                                        <div class="collapse <?php echo e($key == $chapter->id ? 'show' : ''); ?>" id="courseTwo<?php echo e($key); ?>" data-bs-parent="#courseAccordion<?php echo e($key); ?>">
                                            <div class="pt-3 pb-2">
                                                <?php $__currentLoopData = $chapter->videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="shadow-md mb-4">
                                                    <div class="d-flex justify-content-between course-video bg-white">
                                                        <a style="width: 100%; padding: 10px !important" <?php if($video->is_free == 1): ?> href="<?php echo e(route('frontend.v2.video', [$video->id, $course->slug])); ?>"
                                                            <?php else: ?>
                                                            onclick="maxShowVideo();" <?php endif; ?>
                                                            class="d-flex justify-content-between align-items-center text-inherit text-decoration-none">
                                                            <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                                
                                                                <i class="fa-solid fa-<?php echo e($video->is_free == 0 ? 'lock' : 'play'); ?>" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px"></i>
                                                                <p class="m-0" style="color: #475569">
                                                                    <?php echo e($video->title ?? 'Video Title Not Found'); ?>

                                                                </p>
                                                            </div>
                                                            <div class="d-flex flex-column gap-2" style="float: right;">
                                                                <button class="btn btn-primary btn-sm border-black border-1">
                                                                    <?php echo e($video->duration . ' Min' ?? 'm - s'); ?>

                                                                </button>
                                                                <?php if($video->is_free == 1): ?>
                                                                <button class="btn btn-success btn-sm float-end">
                                                                    Free
                                                                </button>
                                                                <?php else: ?>
                                                                <button class="btn btn-primary btn-sm float-end">
                                                                    Paid
                                                                </button>
                                                                <?php endif; ?>

                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </li>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="border p-3 rounded-3 mb-2" id="heading-3" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="true" aria-controls="collapse-3" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">কোর্সের সকল পরিক্ষা</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>

                        <div id="collapse-3" class="collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                <hr />
                                <ul class="list-group list-group-flush">
                                    <?php $__currentLoopData = $course->chapters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($chapter->chapterExams->count() > 0): ?>
                                    <li class="list-group-item px-0 pt-0">
                                        <!-- Toggle -->
                                        <a class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" style="padding-top: 0 !important; padding-bottom: 0 !important; color: #1E293B !important" data-bs-toggle="collapse" href="#courseTwo<?php echo e($key); ?>" aria-expanded="true" aria-controls="courseTwo<?php echo e($key); ?>">
                                            <div class="me-auto">
                                                <?php echo e($chapter->serial ?? ''); ?>

                                                . <?php echo e($chapter->name ?? ''); ?>

                                                <p class="mb-0 fs-6 mt-1 fw-normal" style="color: #ff0000; font-size: 16px !important">
                                                    <?php echo e($chapter->chapterExams->count()); ?>

                                                  <?php if($chapter->chapterExams->count() == 1): ?>
                                                  exam in the chapter
                                                  <?php else: ?>
                                                    exams in the chapter
                                                <?php endif; ?>
                                                </p>
                                            </div>
                                            <?php if($chapter->chapterExams->count() > 0): ?>
                                            <!-- Chevron -->
                                            <span class="chevron-arrow ms-4">
                                                <i class="fe fe-chevron-down fs-4"></i>
                                            </span>
                                            <?php endif; ?>
                                        </a>
                                        <!-- Row -->
                                        <!-- Collapse -->
                                        <?php if($chapter->chapterExams->count() > 0): ?>
                                        <div class="collapse <?php echo e($key == 0 ? 'show' : ''); ?>" id="courseTwo<?php echo e($key); ?>" data-bs-parent="#courseAccordion<?php echo e($key); ?>">
                                            <div class="pt-3 pb-2">
                                                <?php $__currentLoopData = $chapter->chapterExams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                
                                                <div class="shadow-md mb-4">
                                                    <div class="d-flex justify-content-between">

                                                        <?php if($exam->is_free == 0): ?>
                                                        <a onclick="maxShowVideoExam();" class="" style="width: 100%; padding: 0 20px!important;  margin: 10px 0">
                                                            <?php else: ?>
                                                            <a href="<?php echo e(route('frontend.v2.exam', [$exam->id, $course->slug])); ?>" class="" style="width: 100%; padding: 0 20px!important;  margin: 10px 0">
                                                                <?php endif; ?>
                                                                <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                                    <span>
                                                                        <i class="fe fe-book-open  fs-6"></i>
                                                                        <?php echo e($exam->title ?? ''); ?> &nbsp; <br>
                                                                        <i class="mdi mdi-watch"></i> Time :
                                                                        <?php echo e($exam->exam->minutes); ?> Min ,
                                                                        <br /><i class="mdi mdi-access-point-plus"></i>
                                                                        Total
                                                                        Mark :
                                                                        <?php echo e($exam->exam->questions->count()); ?>

                                                                        <br> Passing Score :
                                                                        <?php echo e($exam->exam->pass_mark); ?> %
                                                                    </span>
                                                                </div>

                                                                <div class="d-flex flex-column" style="float: right;">
                                                                    <?php if($exam->is_free == 0): ?>
                                                                    <a onclick="maxShowVideoExam();">

                                                                        <span class="icon-shape bg-light icon-sm rounded-circle me-2" style="float: right">
                                                                            <i class="fa-solid fa-lock" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px; margin-right: 120px; margin-top: 40px;"></i>
                                                                        </span>
                                                                    </a>
                                                                    <?php else: ?>
                                                                    <button type="button" class="bigbutton btn btn-sm btn-primary mt-5 me-2" style="float: right;" data-bs-toggle="modal" data-bs-target="#exampleModal-<?php echo e($key); ?>">
                                                                        Start Exam
                                                                    </button>
                                                                    <?php endif; ?>
                                                                </div>


                                                            </a>
                                                    </div>
                                                </div>
                                                <hr class="text-white">
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </li>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php if($pdfs->count() > 0): ?>
                    <div class="border p-3 rounded-3 mb-2" id="heading-2" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-11" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">লেকচার নোট ফাইল</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
                        <div id="collapse-11" class="collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                <hr />
                                <ul class="list-group list-group-flush">
                                    <div class="pt-3 pb-2">
                                        <?php $__currentLoopData = $pdfs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $pdf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="shadow-md mb-4">
                                            <div class="d-flex justify-content-between course-video bg-white">
                                                <a style="width: 100%; padding: 10px !important" onclick="maxShowVideo();" class="d-flex justify-content-between align-items-center text-inherit text-decoration-none">
                                                    <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">

                                                        <i class="fa-solid fa-file-pdf" style="color: #0c851c; font-size: 35px; padding-left: 10px;"></i>
                                                        <p class="m-0" style="color: #475569">
                                                            <?php echo e($pdf->title); ?>

                                                        </p>
                                                    </div>
                                                    <div class="d-flex flex-column gap-2" style="float: right;">
                                                        
                                                        <button title="Download" download="" class="btn btn-secondary btn-sm" target="_blank">
                                                            Download
                                                        </button>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($tutorials->count() > 0): ?>
                    <div class="border p-3 rounded-3 mb-2" id="heading-3" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-10" aria-expanded="true" aria-controls="collapse-3" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">টিউটোরিয়াল</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>

                        <div id="collapse-10" class="collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample">
                            <?php $__currentLoopData = $tutorials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $tutorial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="video-wrapper mt-3">
                                <iframe <?php echo $tutorial->video ?? ""; ?> allowfullscreen></iframe>

                            </div>
                            
                            <h4 style="padding-left: 7px; padding-right: 7px; text-align: justify; padding-top: 3px; !important;"><?php echo e($tutorial->title); ?></h4>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($reviews->count() >0): ?>
                    <?php
                    function renderStarRating($rating, $maxRating = 5)
                    {
                    $fullStar = "<i class='bi bi-star-fill'></i>";
                    $halfStar = "<i class='bi bi-star-half'></i>";
                    $emptyStar = '';
                    $rating = $rating <= $maxRating ? $rating : $maxRating; $fullStarCount=(int) $rating; $halfStarCount=ceil($rating) - $fullStarCount; $emptyStarCount=$maxRating - $fullStarCount - $halfStarCount; $html=str_repeat($fullStar, $fullStarCount); $html .=str_repeat($halfStar, $halfStarCount); $html .=str_repeat($emptyStar, $emptyStarCount); $html=$html; return $html; } ?> <div class="border p-3 rounded-3 mb-2" id="heading-3" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto">Course Review</span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>

                        <div id="collapse-4" class="collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample">
                            <div class="container mt-1">

                                <div class="rating-summary">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="align-items-center mb-3 text-center">
                                                <div class="rating-number">
                                                    <?php echo e(round($course->reviews->avg('rating'), 2)); ?></div>
                                                <div class="flex-column">
                                                    <div class="rating-stars">
                                                        <?php echo renderStarRating($course->reviews->avg('rating')); ?>

                                                    </div>
                                                    <p class="total-rating-text">Total <?php echo e($reviews->count()); ?>

                                                        Ratings</p>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        $totalRating = $course->reviews->where('status', 1)->count();

                                        $oneRating = $course->reviews
                                        ->where('status', 1)
                                        ->where('rating', 1)
                                        ->count();
                                        $twoRating = $course->reviews
                                        ->where('status', 1)
                                        ->where('rating', 2)
                                        ->count();
                                        $threeRating = $course->reviews
                                        ->where('status', 1)
                                        ->where('rating', 3)
                                        ->count();
                                        $fourRating = $course->reviews
                                        ->where('status', 1)
                                        ->where('rating', 4)
                                        ->count();
                                        $fiveRating = $course->reviews
                                        ->where('status', 1)
                                        ->where('rating', 5)
                                        ->count();

                                        ?>

                                        <div class="col-9">
                                            <!-- Ratings Breakdown -->
                                            <div class="rating-row">
                                                <span class="star-icon">★</span>
                                                <span class="rating-label">5</span>
                                                <div class="rating-bar">
                                                    <div class="rating-bar-fill" style="width: <?php echo e(($fiveRating / $totalRating) * 100); ?>%;">
                                                    </div>
                                                </div>
                                                <span class="rating-text"><?php echo e($fiveRating); ?> Ratings</span>
                                            </div>

                                            <div class="rating-row">
                                                <span class="star-icon">★</span>
                                                <span class="rating-label">4</span>
                                                <div class="rating-bar">

                                                    <div class="rating-bar-fill" style="width:  <?php echo e(($fourRating / $totalRating) * 100); ?>%;">
                                                    </div>
                                                </div>
                                                <span class="rating-text"><?php echo e($fourRating); ?> Ratings</span>
                                            </div>

                                            <div class="rating-row">
                                                <span class="star-icon">★</span>
                                                <span class="rating-label">3</span>
                                                <div class="rating-bar">
                                                    <div class="rating-bar-fill" style="width: <?php echo e(($threeRating / $totalRating) * 100); ?>%;">
                                                    </div>
                                                </div>
                                                <span class="rating-text"><?php echo e($threeRating); ?> Rating</span>
                                            </div>

                                            <div class="rating-row">
                                                <span class="star-icon">★</span>
                                                <span class="rating-label">2</span>
                                                <div class="rating-bar">
                                                    <div class="rating-bar-fill" style="width: <?php echo e(($twoRating / $totalRating) * 100); ?>%;">
                                                    </div>
                                                </div>
                                                <span class="rating-text"><?php echo e($twoRating); ?> Rating</span>
                                            </div>

                                            <div class="rating-row">
                                                <span class="star-icon">★</span>
                                                <span class="rating-label">1</span>
                                                <div class="rating-bar">
                                                    <div class="rating-bar-fill" style="width: <?php echo e(($oneRating / $totalRating) * 100); ?>%;">
                                                    </div>
                                                </div>
                                                <span class="rating-text"><?php echo e($oneRating); ?> Rating</span>
                                            </div>

                                        </div>
                                    </div>

                                </div>



                                <div class="reviews-container">
                                    <div class="row">
                                        <!-- First review -->
                                        <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php
                                        $user = App\Models\User::where('id', $review->user_id)->first();

                                        ?>
                                        <div class="col-12 mb-2">
                                            <div class="review-card">
                                                <span class="quote-icon">“</span>
                                                <div class="review-item">
                                                    <div class="review-header">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <img src="<?php echo e(asset($user->image ? $user->image : defaultUserImage())); ?>" alt="Customer Photo" class="customer-image">
                                                            </div>
                                                            <div class="col-8">
                                                                <h3 class=""><?php echo e($user->name); ?> </h3>
                                                                <p><?php echo e($user?->institute); ?></p>
                                                                <div class="rating">
                                                                    <?php
                                                                    for (
                                                                    $i = 0;
                                                                    $i < $review->rating;
                                                                        $i++
                                                                        ) {
                                                                        echo "<i class='bi bi-star-fill'></i>";
                                                                        }
                                                                        ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="review-item">
                                                    <div>
                                                        <div class="review-content">
                                                            <p class="break-word" style="text-align: justify !important;">
                                                                <?php echo e($review->review); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="card p-5">
                                            <?php echo e(__('No Review')); ?>

                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>


                <?php endif; ?>




                <?php if(!empty(get_setting('refund_policy'))): ?>
                

                <div class="border p-3 rounded-3 mb-2" id="heading-4" style="padding-left: 2px !important; padding-right: 2px !important">
                    <h3 class="mb-0 fs-4">
                        <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="true" aria-controls="collapse-1" style="padding-top: 0 !important; padding-bottom: 0 !important">
                            <span class="me-auto">রিফান্ড পলিসি</span>
                            <span class="collapse-toggle ms-4">
                                <i class="fe fe-chevron-down text-muted"></i>
                            </span>
                        </a>
                    </h3>

                    <div id="collapse-6" class="collapse" aria-labelledby="heading-4" data-bs-parent="#accordionExample">
                        <div class="pt-2 p-3">
                            <hr />
                            <p style="text-align: justify !important;"><?php echo get_setting('refund_policy'); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if(!empty(get_setting('disclaimer'))): ?>

                <div class="border p-3 rounded-3 mb-2" id="heading-5" style="padding-left: 2px !important; padding-right: 2px !important">
                    <h3 class="mb-0 fs-4">
                        <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="true" aria-controls="collapse-1" style="padding-top: 0 !important; padding-bottom: 0 !important">
                            <span class="me-auto">ডিসক্লেমার</span>
                            <span class="collapse-toggle ms-4">
                                <i class="fe fe-chevron-down text-muted"></i>
                            </span>
                        </a>
                    </h3>

                    <div id="collapse-5" class="collapse" aria-labelledby="heading-5" data-bs-parent="#accordionExample">
                        <div class="pt-2 p-3">
                            <hr />
                            <p class="ml-2" style="text-align: justify !important;"><?php echo get_setting('disclaimer'); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-12 order-1 order-md-2">
            <!-- Card -->
            <div class="card mb-4">
                <div>


                    <div style="background: #f1f5f9;">
                    <?php if( $freeVideos->count() > 0): ?>
                    <div class="border p-3 rounded-3 mb-2 desktopHide" id="heading-2" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-21" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto text-danger">ডেমো ক্লাস &nbsp; &nbsp; <span style="font-size: 18px;"> <i class="fa-solid fa-video"></i> </span></span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
                        <div id="collapse-21" class="collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                <hr />
                                <ul class="list-group list-group-flush">
                                    <div class="pt-3 pb-2">
                                        <?php $__currentLoopData = $freeVideos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="my-3 d-flex justify-content-between course-video bg-white">
                                            <a href="<?php echo e(route('frontend.v2.video', [$video->id, $course->slug])); ?>" style="width: 100%; padding: 10px !important"  class="d-flex justify-content-between align-items-center text-inherit text-decoration-none">
                                                <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                    <i class="fa-solid fa-play" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px"></i>
                                                    <p class="m-0" style="color: #475569">
                                                        <?php echo e($video->title ?? 'Video Title Not Found'); ?>

                                                    </p>
                                                </div>
                                                <div class="d-flex flex-column gap-2" style="float: right;">
                                                    <button class="btn btn-primary btn-sm border-black border-1">
                                                        <?php echo e($video->duration . ' Min' ?? 'm - s'); ?>

                                                    </button>
                                                    <button class="btn btn-success btn-sm float-end">
                                                        Free
                                                    </button>
                                                </div>
                                            </a>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
    
                    <div class="border p-3 rounded-3 mb-2 desktopHide" id="heading-2" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="true" aria-controls="collapse-4" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto text-primary">কোর্সের সকল ক্লাস &nbsp; &nbsp; <span style="font-size: 18px;"> <i class="fa-solid fa-video"></i> </span></span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
                        <?php
                        $freeVideos = App\Models\Video::where('course_id', $course->id)->where('is_free', 1)->get();
                        ?>
    
    
                        <div id="collapse-2" class="collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                             
                                <ul class="list-group list-group-flush">
                                    <?php $__currentLoopData = $course->chapters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($chapter->videos->count() > 0): ?>
                                    <li class="list-group-item px-0 pt-0">
                                        <!-- Toggle -->
                                        <a  class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" href="#courseTwo<?php echo e($key); ?>" aria-expanded="true" aria-controls="courseTwo<?php echo e($key); ?>" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                            <div class="me-auto">
                                                <span style="color: black !important;"> <?php echo e($chapter->serial ?? ''); ?>

                                                    . <?php echo e($chapter->name ?? ''); ?> </span>
    
                                                
                                                <p class="mb-0  fs-6 mt-1 fw-normal" style="color: #ff0000; font-size: 16px !important; padding-left: 15px !important;">
    
                                                    Total Videos in the chapter <?php echo e($chapter->videos->count()); ?></p>
                                            </div>
                                            <?php if($chapter->videos->count() > 0): ?>
                                            <!-- Chevron -->
                                            <span class="chevron-arrow ms-4">
                                                <i class="fe fe-chevron-down fs-4"></i>
                                            </span>
                                            <?php endif; ?>
                                        </a>
                                        <!-- Row -->
                                        <!-- Collapse -->
                                        <?php if($chapter->videos->count() > 0): ?>
                                        <div class="collapse <?php echo e($key == $chapter->id ? 'show' : ''); ?>" id="courseTwo<?php echo e($key); ?>" data-bs-parent="#courseAccordion<?php echo e($key); ?>">
                                            <div class="pt-3 pb-2">
                                                <?php $__currentLoopData = $chapter->videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="shadow-md mb-4">
                                                    <div class="d-flex justify-content-between course-video bg-white">
                                                        <a style="width: 100%; padding: 10px !important" <?php if($video->is_free == 1): ?> href="<?php echo e(route('frontend.v2.video', [$video->id, $course->slug])); ?>"
                                                            <?php else: ?>
                                                            onclick="maxShowVideo();" <?php endif; ?>
                                                            class="d-flex justify-content-between align-items-center text-inherit text-decoration-none">
                                                            <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                                
                                                                <i class="fa-solid fa-<?php echo e($video->is_free == 0 ? 'lock' : 'play'); ?>" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px"></i>
                                                                <p class="m-0" style="color: #475569">
                                                                    <?php echo e($video->title ?? 'Video Title Not Found'); ?>

                                                                </p>
                                                            </div>
                                                            <div class="d-flex flex-column gap-2" style="float: right;">
                                                                <button class="btn btn-primary btn-sm border-black border-1">
                                                                    <?php echo e($video->duration . ' Min' ?? 'm - s'); ?>

                                                                </button>
                                                                <?php if($video->is_free == 1): ?>
                                                                <button class="btn btn-success btn-sm float-end">
                                                                    Free
                                                                </button>
                                                                <?php else: ?>
                                                                <button class="btn btn-primary btn-sm float-end">
                                                                    Paid
                                                                </button>
                                                                <?php endif; ?>
    
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </li>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
    
                    <div class="border p-3 rounded-3 mb-2 desktopHide" id="heading-3" style="padding-left: 2px !important; padding-right: 2px !important">
                        <h3 class="mb-0 fs-4">
                            <a href="#" class="d-flex p-4 align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="true" aria-controls="collapse-3" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <span class="me-auto text-primary">কোর্সের সকল পরিক্ষা &nbsp; &nbsp; <span style="font-size: 18px;"> <i class="fa-solid fa-chalkboard-user"></i> </span></span>
                                <span class="collapse-toggle ms-4">
                                    <i class="fe fe-chevron-down text-muted"></i>
                                </span>
                            </a>
                        </h3>
    
                        <div id="collapse-3" class="collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample">
                            <div class="pt-2">
                                <hr />
                                <ul class="list-group list-group-flush">
                                    <?php $__currentLoopData = $course->chapters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($chapter->chapterExams->count() > 0): ?>
                                    <li class="list-group-item px-0 pt-0">
                                        <!-- Toggle -->
                                        <a class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" style="padding-top: 0 !important; padding-bottom: 0 !important; color: #1E293B !important" data-bs-toggle="collapse" href="#courseTwo<?php echo e($key); ?>" aria-expanded="true" aria-controls="courseTwo<?php echo e($key); ?>">
                                            <div class="me-auto">
                                                <?php echo e($chapter->serial ?? ''); ?>

                                                . <?php echo e($chapter->name ?? ''); ?>

                                                <p class="mb-0 fs-6 mt-1 fw-normal" style="color: #ff0000; font-size: 16px !important">
                                                    <?php echo e($chapter->chapterExams->count()); ?>

                                                  <?php if($chapter->chapterExams->count() == 1): ?>
                                                  exam in the chapter
                                                  <?php else: ?>
                                                    exams in the chapter
                                                <?php endif; ?>
                                                </p>
                                            </div>
                                            <?php if($chapter->chapterExams->count() > 0): ?>
                                            <!-- Chevron -->
                                            <span class="chevron-arrow ms-4">
                                                <i class="fe fe-chevron-down fs-4"></i>
                                            </span>
                                            <?php endif; ?>
                                        </a>
                                        <!-- Row -->
                                        <!-- Collapse -->
                                        <?php if($chapter->chapterExams->count() > 0): ?>
                                        <div class="collapse <?php echo e($key == 0 ? 'show' : ''); ?>" id="courseTwo<?php echo e($key); ?>" data-bs-parent="#courseAccordion<?php echo e($key); ?>">
                                            <div class="pt-3 pb-2">
                                                <?php $__currentLoopData = $chapter->chapterExams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                
                                                <div class="shadow-md mb-4">
                                                    <div class="d-flex justify-content-between">
    
                                                        <?php if($exam->is_free == 0): ?>
                                                        <a onclick="maxShowVideoExam();" class="" style="width: 100%; padding: 0 20px!important;  margin: 10px 0">
                                                            <?php else: ?>
                                                            <a href="<?php echo e(route('frontend.v2.exam', [$exam->id, $course->slug])); ?>" class="" style="width: 100%; padding: 0 20px!important;  margin: 10px 0">
                                                                <?php endif; ?>
                                                                <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                                                    <span>
                                                                        <i class="fe fe-book-open  fs-6"></i>
                                                                        <?php echo e($exam->title ?? ''); ?> &nbsp; <br>
                                                                        <i class="mdi mdi-watch"></i> Time :
                                                                        <?php echo e($exam->exam->minutes); ?> Min ,
                                                                        <br /><i class="mdi mdi-access-point-plus"></i>
                                                                        Total
                                                                        Mark :
                                                                        <?php echo e($exam->exam->questions->count()); ?>

                                                                        <br> Passing Score :
                                                                        <?php echo e($exam->exam->pass_mark); ?> %
                                                                    </span>
                                                                </div>
    
                                                                <div class="d-flex flex-column" style="float: right;">
                                                                    <?php if($exam->is_free == 0): ?>
                                                                    <a onclick="maxShowVideoExam();">
    
                                                                        <span class="icon-shape bg-light icon-sm rounded-circle me-2" style="float: right">
                                                                            <i class="fa-solid fa-lock" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px; margin-right: 120px; margin-top: 40px;"></i>
                                                                        </span>
                                                                    </a>
                                                                    <?php else: ?>
                                                                    <button type="button" class="bigbutton btn btn-sm btn-primary mt-5 me-2" style="float: right;" data-bs-toggle="modal" data-bs-target="#exampleModal-<?php echo e($key); ?>">
                                                                        Start Exam
                                                                    </button>
                                                                    <?php endif; ?>
                                                                </div>
    
    
                                                            </a>
                                                    </div>
                                                </div>
                                                <hr class="text-white">
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </li>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>



                    <!-- Card header -->
                    <div class="card-header">
                        <h4 class="mb-0">কোর্সটিতে তোমার জন্য কি কি থাকছে ?</h4>
                    </div>
                    <ul class="list-group list-group-flush">


                        <li class="list-group-item bg-transparent text-primary d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-users align-middle me-2 "></i>কোর্সটি করছেনঃ
                            </div>
                            <div class="">
                                <?php echo e(\App\Models\Enrole::where('status', 'approve')->where('course_id', $course->id)->count() +optional($course->courseDetails)->total_course_students ??0); ?>

                                জন
                            </div>
                        </li>
                        <?php if($course->courseDetails->course_duration): ?>
                        <li class="list-group-item bg-transparent text-primary d-flex justify-content-between">
                            <div class="">
                                <i class="fa-solid fa-clock align-middle me-2"></i>কোর্স সাবস্ক্রিপশন এর মেয়াদঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->course_duration ?? 0); ?>

                                
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->recorded_class_video): ?>
                        <li class="list-group-item bg-transparent text-success d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-play-circle align-middle me-2 "></i>রেকর্ডেড ক্লাস ভিভিও সংখ্যাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->recorded_class_video ?? 0); ?> টি
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->total_class_hours): ?>
                        <li class="list-group-item bg-transparent text-info d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-watch align-middle me-2 "></i>মোট ক্লাস ঘণ্টাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->total_class_hours ?? 0); ?> ঘণ্টা
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->class_recorded): ?>
                        <li class="list-group-item bg-transparent text-warning d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-stop-circle align-middle me-2 "></i>ক্লাস কি ওয়েবঅ্যাপে সাজানো
                                থাকবেঃ
                            </div>
                            <div class="">
                                <?php echo e(optional($course->courseDetails)->class_recorded == 1 ? 'হ্যাঁ' : 'না' ?? ''); ?>

                            </div>
                        </li>
                        <?php endif; ?>




                        <?php if($course->courseDetails->live_classes): ?>
                        <li class="list-group-item bg-transparent text-primary d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-video align-middle me-2 "></i>লাইভ ক্লাস সংখ্যাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->live_classes ?? 0); ?> টি
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->live_class_time): ?>
                        <li class="list-group-item bg-transparent text-warning d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-watch align-middle me-2 "></i>লাইভ ক্লাস এর সময়ঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->live_class_time ?? 0); ?>

                            </div>
                        </li>
                        <?php endif; ?>



                        <?php if($course->courseDetails->mcq_exams): ?>
                        <li class="list-group-item bg-transparent text-success d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-book align-middle me-2 "></i>M.C.Q পরীক্ষা সংখ্যাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->mcq_exams ?? 0); ?> টি
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->weekly_exams): ?>
                        <li class="list-group-item bg-transparent text-info d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-book-open align-middle me-2 "></i>সাপ্তাহিক পরীক্ষা সংখ্যাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->weekly_exams ?? 0); ?> টি
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if($course->courseDetails->paper_final_exams): ?>
                        <li class="list-group-item bg-transparent text-primary d-flex justify-content-between">
                            <div class="">
                                <i class="fe fe-book align-middle me-2 "></i>পেপার ফাইনাল পরীক্ষা সংখ্যাঃ
                            </div>
                            <div class="">
                                <?php echo e($course->courseDetails->paper_final_exams ?? 0); ?> টি
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>


               


            </div>
            <!-- Card -->
            <div class="card mb-3 mb-4">
                <div class="video-container" id="youtube-player">
                    <iframe class="rounded" <?php echo optional($course->courseDetails)->course_introduction_video; ?> allowfullscreen></iframe>
                </div>
                <!-- Card body -->
                <div class="card-body">
                    <!-- Price single page -->
                    <div class="mb-3">
                        <h3>Course Fee :
                            <del class="text-danger">&#2547; <?php echo e($course->regular_course_fee ?? ''); ?></del>
                            <span class="text-success">&#2547; <?php echo e($course->full_course_fee ?? ''); ?></span>
                        </h3>
                    </div>
                    <div class="d-grid">

                        <?php if(Auth::user()): ?>
                        <?php $checkEnrol = App\Models\Enrole::where('user_id',Auth::user()->id)->where('course_id',$course->id)->first();
                                ?>
                        <?php if(isset($checkEnrol)): ?>
                        <a href="#" class="btn btn-warning btn-block fw-bolder font-weight-bolder" style="font-size: 21px;">You Have Already Enrolled </a>
                        <?php else: ?>
                        <a href="<?php echo e(route('frontend.v2.enrole', $course->slug)); ?>" class="btn btn-success btn-block fw-bolder font-weight-bolder" style="font-size: 21px;"> কোর্সটিতে এনরোল করো -&gt;</a>
                        <?php endif; ?>

                        <?php else: ?>

                        <a href="<?php echo e(route('frontend.v2.enrole', $course->slug)); ?>" class="btn btn-success btn-block fw-bolder font-weight-bolder" style="font-size: 21px;"> কোর্সটিতে এনরোল করো -&gt;</a>
                        <?php endif; ?>


                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <img class="img-fluid" id="socialImage" src="<?php echo e(asset($course->social_image)); ?>" alt="">

                    <h2 class="mb-0 mt-3 bg-success text-center text-white">Share With <i class="mdi mdi-share"></i></h2>
                </div>

                <div class="my-3 mx-auto">
                    <a target="_blank" class="btn btn-outline-primary btn-sm" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e($shearLink); ?>"><i class="mdi mdi-facebook mdi-24px"></i> </a>
                    <a target="_blank" class="btn btn-outline-primary btn-sm" href="https://twitter.com/intent/tweet/<?php echo e($shearLink); ?>"><i class="mdi mdi-twitter mdi-24px"></i></a>
                    <a target="_blank" class="btn btn-outline-primary btn-sm" href="https://www.linkedin.com/sharing/share-offsite/<?php echo e($shearLink); ?>"><i class="mdi mdi-linkedin mdi-24px"></i></a>
                    <a target="_blank" class="btn btn-outline-primary btn-sm" href="https://wa.me/?text=<?php echo e($shearLink); ?>"><i class="mdi mdi-whatsapp mdi-24px"></i></a>
                    <a class="btn btn-outline-primary btn-sm" onclick="copyLink()"><i class="mdi mdi-link-variant mdi-24px"></i></a>
                    <input type="hidden" class="d-none" id="copyLink" value="<?php echo e($shearLink); ?>">
                </div>
            </div>
        </div>
    </div>
    <!-- Card -->
    <?php if($courseOpinions->count() > 0): ?>
    <section class="py-5 my-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="mb-2 text-center">শিক্ষার্থীদের মতামত</h3>
                </div>
            </div>

            <div class="position-relative">
                <ul class="controls opinionsSliderController mt-md-4">
                    <li class="prev">
                        <i class="fe fe-chevron-left"></i>
                    </li>
                    <li class="next">
                        <i class="fe fe-chevron-right"></i>
                    </li>
                </ul>
                <div class="opinionsSlider">
                    <?php $__currentLoopData = $courseOpinions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opinion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item">
                        <div class="card h-100">
                            <!-- Card body -->
                            <div class="card-body">
                                <div class="">
                                    <img src="<?php echo e(asset($opinion->image) ?? defaultImage()); ?>" class="rounded-circle avatar-xl mb-2" alt="avatar">
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <p style="text-align: justify;" class="text-justify">
                                        <?php echo $opinion->description ?? ''; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section>
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <h3 class="mb-2">How To Buy Our Courses ?</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3 mb-lg-0">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="buyIcon mx-auto">
                                <img src="<?php echo e(asset('/frontend/images/buy/find.png')); ?>" alt="">
                            </div>
                            <div class="mt-3">
                                <span class="text-uppercase text-dark">step - 1</span>
                                <p class="fw-bolder mt-2"><?php echo get_setting('step_one'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-lg-0">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="buyIcon mx-auto">
                                <img src="<?php echo e(asset('/frontend/images/buy/requirement.png')); ?>" alt="">
                            </div>
                            <div class="mt-3">
                                <span class="text-uppercase text-dark">step - 2</span>
                                <p class="fw-bolder mt-2"><?php echo get_setting('step_two'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-lg-0">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="buyIcon mx-auto">
                                <img src="<?php echo e(asset('/frontend/images/buy/profile.png')); ?>" alt="">
                            </div>
                            <div class="mt-3">
                                <span class="text-uppercase text-dark">step - 3</span>
                                <p class="fw-bolder mt-2"><?php echo get_setting('step_three'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-lg-0">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="buyIcon mx-auto">
                                <img src="<?php echo e(asset('/frontend/images/buy/done.png')); ?>" alt="">
                            </div>
                            <div class="mt-3">
                                <span class="text-uppercase text-dark">step - 4</span>
                                <p class="fw-bolder mt-2"><?php echo get_setting('step_fore'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if($related_courses->count() > 0): ?>
    <div class="mt-4">
        <div class="row d-md-flex align-items-center mb-4">
            <div class="col-12">
                <h2 class="mb-0">Related Courses</h2>
            </div>
        </div>
        <div class="row">
            <?php $__currentLoopData = $related_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $courses): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6 col-12">
                
                <div class="card  mb-4 card-hover h-100">
                    <a href="<?php echo e(route('frontend.v2.details', $courses->slug)); ?>" class="">
                        <img src="<?php echo e(asset($courses->image) ?? defaultImage()); ?>" alt="course" class="img-fluid rounded-top-md">
                    </a>
                    <!-- Card Body -->
                    <div class="card-body">
                        <h4 class="mb-2 text-truncate-line-2 ">
                            <a href="<?php echo e(route('frontend.v2.details', $courses->slug)); ?>" class="text-inherit"><?php echo e($courses->title ?? 'Course Title'); ?></a>
                        </h4>
                        <!-- List -->
                        <ul class="mb-3 list-inline">
                            <li class="list-inline-item"><i class="mdi mdi-clock-time-four-outline text-muted me-1"></i><?php echo e($courses?->courseDetails?->total_class_hours ?? ''); ?>

                                Hours </li>
                            <li class="list-inline-item text-success">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="" style="width: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg> Running
                            </li>
                        </ul>
                        <!-- Price -->
                        <div class="lh-1 mt-3">
                            <span class="text-dark fw-bold">&#2547;
                                <?php echo e($courses->full_course_fee ?? ''); ?></span>
                            <del class="fs-6 text-muted">&#2547;
                                <?php echo e($courses->regular_course_fee ?? ''); ?></del>
                        </div>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        <div class="row align-items-center g-0">
                            <div class="col ms-2">
                                <a href="<?php echo e(route('frontend.v2.details', $courses->slug)); ?>" class="btn btn-primary d-block">See Details</a>
                            </div>
                            
                            
                            
                            
                            
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>


    </div>
</section>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
    function copyLink() {
        const url = document.getElementById('copyLink').value;
        navigator.clipboard.writeText(url);
        Toast.fire({
            icon: 'success'
            , title: 'Shear Link Copy successfully'
        })
    }

    $(".opinionsSlider").length && tns({
        container: ".opinionsSlider"
        , loop: true
        , startIndex: 2
        , items: 1
        , nav: !1
        , autoplay: 1
        , swipeAngle: !1
        , speed: 400
        , autoplayButtonOutput: !1
        , mouseDrag: true
        , lazyload: 1
        , gutter: 20
        , controlsContainer: ".opinionsSliderController"
        , responsive: {
            768: {
                items: 2
            }
            , 990: {
                items: 3
            }
            , 1024: {
                items: 4
            }
        }
    });

</script>
<script>
    function maxShowVideo(count) {
        Swal.fire({
            text: 'OOOOPS ! You are not Enrolled in this Course. Please Enroll Quickly for awesome experience.'
            , html: '<p>তুমি আমাদের কোর্সটিতে ভর্তি হওনি । আমাদের সাথে অসাধারণ অভিজ্ঞতা অর্জনের জন্য এখনই ভর্তি হয়ে যাও<p><a href="<?php echo e(route('frontend.v2.enrole', $course->slug)); ?>" class="btn btn-success">কোর্সটিতে এনরোল করো -&gt;</a>'
            , icon: 'warning'
        , })
    }

    function maxShowVideoExam(count) {
        Swal.fire({
            text: 'OOOOPS ! You are not Enrolled in this Course. Please Enroll Quickly for awesome experience.'
            , html: '<p>তুমি আমাদের কোর্সটিতে ভর্তি হওনি । আমাদের সাথে অসাধারণ অভিজ্ঞতা অর্জনের জন্য এখনই ভর্তি হয়ে যাও<p><a href="<?php echo e(route('frontend.v2.enrole', $course->slug)); ?>" class="btn btn-success">কোর্সটিতে এনরোল করো -&gt;</a>'
            , icon: 'warning'
        , });
        return false;
    }




    $(document).ready(function() {
        const $thumbnail = $('#socialImage');


        const $popup = $('#popup');
        const $popupImg = $('#popup-img');
        const $closeBtn = $('#close-btn');
        // Open popup
        $thumbnail.on('click', function() {
            $popup.show();
            $popupImg.attr('src', $(this).attr('src'));
        });

        // Close popup
        $closeBtn.on('click', function() {
            $popup.hide();
        });

        // Close popup when clicking outside the image
        $(window).on('click', function(event) {
            if ($(event.target).is($popup)) {
                $popup.hide();
            }
        });
    });
    
    const player = new YT.Player('youtube-player', {
  videoId: '7OaJL_6wAEo',
  playerVars: {
    controls: 0, // Hides default controls
    modestbranding: 1, // Removes YouTube logo
    rel: 0, // Disables related videos at the end
  },
});

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/frontend/v2/pages/course/details.blade.php ENDPATH**/ ?>