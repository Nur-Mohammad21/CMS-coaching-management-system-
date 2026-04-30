<section class="justify-content-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center"
                style="background-color: black;color: white;    border-radius: 10px;">
                <p style=" font-weight: bold;text-align: center !important;font-size: 32px;" class="mb-2">
                    আমাদের কথা
                </p>
            </div>
        </div>
        <div class="row">
            <!-- Video Container -->
            <div class="col-md-6 mb-2">
                <img src="<?php echo e(asset($aboutImage->value)); ?>" alt="About Image" class="img-thumbnail" width="100%">

            </div>
            <!-- Description Container -->
            <div class="col-md-6 mcontent" style="background-color: red;>
                <div class="description-container" style="height: 100%; overflow-y: auto;">

                    <p class="m-0 big-text "><?php echo get_setting('our_home_description'); ?></p>

                </div>
            </div>
        </div>
    </div>
</section>

<style>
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


    /* Responsive adjustments for the text and layout */
    @media (max-width: 767px) {
        .text-center {
            text-align: center !important;
        }

        .mcontent {
            margin-top: 10px;
            ;
        }

        .mb-2 {
            margin-bottom: 1rem !important;
        }

        .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    /* Ensure long text wraps properly */
    p {
        word-wrap: break-word;
        /* Break words if too long */
        word-break: break-word;
        /* Ensure compatibility for older browsers */
        overflow-wrap: break-word;
        /* Modern standard for text wrapping */
        white-space: normal;
        /* Allow normal wrapping */
        text-align: justify !important;

    }

    /* Add padding for better readability */
    p,
    div {
        padding: 1px;
    }

    /* Mobile-specific adjustments */
    @media (max-width: 767px) {
        p {
            /* Adjust font size for mobile readability */
            line-height: 1.5;
            /* Add spacing for better layout */
        }
    }

    /* General styling for headings and sections */
    /* h3,
    h4,
    p {
        margin: 0;
        padding: 0;
    } */

    /* Adjust spacing specifically for mobile devices */
    @media (max-width: 767px) {

        /* Reduce spacing between text and elements */
        .text-container {
            margin: 0;
            padding: 5px 0;
            /* Smaller padding for better fit */
        }

        /* Reduce font size and line height for compact layout */
        h3,
        h4 {
            font-size: 16px;
            /* Smaller headings */
            line-height: 1.2;
        }

        p {
            font-size: 16px;
            /* Adjust paragraph font size */
            line-height: 1.4;
            text-align: justify;
        }

        /* Adjust grid columns or flex items */
        .row>[class*='col-'] {
            margin-bottom: 0px;
            /* Reduce spacing between rows */
        }


    }

    .big-text {
        font-size: 1.25rem;
        /* Larger text */
        line-height: 1.6;
        /* Better readability */
    }





    /* Mobile-Specific Adjustments */
    @media (max-width: 767px) {

        /* Adjust spacing between elements */
        .mb-2,
        .p-3 {
            margin: 0 !important;
            padding: 5px !important;
        }

        /* Adjust font size and line height */
        .big-text {
            font-size: 1rem;
            /* Smaller text */
            line-height: 1.4;
            /* Adjust line spacing */
        }

        /* Reduce extra space around the container */

        /* Video Container: Ensure no unnecessary space */
        .video-container {
            padding-bottom: 50%;
            /* Adjust aspect ratio */
            min-height: auto;
            /* Dynamic height */
        }

        /* Description container */
        /* .description-container {
        height: auto !important;
        padding: 5px;
    } */

        /* Force flex column layout */

        /* Ensure proper wrapping of text */
        p {
            font-size: 14px !important;
            margin-bottom: 5px;
            line-height: 1.5;
        }
    }
</style>
<?php /**PATH C:\xampp\htdocs\marinevoyagebd\resources\views/frontend/v2/components/home/about_us.blade.php ENDPATH**/ ?>