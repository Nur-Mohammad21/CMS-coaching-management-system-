<style>
    /* General container styles for responsive design */
    .video-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        /* 16:9 Aspect Ratio */
        height: 0;
        overflow: hidden;
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    /* Responsive adjustments for the text and layout */
    @media (max-width: 767px) {
        .text-center {
            text-align: center !important;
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
        }

        /* Adjust grid columns or flex items */
        .row>[class*='col-'] {
            margin-bottom: 5px;
            /* Reduce spacing between rows */
        }

        /* Reduce padding around the main container */
        .container {
            padding: 10px;
        }
    }

</style>

<section class="py-5 justify-content-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h3 class="mb-2"> আমাদের কথা </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-2">
                <div class="video-container">
                    <iframe class="rounded" {!! get_setting('our_youtube_message') !!} allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-md-6">
                <p class="">{!! get_setting('our_home_description') !!}</p>
            </div>
        </div>
    </div>
</section>
