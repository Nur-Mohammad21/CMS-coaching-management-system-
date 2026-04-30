@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')


{{-- youtube video css js code Start --}}

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/player.css') }}" />

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/plyr.css') }}" />

<script src="{{ asset('frontend/youtube/js/speedplyr.js') }}" type="module"></script>

<script src="{{ asset('frontend/youtube/js/plyr.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/plyrdev.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/vidstack.js') }}" type="module"></script>

{{-- youtube video css js code end --}}


    <style>
        .vimeo-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .vimeo-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .fa-play{
            background: red; 
            padding: 15px 18px; 
            border-radius: 50%;; 
            color: #fff; 
            font-size: 20px
        }
        .video-active{
            color: #fff;
        }
        .video-active .border-1{
            border: 1px solid #fff !important;
            color: #fff;
        }
        .video-active .float-end{
            border: 1px solid #fff !important;
        }
        .video-details a{
            -webkit-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            -moz-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            border-radius: 5px; 
            padding: 10px !important;
        }
        @media only screen and (max-width: 992px) {
          .student_video_content{
            padding-left: 10px !important;
            padding-right: 10px !important;
          }
          .responsive_student_sidebar{
              padding-left: 1.2rem !important;
              padding-right: 1.2rem !important;
          }    
          .single_video .live_video{
            padding-left: 0;
            padding-right: 0;
          }
          .video_title{
              padding-left: 1.5rem;
              padding-right: 1.5rem;
          }
        }
    </style>
@endsection
@section('student_content')
    <div class="row single_video">
        <div class="col-md-6 live_video">
            <h2 class="video_title" style="font-size: 16px">{{ $video->title }}</h2>

            <div id="showFreeVideo">

            </div>
              
        </div>
        <div class="col-md-6 live_video">
            @if($videos->count() > 0)

        
                <div style="height: 500px;" class="border-0 overflow-y-scroll">
                @foreach($videos as $playVideo)
                    <div class="video-details bg-white">
                        <a  @if($playVideo->userHitCount->count() >= $course->courseDetails->video_view_permit)
                            onclick="maxShowVideo({{ $course->courseDetails->video_view_permit }})"
                            @else
                            href="{{ route('student.single-live-video',$playVideo->id) }}"
                            @endif
                            class="mb-2 d-flex justify-content-between align-items-center text-inherit text-decoration-none p-1 rounded {{ $video->id == $playVideo->id  ? 'bg-primary video-active' : '' }}">
                            <div class="d-flex align-items-center gap-3" style="width: 70%;">
                            <i class="fa-solid fa-play"></i>    
                                <span>{{ $playVideo->title ?? 'Video Title Not Found' }}</span>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <button class="btn btn-sm border-black border-1">
                                    {{ $playVideo->duration ?? '' }} Min
                                </button>
                                <button class="btn btn-primary btn-sm float-end">
                                    View: {{ $playVideo->userHitCount->count() }}
                                </button>
                            </div>
                        </a>
                    </div>
                @endforeach    
                    
                </div>
            @else
                <div class="row my-5">
                    <div class="col-md-12">
                        <h1 class="text-center">No Video Found</h1>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
@section('script')
    <script>
        function replayButton(id){
            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }

        function maxShowVideo(count) {
            Swal.fire({
                title: 'Sorry!',
                //text: `You Video Show Count ${count} Maxmium!`,
                text: `You have reached the maximum video view limit !`,
                icon: 'warning',
            })
        }

        function maxShowVideo(count) {
            Swal.fire({
                title: 'Sorry!',
                //text: `You Video Show Count ${count} Maxmium!`,
                text: `You have reached the maximum video view limit !`,
                icon: 'warning',
            })
        }


        $(document).ready(function() {
        $('#videoComments').empty();
        $('#replyCommentData').empty();
        const url = "{{ route('student.single.live.video.ajax') }}";
        const videoId = {{ $video->id }}
        $.ajax({
            url: url
            , type: 'get'
            , data: {
                'videoId': videoId
            }
            , success: function(data) {
                $('#showFreeVideo').html(data);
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

    </script>
@endsection
