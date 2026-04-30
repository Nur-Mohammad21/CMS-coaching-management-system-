<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo e(config('app.name')); ?> || <?php echo $__env->yieldContent('title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
    <meta content="Coderthemes" name="author">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
    <meta http-equiv="Permissions-Policy" content="interest-cohort=()">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('frontend/images/Ensiner_Admin_logo.png')); ?>">
    <style>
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
    <?php echo $__env->make('backend.admin.includes.header_links', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false, "leftSidebarCondensed":false, "leftSidebarScrollable":false,"darkMode":false, "showRightSidebarOnStart": true}'>
<div class="wrapper">
    
    <div id="popup" class="popup">
        <span class="close-btn" id="close-btn">&times;</span>
        <img class="popup-content" id="popup-img" src="">
    </div>


<?php echo $__env->make('sweetalert::alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('backend.admin.includes.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="caaontent-page">
        
        
            <?php echo $__env->yieldContent('content'); ?>
        
    </div>
    <div class="text-center" style="background-color: black;padding: 15px 20px;">
        <p>Copyright &copy; Ensiner Educare. All Rights Reserved</p>
    </div>
</div>
<?php echo $__env->yieldContent('modal'); ?>

<?php echo $__env->make('backend.admin.includes.script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/layouts/app.blade.php ENDPATH**/ ?>