<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/commentreplystyle.css')); ?>">

    


   
<link rel="stylesheet" href="<?php echo e(asset('frontend/youtube/css/player.css')); ?>" />

<link rel="stylesheet" href="<?php echo e(asset('frontend/youtube/css/plyr.css')); ?>" />

<script src="<?php echo e(asset('frontend/youtube/js/speedplyr.js')); ?>" type="module"></script>

<script src="<?php echo e(asset('frontend/youtube/js/plyr.js')); ?>" ></script>

<script src="<?php echo e(asset('frontend/youtube/js/plyrdev.js')); ?>"></script>

<script src="<?php echo e(asset('frontend/youtube/js/vidstack.js')); ?>" type="module"></script>



    <style>
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
          
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .video-active {
            color: #fff;
        }

        .video-active .border-1 {
            border: 1px solid #fff !important;
            color: #fff;
        }

        .video-active .float-end {
            border: 1px solid #fff !important;
        }

        .video-details a {
            -webkit-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            -moz-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            border-radius: 5px;
            padding: 10px !important;
        }

        @media only screen and (max-width: 992px) {
            .student_video_content {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }

            .single_video .paid_video {
                padding-left: 0;
                padding-right: 0;
            }

            .video_title {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .responsive_student_sidebar {
                padding-left: 1.2rem !important;
                padding-right: 1.2rem !important;
            }

            .comment__actions {
                gap: 10px !important;
            }
        }

        .user {
            flex: 0 0 var(--size);
            width: var(--size);
            height: var(--size);
            background-color: lightgrey;
            border-radius: 50%;
        }

        /* comment component */
        .comment {
            --size: 2rem;
            position: relative;
            display: flex;
            gap: 0.5rem;
        }

        .comment p {
            font-family: "Flow Circular", sans-serif;
            color: #9a9a9a;
        }

        @container style(--depth: 1) or style(--depth: 2) {
            .comment {
                --size: 1.5rem;
            }
        }

        .comment__actions {
            display: flex;
            gap: 1rem;
            padding-block: 4px;
            -webkit-padding-start: 1rem;
            padding-inline-start: 1rem;
        }

        .comment__actions a {
            text-decoration: none;
            color: #222;
            font-size: 14px;
            font-weight: bold;
        }

        .comment__body {
            display: table !important;
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            height: auto;
        }

        .comment__body {
            background-color: #f0f2f5;
            padding: 0.5rem;
            border-radius: 15px;
        }

        .comment__body>*+* {
            margin-top: 0.5rem;
        }

        @container style(--depth: 0) {
            li:has(ul)>.comment {
                position: relative;
            }

            li:has(ul)>.comment:before {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: calc(var(--size) + 8px);
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--depth: 1) {
            li:has(ul)>.comment {
                position: relative;
            }

            li:has(ul)>.comment:before {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: calc(var(--size) + 8px);
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--depth: 1) {
            li:not(:last-child) {
                position: relative;
            }

            li:not(:last-child):before {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: 0;
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }

            li {
                position: relative;
            }

            li:after {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: -2px;
                height: 20px;
                width: 10px !important;
                -webkit-border-start: 1px solid #bfbaba;
                border-inline-start: 1px solid #bfbaba;
                border-bottom: 1px solid #bfbaba;
                background: transparent;
                border-end-start-radius: 10px;
            }
        }

        @container style(--depth: 2) {
            li {
                position: relative;
            }

            li:after {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: -2px;
                height: 20px;
                width: 15px !important;
                -webkit-border-start: 1px solid #bfbaba;
                border-inline-start: 1px solid #bfbaba;
                border-bottom: 1px solid #bfbaba;
                background: transparent;
                border-end-start-radius: 10px;
            }

            li:not(:last-child):before {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: 0;
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--nested: true) {
            .comment {
                position: relative;
                padding-top: 4px;
            }

            li {
                -webkit-padding-start: 3rem;
                padding-inline-start: 3rem;
            }
        }



        strong {
            font-weight: bold;
        }


        .alert {
            background-color: color-mix(in hsl, yellow 20%, white);
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        #loading-on-reply {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
            /* Hidden by default */
        }

        #loading-on-reply-refresh {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
            /* Hidden by default */
        }

        .comment__body {
            display: table;
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            height: auto;
        }


        @container style(--nested: true) {
            .comment {
                position: relative;
                padding-top: 0px !important;
            }

            li {
                -webkit-padding-start: 2rem;
                padding-inline-start: 2rem;
            }
        }
    </style>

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
    </style>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="">
        <?php if($courses->count() > 0): ?>
            <div class="row">
                <div class="col-md-4 bg-light">
                    <div class="" style="margin: 10px; padding: 5px;">
                        <div class="row">
                            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-12">
                                    <div class="px-3 py-1 bg-primary text-white mb-2">
                                        <h4 class="mt-1"><?php echo e($course->title ?? ''); ?></h4>
                                    </div>
                                    <div class="">
                                        <?php $__currentLoopData = $course->videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($video->adminSeeComments->count() > 0): ?>
                                                <a href="<?php echo e(route('admin.single-video-comment', $video->id)); ?>">
                                                    <p class="fw-bolder p-1 mb-2 text-white rounded bg-success">
                                                        <i class="mdi mdi-play"></i> <?php echo e($video->title ?? ' '); ?> &nbsp;&nbsp;
                                                        <span class="fw-bold" style="color: #000">
                                                            <?php echo e($video->comments->count()); ?> Comments Here </span>
                                                    </p>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <?php if(!empty($playVideo) && $playVideo->adminSeeComments->count() > 0): ?>
                        <a href="<?php echo e(route('admin.remove-all-comment', $playVideo->id)); ?>"
                            class="float-end btn btn-danger btn-sm">X</a>
                        <div class="p-1 bg-primary text-white">
                            <h3 class="text-center d-inline-block"><?php echo e($playVideo->title ?? ' '); ?></h3>
                        </div>
                             
                         
                        <?php if($playVideo->video_type == 'vimeo'): ?>
                        <div class="video-container">
                            <?php echo $playVideo->link; ?>

                        </div>
                        <?php else: ?>
                              
                        <div id="mainVideoShow">
                        </div>

                        <?php endif; ?>

                        
                        <div id="videoComments">
                        </div>
                    <?php else: ?>
                        <h1 class="text-center mt-5">No Comment Found</h1>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-12">
                    <h1 class="text-center my-5">No Comment Found</h1>
                </div>
            </div>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        function adminReplayComment(id) {
            $("#adminReplayComment").modal('show')
            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }

        function replayButton(id) {
            $("#videoCommentReplay").modal('show')
            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }

        function maxShowVideo(count) {
            Swal.fire({
                title: 'Sorry!',
                text: `You have reached the maximum video view limit !`,
                icon: 'warning',
            })
        }

        $(document).on('submit', '#add_comment_form', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $('.submit_button').prop('type', 'button');
            $.ajax({
                url: url,
                type: 'post',
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $('#data_comment').html(data);
                    $('#collapseFive').collapse('show');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        $(document).on('submit', '#videocomment', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $('.submit_button').prop('type', 'button');
            $.ajax({
                url: url,
                type: 'post',
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $('#data_comment').html(data);
                    $('#collapseFive').collapse('show');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/compressorjs@1.1.1/dist/compressor.min.js"></script>


    <script>
        $(document).on('submit', '#video-on-reply', function(e) {
            e.preventDefault();

            // Show a loading indicator
            document.getElementById('loading-on-reply').style.display = 'inline';
            const url = $(this).attr('action');
            const form = this;

            // Disable submit button
            $('.submit_button').prop('type', 'button');

            // Get the file input and selected file
            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "video" to your actual file input name
            const file = fileInput.files[0];
            const message = form.querySelector('textarea[name="message"]').value;
            const commentable_id = form.querySelector('input[name="commentable_id"]').value;
            const videoid = form.querySelector('input[name="videoid"]').value;

            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '<?php echo e(csrf_token()); ?>'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentable_id', commentable_id); // Append message if needed
                        formData.append('videoid', videoid); // Append message if needed
                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST',
                                body: formData,
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('#videoComments').html(
                                    data); // Assuming you're updating video comments
                                $('#collapseFive').collapse('show');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    },
                    error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    },
                });
            } else {
                $.ajax({
                    url: url,
                    type: 'post',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        $('#videoComments').html(data);
                        $('#collapseFive').collapse('show');
                    },
                    error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key + '').html(error[0]);
                        });
                    }
                });
            }
        });

        $(document).on('submit', '#videoCommentUpdate', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $.ajax({
                url: url,
                type: 'post',
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $('#videoComments').html(data);
                    $('#collapseFive').collapse('show');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        function deleteVideo(event, deleteUrl) {
            event.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                            method: 'GET'
                        })

                        .then(response => {

                            if (response.ok) {


                                return response.json();
                            }
                            throw new Error('Network response was not ok.');
                        })
                        .then(data => {
                            if (data) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "Your file has been deleted.",
                                    icon: "success"
                                }).then(() => {
                                    $('#videoComments').html(data)
                                    $('#collapseFive').collapse('show');
                                });
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: "There was a problem deleting your file.",
                                    icon: "error"
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                title: "Error!",
                                text: "There was a problem deleting your file.",
                                icon: "error"
                            });
                        });
                }
            });
        }

        $(document).on('change', '.imageInputComplainReply', function(e) {
            e.preventDefault();
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReply').empty();
                    $('#imageContainerComplainReply').append(img);
                };
                reader.readAsDataURL(file);
            }
        });


        <?php if(!empty($playVideo) && $playVideo->adminSeeComments->count() > 0): ?>

            $(document).ready(function() {
                $('#videoComments').empty();
                $('#replyCommentData').empty();
                const url = "<?php echo e(route('admin.video.comments.refresh')); ?>";
                const videoId = <?php echo e($playVideo->id); ?>

                $.ajax({
                    url: url,
                    type: 'get',
                    data: {
                        'videoId': videoId
                    },
                    success: function(data) {
                        $('#videoComments').html(data);
                        // $('#collapseFive').css('display', 'block');
                        $('#collapseFive').collapse('show');
                    },
                    error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key + '').html(error[0]);
                        });
                    }
                });

            });




            //    Refresh Ajax

            $(document).on('click', '.refreshComment', function(e) {
                e.preventDefault();
                $('#videoComments').empty();
                $('#videoComments').append('');
                const url = $(this).attr('href');
                const videoId = <?php echo e($playVideo->id); ?>

                $.ajax({
                    url: url,
                    type: 'get',
                    data: {
                        'videoId': videoId
                    },
                    success: function(data) {
                        $('#videoComments').html('');
                        $('#videoComments').html(data);
                        $('#collapseFive').collapse('show');
                    },
                    error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key + '').html(error[0]);
                        });
                    }
                });
            });
        <?php endif; ?>


        $(document).on("click", "[id^=showCommentsForm]", function(e) {
            e.preventDefault();
            const commentId = $(this).attr("id").replace("showCommentsForm", "");
            $("#commentsFrom" + commentId).toggle();
        });

        $(document).on("click", "[id^=showCommentFormReply]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("showCommentFormReply", "");
            $("#commentsFromReply" + replyId).toggle();
        });


        $(document).on("click", "[id^=showCommentFormReplyData]", function(e) {
            e.preventDefault();
            const replyDataId = $(this).attr("id").replace("showCommentFormReplyData", "");
            $("#commentsReplyData" + replyDataId).toggle();
        });


        // Refresh Reply Data  End
        $(document).on("click", "[id^=showCommentsEditForm]", function(e) {
            e.preventDefault();
            const commentEditId = $(this).attr("id").replace("showCommentsEditForm", "");
            $("#commentsEditFromComment" + commentEditId).toggle();
        });

        $(document).on("click", "[id^=showCommentFormEdit]", function(e) {
            e.preventDefault();
            const commentEditIdOne = $(this).attr("id").replace("showCommentFormEdit", "");
            $("#commentsEditFrom" + commentEditIdOne).toggle();
        });


        $(document).on("click", "[id^=showCommentFormEditData]", function(e) {
            e.preventDefault();
            const commentEditIdTwo = $(this).attr("id").replace("showCommentFormEditData", "");
            $("#videocommentEditTwo" + commentEditIdTwo).toggle();
        });
        // Refresh Reply Edit 



        // Refresh Reply Edit End 



        // Edit Save Ajax Start
        $(document).on("submit", "[id^=complaintOnEdit]", function(e) {
            e.preventDefault();
            const videoCommentData = $(this).attr("id").replace("complaintOnEdit", "");

            const loadingElement = document.getElementById("loading-on-comment-reply" + videoCommentData);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            $(".submit_button").prop("type", "button");

            const form = $(this)[0];
            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "image" to your actual file input name
            const file = fileInput ? fileInput.files[0] : null; // Ensure fileInput exists before accessing files
            $(".submit_button").prop("type", "button");

            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea
            const message = hiddenInput ? hiddenInput.value : '';

            const commentId = form.querySelector('input[name="commentId"]').value;
            const videoId = form.querySelector('input[name="videoId"]').value;

            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '<?php echo e(csrf_token()); ?>'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentId', commentId); // Append message if needed
                        formData.append('videoId', videoId); // Append message if needed
                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST',
                                body: formData,
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('#videoComments').html(
                                    data); // Assuming you're updating video comments
                                $('#collapseFive').collapse('show');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    },
                    error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    },
                });
            } else {
                $.ajax({
                    url: url,
                    type: "post",
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        $("#videoComments").html(data);
                        $('#collapseFive').collapse('show');
                    },
                    error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $(".submit_button").prop("type", "submit");
                            $(".error_" + key + "").html(error[0]);
                        });
                    }
                });
            }
        });


        // Edit Save Ajax End



        //   Save Comment 
        $(document).on("submit", "[id^=complaint-on-reply]", function(e) {
            e.preventDefault();
            const videoCommentData = $(this).attr("id").replace("complaint-on-reply", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentData);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            const form = $(this)[0];
            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "image" to your actual file input name
            const file = fileInput ? fileInput.files[0] : null; // Ensure fileInput exists before accessing files
            $(".submit_button").prop("type", "button");

            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea
            const message = hiddenInput ? hiddenInput.value : '';

            const commentId = form.querySelector('input[name="commentId"]').value;
            const commentable_id = form.querySelector('input[name="commentable_id"]').value;
            const is_replay = form.querySelector('input[name="is_replay"]').value;
            const videoid = form.querySelector('input[name="videoid"]').value;

            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '<?php echo e(csrf_token()); ?>'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentId', commentId); // Append message if needed
                        formData.append('commentable_id', commentable_id); // Append message if needed
                        formData.append('videoid', videoid); // Append message if needed
                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST',
                                body: formData,
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('#videoComments').html(
                                    data); // Assuming you're updating video comments
                                $('#collapseFive').collapse('show');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    },
                    error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    },
                });
            } else {
                $.ajax({
                    url: url,
                    type: "post",
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        $("#videoComments").html(data);
                        $('#collapseFive').collapse('show');
                    },
                    error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $(".submit_button").prop("type", "submit");
                            $(".error_" + key + "").html(error[0]);
                        });
                    }
                });
            }
        });



        $(document).on("submit", "[id^=one-complaint-reply]", function(e) {
            e.preventDefault();
            const videoCommentReply = $(this).attr("id").replace("one-complaint-reply", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentReply);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            $(".submit_button").prop("type", "button");
            $.ajax({
                url: url,
                type: "post",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $("#videoComments").html('');
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $(".submit_button").prop("type", "submit");
                        $(".error_" + key + "").html(error[0]);
                    });
                }
            });
        });



        $(document).on("submit", "[id^=reply-on-complaint-two]", function(e) {
            e.preventDefault();

            const videoCommentReply = $(this).attr("id").replace("reply-on-complaint-two", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentReply);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            // $("#videoComments").empty();
            const url = $(this).attr("action");
            $(".submit_button").prop("type", "button");
            $.ajax({
                url: url,
                type: "post",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $(".submit_button").prop("type", "submit");
                        $(".error_" + key + "").html(error[0]);
                    });
                }
            });
        });
        //    Refresh Ajax End


        // Comment Message Script Start
        $(document).on("input", "[id^=textareaMessage]", function() {
            const textareaMessageId = $(this).attr("id").replace("textareaMessage", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessage" + textareaMessageId).html();
                $("#hiddenInput" + textareaMessageId).val(message);
            }
            let $editableDivEdit = $("#textareaMessage" + textareaMessageId);
            $editableDivEdit.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });


        $(document).on("input", "[id^=textareaMessageReply]", function() {
            const textareaMessageId = $(this).attr("id").replace("textareaMessageReply", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessageReply" + textareaMessageId).html();
                $("#hiddenInputReply" + textareaMessageId).val(message);
            }
            let $editableDivEditReply = $("#textareaMessageReply" + textareaMessageId);
            $editableDivEditReply.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });



        $(document).on("input", "[id^=textareaMessageData]", function() {
            const textareaMessageId = $(this).attr("id").replace("textareaMessageData", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessageData" + textareaMessageId).html();
                $("#hiddenInputReplyData" + textareaMessageId).val(message);
            }
            let $editableDivEditReply = $("#textareaMessageData" + textareaMessageId);
            $editableDivEditReply.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });
        // Comment Message Script End


        // Comment Message Reply Data Start 
        $(document).on("input", "[id^=textareaEditMessage]", function() {
            const textareaEditMessageId = $(this).attr("id").replace("textareaEditMessage", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessage" + textareaEditMessageId).html();
                $("#hiddenInputEdit" + textareaEditMessageId).val(message);
            }
            let $editableDivEdit = $("#textareaEditMessage" + textareaEditMessageId);
            $editableDivEdit.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });
        // Comment Message Reply Data Start End

        // Edit Comment Message Start
        $(document).on("input", "[id^=textareaEditCommentMessage]", function() {
            const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditCommentMessage", "");

            function HiddenEditInput() {
                const message = $("#textareaEditCommentMessage" + textareaEditCommentMessage).html();
                $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
            }
            let $editableDivEdit = $("#textareaEditMessage" + textareaEditCommentMessage);
            $editableDivEdit.on("input", textareaEditCommentMessage);
            HiddenEditInput();
        });




        $(document).on("input", "[id^=textareaEditMessageReply]", function() {
            const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditMessageReply", "");

            function HiddenEditInput() {
                const message = $("#textareaEditMessageReply" + textareaEditCommentMessage).html();
                $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
            }
            HiddenEditInput();
        });

        $(document).on("input", "[id^=textareaEditMessageData]", function() {
            const textareaCommentMessage = $(this).attr("id").replace("textareaEditMessageData", "");

            function HiddenEditInput() {
                const message = $("#textareaEditMessageData" + textareaCommentMessage).html();
                $("#hiddenInputEditData" + textareaCommentMessage).val(message);
            }
            HiddenEditInput();
        });


        // Edit Comment Message End 

        // Comment Reply Image Show Start
        $(document).on("change", "[id^=replycommentImage]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageId = $(this).attr("id").replace("replycommentImage", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReply' + textareaImageId).empty();
                    $('#imageContainerComplainReply' + textareaImageId).append(img);
                };
                reader.readAsDataURL(file);
            }
        });




        $(document).on("change", "[id^=imageReplyChield]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreply = $(this).attr("id").replace("imageReplyChield", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReplyOne' + textareaImageIdreply).empty();
                    $('#imageContainerComplainReplyOne' + textareaImageIdreply).append(img);
                };
                reader.readAsDataURL(file);
            }
        });




        $(document).on("change", "[id^=imageReplyreplyData]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwoData = $(this).attr("id").replace("imageReplyreplyData", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReplyData' + textareaImageIdreplyTwoData).empty();
                    $('#imageContainerComplainReplyData' + textareaImageIdreplyTwoData).append(img);
                };
                reader.readAsDataURL(file);
            }
        });





        $(document).on("change", "[id^=editImageReplyData]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const imageIdreplyTwoData = $(this).attr("id").replace("editImageReplyData", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#ContainerComplainReplyUpdate' + imageIdreplyTwoData).empty();
                    $('#ContainerComplainReplyUpdate' + imageIdreplyTwoData).append(img);
                };
                reader.readAsDataURL(file);
            }
        });

        // Comment Reply Image Show End

        // Comment Show Image Show Start



        $(document).on("change", "[id^=editImageReply]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdReply = $(this).attr("id").replace("editImageReply", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdReply).empty();
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdReply).append(img);
                };
                reader.readAsDataURL(file);
            }
        });





        $(document).on("change", "[id^=imageReplyEditOne]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwo = $(this).attr("id").replace("imageReplyEditOne", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdreplyTwo).empty();
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdreplyTwo).append(img);
                };
                reader.readAsDataURL(file);
            }
        });

        $(document).on("click", "[id^=commentUserImage]", function(event) {
            const showPopupId = $(this).attr("id").replace("commentUserImage", "");
            const showPopup = $(this).attr("id").replace("popup", "");
            const $popup = $('#popup');
            const $popupImg = $('#popup-img');
            const $closeBtn = $('#close-btn');
            $popup.show();
            $popupImg.attr('src', $(this).attr('src'));

        })

        $(document).on("click", "[id^=commentImage]", function(event) {
            event.preventDefault();



            const showPopupCommentId = $(this).attr("id").replace("commentImage", "");
            const showPopupComment = $(this).attr("id").replace("popup", "");


            const $popupComment = $('#popup');
            const $popupCommentImg = $('#popup-img');
            const $closeBtnComment = $('#close-btn');



            $popupComment.show();
            $popupCommentImg.attr('src', $(this).attr('src'));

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

        $(document).on('click', '.custom-accordion-title', function(e) {
         e.preventDefault();
                // Find the chevron icon within the clicked title
                var icon = $(this).find('.accordion-arrow');

               
                // Toggle the chevron icon class
                if (icon.hasClass('mdi-chevron-down')) {
                    icon.removeClass('mdi-chevron-down').addClass('mdi-chevron-up');
                } else {
                    icon.removeClass('mdi-chevron-up').addClass('mdi-chevron-down');
                }
            });
        
        // Comment Show Image Show End


    </script>



<?php if(!empty($playVideo) && $playVideo->adminSeeComments->count() > 0): ?>  
 
<script>
     $(document).ready(function() {
        $('#videoComments').empty();
        $('#replyCommentData').empty();
        const url = "<?php echo e(route('admin.video-comment.load.video')); ?>";
        const videoId = <?php echo e($playVideo -> id); ?>

        $.ajax({
            url: url
            , type: 'get'
            , data: {
                'videoId': videoId
            }
            , success: function(data) {
                $('#mainVideoShow').html(data);
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $('.submit_button').prop('type', 'submit');
                    $('.error_' + key + '').html(error[0]);
                });
            }
        });
    });
</script>

<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/pages/video_comment/all_comments.blade.php ENDPATH**/ ?>