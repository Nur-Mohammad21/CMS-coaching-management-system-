<!DOCTYPE html>
<html class="html" lang="en-US">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <meta name="description" content="SSC, HSC, Engineering, Medical & University Admission Aspirant students start Learning with Ensiner from today. Ensiner is your ultimate destination for the most sought-after online courses, tailored specifically for HSC , SSC , School Level students along-with Engineering , Medical & University Admission" />

    <meta name="keywords" content="SSC, HSC, Science, Education, Admission, Ensiner, Medical, Engineering, Educare, LMS, Learning, SSC, HSC, Medical, BUET, RUET, CUET, Engineering, Dhaka University, Rajshahi University, Khulna Universit, ACS, Udvash, Bondi pathshala, SSC Physics , HSC Physics Oncline Course , Chemistery, Biology, Math Onliner Course, NDC Admission, Holycross Admission, BUET Circular, How to admit in Buet, Best online courses for S.S.C students in Bangladesh, H.S.C online coaching Bangladesh" />
    <meta name="author" content="Ensier" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />

    <?php if(Request::is('/')): ?>
    <title> Home - <?php echo e(config('app.name')); ?> SSC,HSC,Engineering,Medical & University Admission</title>
    <?php else: ?>
    <title><?php echo e(config('app.name')); ?> || <?php echo $__env->yieldContent('title'); ?></title>
    <?php endif; ?>

    <?php if(Request::is('/')): ?>
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Ensiner" />
    <meta property="og:title" content="SSC,HSC,Engineering,Medical & University Admission Aspirant students শেখার নতুন অধ্যায় আজই শুরু করো Ensiner এর সাথে. 
Ensiner is your ultimate destination for the most sought-after online courses, tailored specifically for HSC , SSC , School Level students along-with Engineering , Medical & University Admission Aspirant students. The word Ensiner means “To Teach with Perfection”. We Reflect these meaning in our actions.  We pride ourselves on delivering top-notch online education support, designed to prepare you for future challenges and competitions with confidence. With a commitment to excellence, we empower students to achieve their academic goals and unlock their full potential. Currently, over milion students across Bangladesh are learning, growing, and thriving with us. Join Ensiner Educare, trust in our expertise, and take the next step toward a brighter future. Together, let’s move forward and achieve greatness. 
Ensiner: Empowering Next-gen Students with Innovative Networks for Educational Reform." />
    <meta property="og:description" content="SSC,HSC,Engineering,Medical & University Admission Aspirant students শেখার নতুন অধ্যায় আজই শুরু করো Ensiner এর সাথে. 
Ensiner is your ultimate destination for the most sought-after online courses, tailored specifically for HSC , SSC , School Level students along-with Engineering , Medical & University Admission Aspirant students. The word Ensiner means “To Teach with Perfection”. We Reflect these meaning in our actions.  We pride ourselves on delivering top-notch online education support, designed to prepare you for future challenges and competitions with confidence. With a commitment to excellence, we empower students to achieve their academic goals and unlock their full potential. Currently, over milion students across Bangladesh are learning, growing, and thriving with us. Join Ensiner Educare, trust in our expertise, and take the next step toward a brighter future. Together, let’s move forward and achieve greatness. 
Ensiner: Empowering Next-gen Students with Innovative Networks for Educational Reform." />
    <meta property="og:url" content="https://ensiner.com" />
    <meta property="og:image" content="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?>" />
    <meta property="og:image:width" content="2560" />
    <meta property="og:image:height" content="1931" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:alt" content="ensiner_logo" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="SSC,HSC,Engineering,Medical & University Admission Aspirant students শেখার নতুন অধ্যায় আজই শুরু করো Ensiner এর সাথে. 
Ensiner is your ultimate destination for the most sought-after online courses, tailored specifically for HSC , SSC , School Level students along-with Engineering , Medical & University Admission Aspirant students. The word Ensiner means “To Teach with Perfection”. We Reflect these meaning in our actions.  We pride ourselves on delivering top-notch online education support, designed to prepare you for future challenges and competitions with confidence. With a commitment to excellence, we empower students to achieve their academic goals and unlock their full potential. Currently, over milion students across Bangladesh are learning, growing, and thriving with us. Join Ensiner Educare, trust in our expertise, and take the next step toward a brighter future. Together, let’s move forward and achieve greatness. 
Ensiner: Empowering Next-gen Students with Innovative Networks for Educational Reform." />
    <meta name="twitter:description" content="SSC,HSC,Engineering,Medical & University Admission Aspirant students শেখার নতুন অধ্যায় আজই শুরু করো Ensiner এর সাথে. 
