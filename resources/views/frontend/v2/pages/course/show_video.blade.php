@extends('frontend.v2.layout.app')
@section('title',"Category Course")
@section('style')

{{-- <link rel="stylesheet" href="{{ asset('frontend/ycss/player.css') }}"> --}}
{{-- <link rel="stylesheet" href="{{ asset('frontend/ycss/plyr.css') }}"> --}}
{{--
<script src="{{ asset('frontend/yjs/plyr.js') }}"></script>
<script src="{{ asset('frontend/yjs/plyrdev.js') }}"></script>
<script src="{{ asset('frontend/yjs/vidstack.js') }}" type="module"></script> --}}


{{-- <script src="{{ asset('frontend/youtube/js/speedplyr.js') }}" type="module"></script> --}}

{{-- <script src="https://cdn.vidstack.io/plyr.dev" type="module"></script> --}}
<!-- Remember to pin the styles as well! -->
{{-- <script src="https://cdn.vidstack.io/plyr@1.11.21" type="module"></script> --}}


{{-- youtube video css js code Start --}}

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/player.css') }}" />

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/plyr.css') }}" />

<script src="{{ asset('frontend/youtube/js/speedplyr.js') }}" type="module"></script>

<script src="{{ asset('frontend/youtube/js/plyr.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/plyrdev.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/vidstack.js') }}" type="module"></script>

{{-- youtube video css js code end --}}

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
        .video_title {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            margin-top: 1.5rem !important;
        }
    }

</style>
@endsection
@section('content')
<section class="p-lg-5">
    <div class="row">
        <div class="col-xl-8 col-lg-12 col-md-12 col-12 mb-xl-0">
            @if($playVideo->is_free == true)

            @if ($playVideo->video_type == 'vimeo')
            <h2 class="video_title" style="font-size: 16px">{{ $playVideo->title }}</h2>
            <div class="video-container">
                {!! $playVideo->link !!}
            </div>
            @else
            <h2 style="font-size: 16px">{{ $playVideo->title }}</h2>

            {{-- <media-player id="media-player" title="Sprite Fight" src="youtube/{{ $playVideo->link }}" playsinline webkit-playsinline disableFullscreen>

            <media-provider playsInline>
                <media-youtube-layout playsinline modestbranding="1" rel="0"></media-youtube-layout>
            </media-provider>
            <media-plyr-layout thumbnails=""></media-plyr-layout>
            </media-player> --}}



            {{-- <media-player id="media-player" title="Sprite Fight" src="youtube/{{ $playVideo->link }}" playsinline webkit-playsinline disableFullscreen>

            <media-provider playsInline>
                <media-youtube-layout playsinline modestbranding="1" rel="0"></media-youtube-layout>
            </media-provider>

            <media-plyr-layout thumbnails=""></media-plyr-layout>
            </media-player> --}}


             <div id="showFreeVideo">

             </div>


            @endif

            @else
            <h2 class="video_title" style="font-size: 16px">{{ $playVideo->title }}</h2>
            <div class="card bg-dark h-100">
                <div class="card-body text-center text-white">
                    <h1 class="text-white">OOOOPS ! You are not Enrolled in this Course.
                        Please Enroll Quickly for awesome experience.</h1>
                    <p>তুমি আমাদের কোর্সটিতে ভর্তি হওনি আমাদের সাথে অসাধারণ অভিজ্ঞতা অর্জনের জন্য এখনই ভর্তি হয়ে যাও</p>
                    <a href="{{ route('frontend.v2.enrole',$course->slug) }}" class="btn btn-success">কোর্সটিতে এনরোল করো -&gt;</a>
                </div>
            </div>
            @endif
        </div>
        <div class="col-xl-4 col-lg-12 col-md-12 col-12">
            <div class="card rounded-0" id="courseAccordion">
                <div>
                    <ul class="list-group list-group-flush p-4" style="padding-left: 2px !important; padding-right: 2px !important">


                        @php
                        $freeVideos = App\Models\Video::where('course_id', $course->id)->where('is_free', 1)->get();
                        @endphp

                        @if( $freeVideos->count() > 0)
                        {{-- Demo Class Start  --}}
                        <li class="list-group-item px-0 pt-0">
                            <!-- Toggle -->
                            <a class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" href="#courseTwo12" aria-expanded="true" aria-controls="courseTwo12" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <div class="me-auto">
                                    Demo Class
                                    <p class="mb-0 text-muted fs-6 mt-1 fw-normal" style="margin-left: 22px !important;"> Total Free Videos in the chapter {{ $freeVideos->count() }} </p>
                                </div>
                                <!-- Chevron -->
                                <span class="chevron-arrow ms-4">
                                    <i class="fe fe-chevron-down fs-4"></i>
                                </span>
                            </a>
                            <!-- Row -->
                            <!-- Collapse -->
                            <div class="collapse show" id="courseTwo12" data-bs-parent="#courseAccordion12">
                                <div class="pt-3 pb-2">

                                    @foreach($freeVideos as $key => $video)

                                    <div class="video-details bg-white">
                                        <a href="{{ route('frontend.v2.video',[$video->id,$course->slug]) }}" class="mb-2 d-flex justify-content-between align-items-center text-inherit text-decoration-none p-1 rounded {{ $playVideo->id == $video->id  ? 'bg-primary video-active' : '' }} video-active">
                                            <div class="d-flex align-items-center gap-3" style="width: 70%;">
                                                <i class="fa-solid fa-play" style="background: red; padding: 10px 12px; border-radius: 50%;; color: #fff; font-size: 15px"></i>
                                                <span class=" {{ $playVideo->id == $video->id  ? 'text-white' : 'text-dark' }}">{{ $video->title ?? 'Video Title Not Found' }}</span>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <button class="btn btn-primary btn-sm border-black border-1">
                                                    {{ $video->duration ?? "m - s" }} Min
                                                </button>
                                                <button class="btn btn-success btn-sm float-end">
                                                    Free
                                                </button>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </li>
                        {{-- Demo Class End  --}}
                        @endif


                        @foreach($course->chapters as $key => $chapter)
                        @if($chapter->videos->count() > 0)
                        <li class="list-group-item px-0 pt-0">
                            <!-- Toggle -->
                            <a class="h4 p-4 mb-0 d-flex align-items-center text-inherit text-decoration-none" data-bs-toggle="collapse" href="#courseTwo{{ $key }}" aria-expanded="true" aria-controls="courseTwo{{ $key }}" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <div class="me-auto">
                                    {{ $chapter->serial ?? '' }}
                                    . {{ $chapter->name  ?? '' }}
                                    <p class="mb-0 text-muted fs-6 mt-1 fw-normal" style="margin-left: 22px !important;"> Total Videos in the chapter {{$chapter->videos->count()}} </p>
                                </div>
                                @if($chapter->videos->count() > 0)
                                <!-- Chevron -->
                                <span class="chevron-arrow ms-4">
                                    <i class="fe fe-chevron-down fs-4"></i>
                                </span>
                                @endif
                            </a>
                            <!-- Row -->
                            <!-- Collapse -->
                            @if($chapter->videos->count() > 0)
                            <div class="collapse {{ $chapter->id == $playVideo->course_chapter_id ? 'show' : '' }}" id="courseTwo{{$key}}" data-bs-parent="#courseAccordion{{$key}}">
                                <div class="pt-3 pb-2">

                                    @foreach($chapter->videos as $video)

                                    <div class="video-details bg-white">
                                        <a href="{{ route('frontend.v2.video',[$video->id,$course->slug]) }}" class="mb-2 d-flex justify-content-between align-items-center text-inherit text-decoration-none p-1 rounded {{ $playVideo->id == $video->id  ? 'bg-primary video-active' : '' }}">
                                            <div class="d-flex align-items-center gap-3" style="width: 70%;">
                                                <i class="fa-solid fa-{{ $video->is_free == 0 ? 'lock':'play'  }}" style="background: red; padding: 10px 12px; border-radius: 50%;; color: #fff; font-size: 15px"></i>
                                                <span>{{ $video->title ?? 'Video Title Not Found' }}</span>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <button class="btn btn-primary btn-sm border-black border-1">
                                                    {{ $video->duration ?? "m - s" }} Min
                                                </button>
                                                @if($video->is_free)
                                                <button class="btn btn-success btn-sm float-end">
                                                    Free
                                                </button>
                                                @else
                                                <button class="btn btn-primary btn-sm float-end">
                                                    Paid
                                                </button>
                                                @endif
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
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
</section>

