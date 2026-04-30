@extends('frontend.v2.pages.student.layout.student_layout')




@section('style')
<link rel="stylesheet" href="{{ asset('frontend/css/commentreplystyle.css') }}">




{{-- youtube video css js code Start --}}
   
<link rel="stylesheet" href="{{ asset('frontend/youtube/css/player.css') }}" />

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/plyr.css') }}" />

<script src="{{ asset('frontend/youtube/js/speedplyr.js') }}" type="module"></script>

<script src="{{ asset('frontend/youtube/js/plyr.js') }}" ></script>

<script src="{{ asset('frontend/youtube/js/plyrdev.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/vidstack.js') }}" type="module"></script>

{{-- youtube video css js code end --}}



<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%;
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
            padding-left: 0.5rem;
            padding-right: 0.5rem;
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
            padding-top: 0px !important;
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
    }

    #loading-on-reply-refresh {
        height: 40px;
        text-align: right;
        width: 40px;
        display: none;
    }

    .comment__body {
        display: table !important;
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
        height: auto;
    }

    .comment-margin {
        margin-left: 0px !important;
    }

    .wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }

    .comment {
        margin: 0 !important;
        padding: 0 !important;
    }

    @container style(--nested: true) {
        li {
            -webkit-padding-start: 2rem !important;
            padding-inline-start: 2rem !important;
        }
    }

    @container style(--depth: 2) {
        li:after {
            width: 15px !important;
        }
    }

    @container style(--depth: 1) {
        li:after {
            width: 14px;
        }
    }



    textarea {
        resize: none;
        /* Prevents manual resizing */
        max-width: 100%;
        /* Ensures the text area doesn't exceed the container */
        word-wrap: break-word;
    }

    .form-control {
        word-break: break-all;
        /* Break long words or links */
        overflow-wrap: break-word;
        /* Ensure wrapping */
        white-space: normal;
        /* Allow text to wrap */
        max-width: 100%;
        /* Ensure it doesn't exceed the parent width */
        overflow: hidden;
        /* Prevent overflowing content */
    }



    textarea,
    input[type="text"] {
        resize: none;
        /* Disable manual resizing */
        max-width: 100%;
        /* Make responsive */
        word-wrap: break-word;
    }


    media-player {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 16/9;
    }

    @media screen and (max-width: 767px) {
        media-player[data-fullscreen] {
            width: 100vw !important;
            height: 100vh !important;
            aspect-ratio: unset;
        }
        
        /* Fix for iOS Safari */
        media-player:-webkit-full-screen {
            width: 100vw !important;
            height: 100vh !important;
        }
    }
