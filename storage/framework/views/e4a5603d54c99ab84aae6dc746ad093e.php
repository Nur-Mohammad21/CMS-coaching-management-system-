<?php $__env->startSection('style'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(stdCourseId()): ?>
        <?php
            $course = \App\Models\Course::with(['courseDetails'])->findOrFail(stdCourseId());
        ?>
    <?php endif; ?>

    <section class="px-3 pt-3">
        <div class="row align-items-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <!-- Bg -->
                <div class="rounded-top-md">
                    <?php if(isset($course->courseDetails->image) && $course->courseDetails->image): ?>
                        <img class="h-100 img-fluid" src="<?php echo e(asset('/')); ?><?php echo e($course->courseDetails->image); ?>">
                    <?php else: ?>
                        <img class="h-100 img-fluid" src="<?php echo e(asset('frontend/images/Course_Default_Cover_Photo.jpg')); ?>">
                    <?php endif; ?>
                </div>
                <div class="container">
                    <div class="row">
                        <div id="show_profile">
                        </div>
                    </div>
                </div>
                <div class="card rounded-0 rounded-bottom  px-4  pt-2 pb-4 ">
                    <div class="d-flex align-items-end justify-content-between  ">
                        <div class="d-flex align-items-center">
                            <div class="me-2 position-relative d-flex justify-content-end align-items-end mt-n5">
                                
                                    <a class="rounded-circle" href="#" data-bs-toggle="dropdown" data-bs-display="static"
                                    aria-expanded="false">
                                     <div class="avatar avatar-indicators avatar-online" style="height: 5.0rem !important; width: 5.0rem !important;">
                                         <img alt="avatar" src="<?php echo e(auth()->user()->image ? asset(auth()->user()->image) : defaultUserImage()); ?>"
                                              class="rounded-circle">
                                     </div>
                                 </a>
                            </div>
                            <div class="">
                                <h2 class="mb-0"><?php echo e(auth()->user()->name ?? 'Student Name'); ?> </h2>
                                <p class=" mb-0 d-block"><?php echo e(auth()->user()->email ?? 'example@email.com'); ?></p>
                            </div>
                           
                        </div>
                     
                    </div>
                </div>

                

                <div id="popup" class="popup">
                    <span class="close-btn" id="close-btn">&times;</span>
                    <img class="popup-content" id="popup-img" src="">
                </div>
                
                <style>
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
                    
                </style>

            </div>
        </div>
    </section>
    
    <section class="">
        <div class="px-3 student_video_content">
            <div class="row mt-0 mt-md-3">
                <?php echo $__env->make('frontend.v2.pages.student.layout.student_sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="col-lg-9 col-md-9 col-12 col9">
                    <?php echo $__env->yieldContent('student_content'); ?>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script>
     $(document).on("click", "[id=profilePicture]", function(event) {
            event.preventDefault();
            const showPopupId = $(this).attr("id").replace("commentUserImage", "");
            const showPopup = $(this).attr("id").replace("popup", "");
            const $popup = $('#popup');
            const $popupImg = $('#popup-img');
            const $closeBtn = $('#close-btn');
            $popup.show();
            $popupImg.attr('src', $(this).attr('src'));

        })
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/pages/student/layout/student_layout.blade.php ENDPATH**/ ?>