<script>
    function changePlaybackSpeed(speed) {
        const player = document.querySelector('media-player');
        if (player) {
            player.playbackRate = speed;
        }
    }

    // Add event listeners for speed control buttons
    document.addEventListener('DOMContentLoaded', () => {
        const speeds = [0.25, 0.5, 0.75, 1, 1.25, 1.5, 1.75, 2];

        // Create speed control menu
        const speedMenu = document.createElement('div');
        speedMenu.className = 'speed-menu';

        speeds.forEach(speed => {
            const button = document.createElement('button');
            button.textContent = `${speed}x`;
            button.onclick = () => changePlaybackSpeed(speed);
            speedMenu.appendChild(button);
        });

        // Add speed menu to controls
        const controls = document.querySelector('media-controls');
        if (controls) {
            controls.appendChild(speedMenu);
        }
    });

    // Add helper method to check current speed
    function getCurrentSpeed() {
        const player = document.querySelector('media-player');
        return player ? player.playbackRate : 1;
    }

    // Style for speed menu
    const style = document.createElement('style');
    style.textContent = `
  .speed-menu {
    position: absolute;
    right: 0;
    bottom: 100%;
    background: rgba(0,0,0,0.8);
    border-radius: 4px;
    padding: 8px;
    display: none;
  }
  
  .speed-menu button {
    display: block;
    width: 100%;
    padding: 4px 8px;
    border: none;
    background: none;
    color: white;
    cursor: pointer;
  }
  
  .speed-menu button:hover {
    background: rgba(255,255,255,0.1);
  }
`;
    document.head.appendChild(style);

</script>

<script>
    //   document.addEventListener('DOMContentLoaded', () => {
    //     const mediaPlayer = document.querySelector('#media-player');

    //     mediaPlayer.addEventListener('media-play', () => {
    //         const iframe = mediaPlayer.querySelector('iframe');

    //         if (iframe) {
    //             const player = new YT.Player(iframe, {
    //                 events: {
    //                     'onReady': (event) => {
    //                         // Try setting to highest quality available
    //                         event.target.setPlaybackQuality('highres');
    //                     },
    //                     'onPlaybackQualityChange': (event) => {
    //                         // If highres is not available, fall back to 1080p
    //                         if (event.data !== 'highres') {
    //                             event.target.setPlaybackQuality('hd1080');
    //                         }
    //                     }
    //                 }
    //             });
    //         }
    //     });
    // });

    // // Load YouTube IFrame API
    // if (!window.YT) {
    //     const tag = document.createElement('script');
    //     tag.src = "https://www.youtube.com/iframe_api";
    //     document.head.appendChild(tag);
    // }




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


@section('script')


<script>
  
     
    $(document).ready(function() {
        $('#videoComments').empty();
        $('#replyCommentData').empty();
        const url = "{{ route('frontend.v2.free.video.load') }}";
        const videoId = {{ $playVideo->id }}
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



</script>

@endsection
