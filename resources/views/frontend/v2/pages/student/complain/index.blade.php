<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ensiner Educare || Complain</title>
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/ensiner_logo.png') }}">
    <link rel="stylesheet"
        href="{{ asset('frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css') }}">
    <link href="{{ asset('frontend/fonts/feather/feather.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/libs/bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/libs/@mdi/font/css/materialdesignicons.min.css') }}"
        rel="stylesheet" />
    <link href="{{ asset('frontend/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/theme.min.css') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="{{ asset('frontend/libs/tiny-slider/dist/tiny-slider.css') }}" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-treeview/1.2.0/bootstrap-treeview.min.css" />

    <script src="{{ asset('frontend/libs/jquery/dist/jquery.min.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('frontend/css/commentreplystyle.css') }}">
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



            .comment__actions_third {

                gap: 7px !important;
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
                width: 28px;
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
                width: 28px;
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

        .wrapper {
            max-width: 700px;
            margin: 1rem auto;
            padding: 1rem;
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


        /* .comment__actions {
 
            font-size: 14px !important;
        } */

        .scrollbar {
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 25px;
        }
    </style>
</head>

<body style="overflow:hidden;">


    <div id="popup" class="popup">
        <span class="close-btn" id="close-btn">&times;</span>
        <img class="popup-content" id="popup-img" src="">
    </div>
    {{-- popup Image End --}}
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

    <div class="" style="">
        <div class="row">
            <div class="col-md-5 mx-auto scrollbar" id="style-3" style="overflow-y: scroll;min-height: 100vh;">
                <div class="px-3 py-2"
                    style="background: linear-gradient(to right, #000000, #434343); color: white; border-radius: 10px; animation: changeColor 10s infinite;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="mt-3" style="text-align: justify !important;">
                            <h3 class="text-dark font-weight-bold d-inline"
                                style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); display: inline; color: black;">
                                Dear, Please submit your valuable complaints regarding our service. Feel free to share
                                any issues with us!
                            </h3>

                        </div>
                    </div>
                </div>
                <style>
                    @keyframes changeColor {
                        0% {
                            background: linear-gradient(to right, #693030, #ebcece);
                        }

                        25% {
                            background: linear-gradient(to right, #ff4e50, #f9d423);
                        }

                        50% {
                            background: linear-gradient(to right, #36d1dc, #5b86e5);
                        }

                        75% {
                            background: linear-gradient(to right, #ffafbd, #ffc3a0);
                        }

                        100% {
                            background: linear-gradient(to right, #746464, #73fc24);
                        }
                    }
                </style>

                <div class="p-2 bg-white mb-2">
                    {{-- <div class=" fw-bold" style="text-align: center;">
                        <p id="complainBox" class="btn btn-primary">Create Complain</p>
                        <div id="complainBox" class="btn btn-primary">C</div>

                    </div> --}}
                    <div class="container">
                        <div class="row">
                            <div class="col-12 text-right">
                                <a href="{{ route('student.dashboard') }}"
                                    class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go
                                    Back</a>
                            </div>
                            <div class="col-12 text-center">
                                <p id="complainBox" class="btn btn-primary">Create Complain</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12" id="complainForm" style="display: none;">
                    <div class="card">
                        <div class="card-header">
                            <h3>Create Your Post</h3>
                        </div>
                        <div class="card-body">
                            <form id="complaint-form" action="{{ route('student.complain.store') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <div class="form-check form-radio-info mb-2">
                                        <input type="radio" id="type-1" name="type"
                                            value="Lecture Video / Exam Solve Video"
                                            class="form-check-input border border-secondary" checked>
                                        <label class="form-check-label label-hand" for="type-1">Lecture Video /
                                            Exam Solve Video</label>
                                    </div>
                                </div>
                                <div id="imageContainerComplain" style="width: 100px; height: auto;">
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-radio-info mb-2">
                                        <input type="radio" id="type-2" name="type" value="Exam Link"
                                            class="form-check-input border border-secondary">
                                        <label class="form-check-label label-hand" for="type-2">Exam Link</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-radio-info mb-2">
                                        <input type="radio" id="type-3" name="type"
                                            value="Publications (Lecture Sheet / Books)"
                                            class="form-check-input border border-secondary">
                                        <label class="form-check-label label-hand" for="type-3">Publications
                                            (Lecture Sheet / Books)</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-radio-info mb-2">
                                        <input type="radio" id="type-4" name="type"
                                            value="Technical / Payment Issue"
                                            class="form-check-input border border-secondary">
                                        <label class="form-check-label label-hand" for="type-4">Technical /
                                            Payment Issue</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-radio-info mb-2">
                                        <input type="radio" id="type-5" name="type" value="Others"
                                            class="form-check-input border border-secondary">
                                        <label class="form-check-label label-hand" for="type-5">Others</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Complain Details</label>
                                    <textarea class="form-control border border-dark @error('description') is-invalid @enderror" name="message"
                                        id="message" rows="3">{!! old('description') !!}</textarea>
                                    @error('message')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                <div id="imageContainerComplainF" style="width: 100px; height: auto;">
                                </div>

                                <div class="my-3">
                                    <label for="imageCommentComplain">

                                        <i class="mdi mdi-image mdi-24px"></i>
                                        <input type="file" id="imageCommentComplain" name="image"
                                            class="hidden image-upload sr-only imageInputComplain" hidden>
                                    </label>

                                    <button type="submit" class="btn btn-primary btn-sm float-end">Submit</button>

                                </div>
                                <div style="text-align: right !important;">
                                    <img id="loading-spinner" src="{{ asset('img/VAyR.gif') }}" alt=""
                                        style="height: 40px; width: 40px; display: none;">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div id="videoComments">
                </div>
            </div>
        </div>
    </div>
    </div>


    <script src="{{ asset('frontend/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <!-- Theme JS -->
    <script src="{{ asset('frontend/js/theme.min.js') }}"></script>
    <script src="{{ asset('frontend/libs/tiny-slider/dist/min/tiny-slider.js') }}"></script>
    <script src="{{ asset('frontend/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/libs/tippy.js/dist/tippy-bundle.umd.min.js') }}"></script>
    <script src="{{ asset('frontend/js/vendors/tnsSlider.js') }}"></script>
    <script src="{{ asset('frontend/js/vendors/tooltip.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('frontend/js/vendors/editor.js') }}"></script>

    <script src="{{ asset('frontend/js/imageupload.js') }}"></script>

    <script type="text/javascript" charset="utf8"
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-treeview/1.2.0/bootstrap-treeview.min.js"></script>

    <script>
        $('#complainBox').on('click', function() {
            $('#complainForm').toggle();
        });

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


        @if (get_setting('website_context_menu'))
            document.addEventListener('contextmenu', function(event) {
                event.preventDefault();
            });
        @endif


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
                    $('#data_comment').html(data)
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
                    $('#data_comment').html(data)
                    $('#collapseFive').css('display', 'block');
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

    <script>
        $(document).on('submit', '#video-on-reply', function(e) {
            e.preventDefault();
            document.getElementById('loading-on-reply').style.display = 'inline';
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
                    $('#videoComments').html(data);
                    $('#collapseFive').css('display', 'block');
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
                    $('#videoComments').html(data)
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



        $(document).on('submit', '#complaint-form', function(e) {
            e.preventDefault();

            const loadingElement = document.getElementById("loading-spinner");
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr('action');
            $.ajax({
                url: url,
                type: 'post',
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $('#videoComments').html(data)
                    $('#complainForm').css('display', 'none');
                    $('#message').val('');
                    const loadingElementSuccess = document.getElementById("loading-spinner");
                    if (loadingElementSuccess) {
                        loadingElementSuccess.style.display = "none";
                    }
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
                                    $('#collapseFive').css('display', 'block');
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
            alert('added');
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

        $(document).ready(function() {
            $('#videoComments').empty();
            $('#replyCommentData').empty();
            const url = "{{ route('student.complain.comment.refresh') }}";
            $.ajax({
                url: url,
                type: 'get',

                success: function(data) {
                    $('#videoComments').html(data);
                    $('#collapseFive').css('display', 'block');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            })
        });

        //    Refresh Ajax

        $(document).on('click', '.refreshComment', function(e) {
            e.preventDefault();
            $('#videoComments').empty();
            $('#videoComments').append('');
            const url = $(this).attr('href');
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $('#videoComments').html('');
                    $('#videoComments').html(data);
                    $('#collapseFive').css('display', 'block');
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


        // Refresh Reply Data 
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
            $.ajax({
                url: url,
                type: "post",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $("#videoComments").html(data);
                    $("#collapseFive").css("display", "block");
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
                    $("#collapseFive").css("display", "block");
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
                    $("#videoComments").html(data);
                    $("#collapseFive").css("display", "block");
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
                    $("#collapseFive").css("display", "block");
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


        $(document).on("change", "[id=imageCommentComplain]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently

            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container


                    $('#imageContainerComplainF').empty();
                    $('#imageContainerComplainF').append(img);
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
        // Comment Show Image Show End
    </script>
</body>
</html>