Ensiner is your ultimate destination for the most sought-after online courses, tailored specifically for HSC , SSC , School Level students along-with Engineering , Medical & University Admission Aspirant students. The word Ensiner means “To Teach with Perfection”. We Reflect these meaning in our actions.  We pride ourselves on delivering top-notch online education support, designed to prepare you for future challenges and competitions with confidence. With a commitment to excellence, we empower students to achieve their academic goals and unlock their full potential. Currently, over milion students across Bangladesh are learning, growing, and thriving with us. Join Ensiner Educare, trust in our expertise, and take the next step toward a brighter future. Together, let’s move forward and achieve greatness. 
Ensiner: Empowering Next-gen Students with Innovative Networks for Educational Reform." />
    <meta name="twitter:image" content="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?>" />
    <?php endif; ?>
    <?php echo $__env->yieldContent('meta'); ?>

    <script>
        // Render blocking JS:
        if (localStorage.theme) document.documentElement.setAttribute("data-theme", localStorage.theme);

    </script>
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('frontend/images/Ensiner_Admin_logo.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/')); ?>frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <!-- Libs CSS -->
    <link href="<?php echo e(asset('/')); ?>frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="<?php echo e(asset('/')); ?>frontend/fonts/font-awesome/all.css" rel="stylesheet">
    <link href="<?php echo e(asset('/')); ?>frontend/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="<?php echo e(asset('/')); ?>frontend/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="<?php echo e(asset('/')); ?>frontend/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('/')); ?>frontend/css/theme.min.css">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <link href="<?php echo e(asset('/')); ?>frontend/libs/tiny-slider/dist/tiny-slider.css" rel="stylesheet">


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-LWWJ4Z3LLC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-LWWJ4Z3LLC');

    </script>




    <?php echo $__env->yieldContent('style'); ?>
    <style>
        .navbar-image {
            width: 100px;
            margin-right: 30px;
        }

        .course-image {
            height: 200px;
        }

        .course-image img {
            height: 100%;
        }

        /* .replay-comment-border:before{
            content: "";
            border-left: 1.5px solid #cbd5e1;
            padding-left: 10px;
            border-radius: 0 0 0 50px;
            position: absolute;
            height: 152px;
            top: -29px;
            left: -10px;
        } */

    </style>
    <?php if( get_setting('website_content_copy')): ?>
    <style>
        body {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

    </style>
    <?php endif; ?>
    <?php if(get_setting('page_loader')): ?>
    <style>
        .main-wrapper {
            position: relative;
            height: 100vh;
            overflow-y: hidden;
        }

        .page-loader {
            width: 100%;
            height: 100vh;
            position: absolute;
            background: #272727;
            z-index: 1000;
        }

        .page-loader .txt {
            color: #666;
            text-align: center;
            top: 40%;
            position: relative;
            text-transform: uppercase;
            letter-spacing: 0.3rem;
            font-weight: bold;
            line-height: 1.5;
        }

        /* SPINNER ANIMATION */
        .spinner {
            position: relative;
            top: 35%;
            width: 80px;
            height: 80px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 100%;
            -webkit-animation: sk-scaleout 1s infinite ease-in-out;
            animation: sk-scaleout 1s infinite ease-in-out;
        }

        @-webkit-keyframes sk-scaleout {
            0% {
                -webkit-transform: scale(0);
            }

            100% {
                -webkit-transform: scale(1);
                opacity: 0;
            }
        }

        @keyframes sk-scaleout {
            0% {
                -webkit-transform: scale(0);
                transform: scale(0);
            }

            100% {
                -webkit-transform: scale(1);
                transform: scale(1);
                opacity: 0;
            }
        }

    </style>
    <?php endif; ?>
    <?php if(get_setting('slider_arrow')): ?>

    <?php endif; ?>
    <meta name="google-site-verification" content="P-E1CaeQlV_tGObookQFFjkxtk3AK8PHUyIoTXpoZHA" />
</head>

<body>
    
    <div class="main-wrapper">
        <main>
            <?php if(get_setting('page_loader')): ?>
            <!-- PAGE LOADER : PLACE RIGHT AFTER BODY TAG -->
            <div class="page-loader">
                <div class="spinner"></div>
            </div>
            <?php endif; ?>
            <!-- Navbar -->
            <?php echo $__env->make('frontend.v2.includes.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- Page Content -->
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php echo $__env->make('frontend.v2.includes.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <!-- Scripts -->

    <!-- Libs JS -->
    <script src="<?php echo e(asset('/')); ?>frontend/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/libs/simplebar/dist/simplebar.min.js"></script>


    <script src="<?php echo e(asset('/')); ?>frontend/js/theme.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/libs/tiny-slider/dist/min/tiny-slider.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/libs/tippy.js/dist/tippy-bundle.umd.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/js/vendors/tnsSlider.js"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/js/vendors/tooltip.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="<?php echo e(asset('vendor/sweetalert/sweetalert.all.js')); ?>"></script>
    <script src="<?php echo e(asset('/')); ?>frontend/js/vendors/editor.js"></script>

    <?php echo $__env->make('sweetalert::alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script>
        $(document).ready(function() {


            let deferredPrompt;
            const addToHomeScreenButton = document.getElementById('addToHomeScreen');

            window.addEventListener('beforeinstallprompt', (e) => {
                // Prevent the mini-infobar from appearing on mobile
                e.preventDefault();
                // Save the event for later use
                deferredPrompt = e;
                // Show the button
                addToHomeScreenButton.style.display = 'block';

                addToHomeScreenButton.addEventListener('click', () => {
                    // Show the prompt
                    deferredPrompt.prompt();
                    // Wait for the user to respond to the prompt
                    deferredPrompt.userChoice.then((choiceResult) => {
                        console.log(choiceResult.outcome);
                        if (choiceResult.outcome === 'accepted') {
                            console.log('User added to home screen');
                        }
                        deferredPrompt = null;
                        addToHomeScreenButton.style.display = 'none';
                    });
                });
            });

            // $('#addToHomeScreen').on('click', function() {

            //     alert('ssss');

            //     deferredPrompt.prompt();
            //     deferredPrompt.userChoice.then(function(choiceResult) {
            //         if (choiceResult.outcome === 'accepted') {
            //             console.log('User added to home screen');
            //         } else {
            //             console.log('User dismissed the prompt');
            //         }
            //         deferredPrompt = null;
            //     });
            // });


            // let deferredPrompt;

            // $(window).on('beforeinstallprompt', function(e) {
            //     e.preventDefault();
            //     deferredPrompt = e;

            //     $('#addToHomeScreen').on('click', function() {

            //         alert('sssss');

            //         deferredPrompt.prompt();
            //         deferredPrompt.userChoice.then(function(choiceResult) {
            //             if (choiceResult.outcome === 'accepted') {
            //                 console.log('User added to home screen');
            //             } else {
            //                 console.log('User dismissed the prompt');
            //             }
            //             deferredPrompt = null;
            //         });
            //     });


            // });

            // let deferredPrompt;

            // $(window).on('beforeinstallprompt', function(e) {
            //     // Prevent the default prompt
            //     e.preventDefault();
            //     deferredPrompt = e;

            //     // Show the "Add to Home Screen" button
            //     $('#addToHomeScreen').show();

            //     // When the user clicks the "Add to Home Screen" button
            //     $('#addToHomeScreen').on('click', function() {
            //         // Trigger the install prompt
            //         deferredPrompt.prompt();


            //         console.log('sssssssss f');

            //         // Wait for the user's response
            //         deferredPrompt.userChoice.then(function(choiceResult) {
            //             if (choiceResult.outcome === 'accepted') {
            //                 console.log('User accepted the install prompt');
            //             } else {
            //                 console.log('User dismissed the install prompt');
            //             }
            //             deferredPrompt = null;

            //             // Optionally, hide the button after the prompt
            //             $('#addToHomeScreen').hide();
            //         });
            //     });
            // });

        });

    </script>


    <?php if(get_setting('website_context_menu')): ?>
    <script>
        document.addEventListener('contextmenu', function(event) {
            event.preventDefault();
        });

    </script>
    <?php endif; ?>
    <?php if(get_setting('page_loader')): ?>
    <script>
        $(window).on('load', function() {
            setTimeout(function() { // allowing 3 secs to fade out loader
                $('.page-loader').fadeOut('slow');
                $(".main-wrapper").css({
                    'overflow-y': "scroll"
                });
            }, 1000);
        });

    </script>
    <?php endif; ?>

    <script>
        const Toast = Swal.mixin({
            toast: true
            , position: 'top-end'
            , showConfirmButton: false
            , isDismissed: true
            , timer: 1000
            , timerProgressBar: false
            , didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })


        $(document).ready(function() {
            const $thumbnail = $('#profilePicture');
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

        document.addEventListener('keydown', function(event) {
            if ((event.ctrlKey || event.metaKey) && event.key === 'p') {
                event.preventDefault(); // Prevent the print action
                // alert('Printing is disabled on this page.');
            }
        });




        $(document).ready(function() {
            // Form submission validation
            $('#contactForm').on('submit', function(event) {
                const emailInput = $('#email').val();
                const validDomains = /@(gmail\.com|yahoo\.com|hotmail\.com|outlook\.com)$/;
                const errorMessage = $('#error-message');

                // Check if the email matches the allowed domains
                if (!validDomains.test(emailInput)) {
                    event.preventDefault(); // Prevent form submission
                    errorMessage.show(); // Show error message
                } else {
                    errorMessage.hide(); // Hide error message
                }
            });

            // Open modal when clicking the contact button
            $('#contactButton').on('click', function() {
                $('#contactModal').css('display', 'flex');
            });

            // Close modal when clicking the close button
            $('.close').on('click', function() {
                $('#contactModal').css('display', 'none');
            });

            // Close modal if clicking outside the modal content
            $(window).on('click', function(event) {
                if ($(event.target).is('#contactModal')) {
                    $('#contactModal').css('display', 'none');
                }
            });
        });

    </script>
    <?php echo $__env->yieldContent('script'); ?>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/layout/app.blade.php ENDPATH**/ ?>