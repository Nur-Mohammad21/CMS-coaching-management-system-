@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')



{{-- youtube video css js code Start --}}
   
<link rel="stylesheet" href="{{ asset('frontend/youtube/css/player.css') }}" />

<link rel="stylesheet" href="{{ asset('frontend/youtube/css/plyr.css') }}" />

<script src="{{ asset('frontend/youtube/js/speedplyr.js') }}" type="module"></script>

<script src="{{ asset('frontend/youtube/js/plyr.js') }}" ></script>

<script src="{{ asset('frontend/youtube/js/plyrdev.js') }}"></script>

<script src="{{ asset('frontend/youtube/js/vidstack.js') }}" type="module"></script>

{{-- youtube video css js code end --}}


    <style>
        .fa-play{
            background: red; 
            padding: 15px 18px; 
            border-radius: 50%;; 
            color: #fff; 
            font-size: 20px
        }
        .course-video{
            -webkit-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            -moz-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            border-radius: 5px; 
            padding: 5px;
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
          .student_video_content .col9{
            padding-left: 0;
            padding-right: 0;
          }
          .student_video_content .col9 .course_video_heading{
              padding-left: 1.5rem;
              padding-right: 1.5rem;
          } 
          .student_video_content .card-body{
              padding-left: 5px;
              padding-right: 5px;
          }
        
    </style>
    
@endsection

@section('student_content')

    <div class="card">

        <div class="card-header">
            <h4>All Live Videos - ( {{ $videos->total() }} )</h4>
            
        </div>
        <div class="card-body">
           @if($videos->count() > 0)
                 @foreach($videos as $video)
               
               
                 <div class="shadow-md mb-4">
                    <div class="d-flex justify-content-between bg-white course-video">
                        <a style="width: 100%;"
                                @if($video->userHitCount->count() >= $course->courseDetails->video_view_permit)
                                onclick="maxShowVideo({{ $course->courseDetails->video_view_permit }})"
                                @else
                                href="{{ route('student.single-live-video',$video->id) }}"
                                @endif
                        >

                        <div class="d-flex align-items-center gap-3" style="width: 70%; float: left; padding-top: 11px;">
                            {{-- <i class="fe fe-play play-icon"></i> --}}
                            <i class="fa-solid fa-play"></i>
                            <p class="m-0" style="color: #475569">{{ $video->title ?? '' }}</p>
                        </div>

                        <div class="d-flex flex-column gap-2" style="float: right;">
                            <button class="btn btn-sm btn-primary border-black border-1">
                                {{ $video->duration ?? '' }} Min
                            </button>
                            <button class="btn btn-primary btn-sm float-end">
                                View: {{ $video->userHitCount->count() }}
                            </button>


                        </div>
                        </a>  
                        
                    </div>
                </div>


                


                 @endforeach 
                
                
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
        function maxShowVideo(count) {
            Swal.fire({
                title: 'Sorry!',
                //text: `You Video Show Count ${count} Maxmium!`,
                text: `You have reached the maximum video view limit !`,
                icon: 'warning',
            })
        }
    </script>
@endsection