</style>
@endsection
@section('student_content')
<div class="row single_video">
    <div class="col-xl-8 col-lg-12 col-md-12 col-12 mb-xl-0 paid_video">
        {{-- <div class="text-danger" style="width: 100%; padding-left: 12px !important; padding-right: 12px !important; margin-left: 3px; text-align: justify !important;">Warning: You Can view a video for maximum <span style="color: green"> {{ $course->courseDetails->video_view_permit }} times.</span>


        Don't Reload the page during watching the class video. It will increase your view Count.</div> --}}

    <h2 class="video_title" style="font-size: 16px">{{ $playVideo->title }}</h2>
    @if($playVideo->video_type == 'vimeo')
    <div class="video-container">
        @if ($playVideo->userVideoHitCount->count() >= $course->courseDetails->video_view_permit)
        <img onclick="maxShowVideo()" class="img-fluid" src="{{ asset('frontend/images/video_screen_saver.jpg') }}" alt="">
        @else
        <img id="videoButtonImage" class="img-fluid" src="{{ asset('frontend/images/video_screen_saver.jpg') }}" alt="">
        @endif

        <span id="videoIdButton" style="display: none;">{!! $playVideo->link !!}</span>

        
    </div>
    @else

    <div id="mainVideoShow">
    </div>

    
    @endif

    <div id="videoComments">
    </div>
</div>

<div class="col-xl-4 col-lg-12 col-md-12 col-12 paid_video">
    <div class="card rounded-0" id="courseAccordion">
        <div>
            <ul class="list-group list-group-flush p-4" style="padding-left: 2px !important; padding-right: 2px !important">

                @foreach ($course->chapters as $key => $chapter)
                @if ($chapter->videos->count() > 0)
                <li class="list-group-item px-0 pt-0">
                    <a class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" href="#courseTwo{{ $key }}" aria-expanded="true" aria-controls="courseTwo{{ $key }}" style="padding-top: 0 !important; padding-bottom: 0 !important">
                        <div class="me-auto">
                            {{ $chapter->serial ?? '' }}
                            . {{ $chapter->name ?? '' }}
                            <p class="mb-0 text-muted fs-6 mt-1 fw-normal" style="margin-left: 22px;">

                                Total videos in the chapter {{ $chapter->videos->count() }}</p>
                        </div>

                        @if ($chapter->videos->count() > 0)

                        <span class="chevron-arrow ms-4">
                            <i class="fe fe-chevron-down fs-4"></i>
                        </span>

                        @endif

                    </a>
                       
                    @php

                       $userVideoShowCount = App\Models\UserVideo::where('user_id',Auth::id())->where('course_id',courseId())->count();

                        $userReviewCount = App\Models\Review::where('user_id',Auth::id())->where('course_id',courseId())->first();
                    @endphp
                    @if ($chapter->videos->count() > 0)

                    <div class="collapse {{ $chapter->id == $playVideo->course_chapter_id ? 'show' : '' }}" id="courseTwo{{ $key }}" data-bs-parent="#courseAccordion{{ $key }}">
                        <div class="pt-3 pb-2">


                            @if($userVideoShowCount > 5 &&   $userReviewCount == null)
                            @foreach ($chapter->videos as $video)
                            @php
                            $VideoCommentCount = App\Models\Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($video->id);
                             @endphp
                          
                            <div class="video-details bg-white">
                                <a style="padding: 10px 10px !important" href="" class="mb-2 p-4 d-flex justify-content-between align-items-center text-inherit text-decoration-none rounded {{ $playVideo->id == $video->id ? 'bg-primary video-active' : '' }}" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalReview">
                                    <div class="d-flex align-items-center gap-3" style="width: 70%;">
                                        <i class="fa-solid fa-play" style="background: red; padding: 10px 12px; border-radius: 50%;; color: #fff; font-size: 15px"></i>
                                        <span>{{ $video->title ?? 'Video Title Not Found' }}</span>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <button class="btn btn-primary btn-sm border-black border-1">
                                            {{ $video->duration ?? 'm - s' }} Min
                                        </button>
                                        <button class="btn btn-primary btn-sm float-end">
                                            Q & A : {{ $VideoCommentCount->comments->count() }}
                                        </button>
                                    </div>
                                </a>
                            </div>
                            @endforeach


                            
                            @else 
                            @foreach ($chapter->videos as $video)
                            @php
                            $VideoCommentCount = App\Models\Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($video->id);
                             @endphp
                            <div class="video-details bg-white">
                                <a style="padding: 10px 10px !important" href="{{ route('student.show-video', $video->id) }}" class="mb-2 p-4 d-flex justify-content-between align-items-center text-inherit text-decoration-none rounded {{ $playVideo->id == $video->id ? 'bg-primary video-active' : '' }}">
                                    <div class="d-flex align-items-center gap-3" style="width: 70%;">
                                        <i class="fa-solid fa-play" style="background: red; padding: 10px 12px; border-radius: 50%;; color: #fff; font-size: 15px"></i>
                                        <span>{{ $video->title ?? 'Video Title Not Found' }}</span>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <button class="btn btn-primary btn-sm border-black border-1">
                                            {{ $video->duration ?? 'm - s' }} Min
                                        </button>
                                        <button class="btn btn-primary btn-sm float-end">
                                            Q & A : {{ $VideoCommentCount->comments->count() }}
                                        </button>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                    @endif
                </li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="videoCommentReplay" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <form action="{{ route('student.video-comment.store-replay') }}" enctype="multipart/form-data" method="post" class="px-2 py-1" id="replayCommentForm">
                    @csrf
                    <input type="hidden" id="commentId" name="commentId" value="">
                    <input type="hidden" name="blogId" value="{{ $playVideo->id }}">
                    <input type="file" id="replayImage" class="d-none" name="image">
                    <div class="input-group flex-nowrap">
                        <label for="replayImage" class="input-group-text" id="basic-addon1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </label>
                        <textarea name="message" class="form-control" rows="1" placeholder="reply..."></textarea>
                        <button type="submit" class="input-group-text" id="basic-addon2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener("fullscreenchange", () => {
        if (document.fullscreenElement) {
            // Lock to landscape mode on entering fullscreen
            if (screen.orientation && screen.orientation.lock) {
                screen.orientation.lock("landscape").catch(err => {
                    console.warn("Failed to lock orientation:", err);
                });
            }
        } else {
            // Unlock or reset when exiting fullscreen
            if (screen.orientation && screen.orientation.unlock) {
                screen.orientation.unlock().catch(err => {
                    console.warn("Failed to unlock orientation:", err);
                });
            }
        }
    });

    function replayButton(id) {
        $("#videoCommentReplay").modal('show')
        $("#commentId").val(id);
        $("#replayCommentForm").removeClass('d-none');
    }

    function maxShowVideo(count) {
        Swal.fire({
            title: 'Sorry!'
            , html: `You can view a video for a maximum <span style="color: green">{{ $course->courseDetails->video_view_permit }} times</span>. You have reached the maximum video view limit!`
            , icon: 'warning'
        , })
    }

    $(document).on('submit', '#add_comment_form', function(e) {
        e.preventDefault();
        const url = $(this).attr('action');
        $('.submit_button').prop('type', 'button');
        $.ajax({
            url: url
            , type: 'post'
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $('#data_comment').html(data);
                $('#collapseFive').collapse('show');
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

    $(document).on('submit', '#videocomment', function(e) {
        e.preventDefault();
        const url = $(this).attr('action');
        $('.submit_button').prop('type', 'button');
        $.ajax({
            url: url
            , type: 'post'
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $('#data_comment').html(data)
                // $('#collapseFive').css('display', 'block');
                $('#collapseFive').collapse('show');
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

<script>
    $(document).on('submit', '#videoCommentUpdate', function(e) {
        e.preventDefault();
        const url = $(this).attr('action');
        $.ajax({
            url: url
            , type: 'post'
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $('#videoComments').html(data);
                $('#collapseFive').collapse('show');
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

    function deleteVideo(event, deleteUrl) {
        event.preventDefault();

        Swal.fire({
            title: "Are you sure?"
            , text: "You won't be able to revert this!"
            , icon: "warning"
            , showCancelButton: true
            , confirmButtonColor: "#3085d6"
            , cancelButtonColor: "#d33"
            , confirmButtonText: "Yes, delete it!"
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
                                title: "Deleted!"
                                , text: "Your file has been deleted."
                                , icon: "success"
                            }).then(() => {

                                $('#videoComments').html(data)

                                $('#collapseFive').collapse('show');
                            });
                        } else {
                            Swal.fire({
                                title: "Error!"
                                , text: "There was a problem deleting your file."
                                , icon: "error"
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            title: "Error!"
                            , text: "There was a problem deleting your file."
                            , icon: "error"
                        });
                    });
            }
        });
    }

    $(document).on('change', '.imageInputComplainReply', function(e) {
        console.log("Image input changed"); // Debug log
        e.preventDefault(); // Prevent default action
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                console.log("File read successfully"); // Debug log
                const img = document.createElement('img');
                img.src = event.target.result;
                img.style.maxWidth = '100%';
                img.style.height = 'auto';
                $('#imageContainerComplainReply').empty().append(img);
            };
            reader.readAsDataURL(file);
        }
    });



    $(document).ready(function() {
        $('#videoComments').empty();
        $('#replyCommentData').empty();
        const url = "{{ route('student.video-comment.load') }}";
        const videoId = {{ $playVideo -> id }}
        $.ajax({
            url: url
            , type: 'get'
            , data: {
                'videoId': videoId
            }
            , success: function(data) {
                $('#videoComments').html(data);
                $('#collapseFive').collapse('show');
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





    //    Refresh Ajax

    $(document).on('click', '.refreshComment', function(e) {
        e.preventDefault();
        $('#videoComments').empty();
        $('#videoComments').append('');
        const url = $(this).attr('href');
        const videoId = {{ $playVideo -> id }};
        $.ajax({
            url: url
            , type: 'get'
            , data: {
                'videoId': videoId
            }
            , success: function(data) {
                $('#videoComments').html('');
                $('#videoComments').html(data);
                $('#collapseFive').collapse('show');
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
                    formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                    formData.append('message', message); // Append message if needed
                    formData.append('commentId', commentId); // Append message if needed
                    formData.append('videoId', videoId); // Append message if needed
                    // AJAX request with Fetch API
                    fetch(url, {
                            method: 'POST'
                            , body: formData
                        , })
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
                }
                , error(err) {
                    console.error('Compression failed:', err.message);
                    // Handle compression error
                }
            , });
        } else {
            $.ajax({
                url: url
                , type: "post"
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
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
                    formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                    formData.append('message', message); // Append message if needed
                    formData.append('commentId', commentId); // Append message if needed
                    formData.append('commentable_id', commentable_id); // Append message if needed
                    formData.append('videoid', videoid); // Append message if needed
                    // AJAX request with Fetch API
                    fetch(url, {
                            method: 'POST'
                            , body: formData
                        , })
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
                }
                , error(err) {
                    console.error('Compression failed:', err.message);
                    // Handle compression error
                }
            , });
        } else {
            $.ajax({
                url: url
                , type: "post"
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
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
            url: url
            , type: "post"
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $("#videoComments").html(data);
                $('#collapseFive').collapse('show');
            }
            , error: function(err) {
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
            url: url
            , type: "post"
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $("#videoComments").html(data);
                $('#collapseFive').collapse('show');
            }
            , error: function(err) {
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
    $(document).on("input", "[id^=textareaMessage]", function(e) {
        e.preventDefault();
        const textareaMessageId = $(this).attr("id").replace("textareaMessage", "");

        function updateHiddenEditInput() {
            const message = $("#textareaMessage" + textareaMessageId).html();
            $("#hiddenInput" + textareaMessageId).val(message);
        }
        let $editableDivEdit = $("#textareaMessage" + textareaMessageId);
        $editableDivEdit.on("input", updateHiddenEditInput);
        updateHiddenEditInput();
    });


    $(document).on("input", "[id^=textareaMessageReply]", function(e) {
        e.preventDefault();
        const textareaMessageId = $(this).attr("id").replace("textareaMessageReply", "");

        function updateHiddenEditInput() {
            const message = $("#textareaMessageReply" + textareaMessageId).html();
            $("#hiddenInputReply" + textareaMessageId).val(message);
        }
        let $editableDivEditReply = $("#textareaMessageReply" + textareaMessageId);
        $editableDivEditReply.on("input", updateHiddenEditInput);
        updateHiddenEditInput();
    });



    $(document).on("input", "[id^=textareaMessageData]", function(e) {
        e.preventDefault();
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
    $(document).on("input", "[id^=textareaEditMessage]", function(e) {
        e.preventDefault();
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



    $(document).on("input", "[id^=textareaEditCommentMessage]", function(e) {
        e.preventDefault();
        const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditCommentMessage", "");

        function HiddenEditInput() {
            const message = $("#textareaEditCommentMessage" + textareaEditCommentMessage).html();
            $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
        }
        let $editableDivEdit = $("#textareaEditMessage" + textareaEditCommentMessage);
        $editableDivEdit.on("input", textareaEditCommentMessage);
        HiddenEditInput();
    });




    $(document).on("input", "[id^=textareaEditMessageReply]", function(e) {
        e.preventDefault();
        const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditMessageReply", "");

        function HiddenEditInput() {
            const message = $("#textareaEditMessageReply" + textareaEditCommentMessage).html();
            $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
        }
        HiddenEditInput();
    });



    $(document).on("input", "[id^=textareaEditMessageData]", function(e) {
        e.preventDefault();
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
                event.preventDefault();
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
                event.preventDefault();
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
                event.preventDefault();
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
                event.preventDefault();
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
                event.preventDefault();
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
                event.preventDefault();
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
        event.preventDefault();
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



    // Comment Show Image Show End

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
                    formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                    formData.append('message', message); // Append message if needed
                    formData.append('commentable_id', commentable_id); // Append message if needed
                    formData.append('videoid', videoid); // Append message if needed
                    // AJAX request with Fetch API
                    fetch(url, {
                            method: 'POST'
                            , body: formData
                        , })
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
                }
                , error(err) {
                    console.error('Compression failed:', err.message);
                    // Handle compression error
                }
            , });
        } else {

            $.ajax({
                url: url
                , type: 'post'
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $('#videoComments').html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        }
    });


    $(document).on('click', '#videoButtonImage', function(e) {
        e.preventDefault();

        const videoButtonImage = document.getElementById("videoButtonImage");
        videoButtonImage.style.display = "none";

        const videoIdButton = document.getElementById("videoIdButton");
        videoIdButton.style.display = "inline";

        // const url = '{{ route('student.show.video.count') }}';
        const url = "{{ url('student/show/video/count') }}"; // Clean URL without query parameters
        const videoId = {{  $playVideo -> id }} // Assigning videoId for the request data

        $.ajax({
            url: url, // The URL remains clean
            type: "get"
            , data: {
                'videoId': videoId // Passing the videoId in the data, not in the URL
            }
            , success: function(data) {
                // $("#videoComments").html(''); // Clear existing comments
                // $("#videoComments").html(data); // Add new comments
                // $('#collapseFive').collapse('show');
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $(".submit_button").prop("type", "submit");
                    $(".error_" + key + "").html(error[0]);
                });
            }
        });
    });


    document.addEventListener("keydown", function(e) {
        // Disable F12 key
        if (e.key === "F12") {
            e.preventDefault();

        }
        // Disable Ctrl+U
        if (e.ctrlKey && e.key.toLowerCase() === "u") {
            e.preventDefault();

        }
        // Disable Ctrl+Shift+I
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "i") {
            e.preventDefault();

        }
        // Disable Ctrl+Shift+C
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "c") {
            e.preventDefault();

        }
        // Disable Ctrl+Shift+J
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "j") {
            e.preventDefault();

        }
        // Disable Ctrl+S
        if (e.ctrlKey && e.key.toLowerCase() === "s") {
            e.preventDefault();

        }
        // Disable Ctrl+P
        if (e.ctrlKey && e.key.toLowerCase() === "p") {
            e.preventDefault();

        }
    });

    // Disable right-click context menu
    document.addEventListener("contextmenu", function(e) {
        e.preventDefault();

    });

    document.addEventListener("contextmenu", function(e) {
        e.preventDefault(); // Disable right-click
    });

    document.addEventListener("keydown", function(e) {
        if (
            e.ctrlKey &&
            (e.key === "u" || e.key === "s" || e.key === "i" || e.key === "j")
        ) {
            e.preventDefault(); // Disable Ctrl+U, Ctrl+S, Ctrl+Shift+I, Ctrl+Shift+J
        }
    }); 

    //   const video = document.getElementById("videoIdButton");
    // const videoUrl = "{!! $playVideo->link !!}"; // Replace with your video source
    // video.src = videoUrl;

</script>


@if($playVideo->video_type == 'vimeo')
@else
<script>
    $(document).ready(function() {
        $('#videoComments').empty();
        $('#replyCommentData').empty();
        const url = "{{ route('student.video-comment.load.video') }}";
        const videoId = {{ $playVideo -> id }}
        $.ajax({
            url: url
            , type: 'get'
            , data: {
                'videoId': videoId
            }
            , success: function(data) {
                $('#mainVideoShow').html(data);
                $('#collapseFive').collapse('show');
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


    const player = document.querySelector('media-player');
        player.addEventListener('fullscreenchange', () => {
        if (player.isFullscreen) {
            // Adjust styles or dimensions for fullscreen mode on mobile
            player.style.width = '100%';
            player.style.height = '100%';
        } else {
            // Reset styles when exiting fullscreen
            player.style.width = '100%';
            player.style.height = 'auto';
        }
        });

    document.addEventListener("fullscreenchange", () => {
        const player = document.querySelector('media-player');
        if (document.fullscreenElement) {
            // Entered fullscreen
            player.style.width = '100vw';
            player.style.height = '100vh';
            player.setAttribute('data-fullscreen', '');
        } else {
            // Exited fullscreen
            player.style.width = '100%';
            player.style.height = 'auto';
            player.removeAttribute('data-fullscreen');
        }
    });

    // Handle iOS Safari fullscreen specifically
    document.querySelector('media-player').addEventListener('webkitfullscreenchange', function() {
        if (document.webkitFullscreenElement) {
            this.style.width = '100vw';
            this.style.height = '100vh';
        } else {
            this.style.width = '100%';
            this.style.height = 'auto';
        }
    });

</script>

@endif

@endsection
