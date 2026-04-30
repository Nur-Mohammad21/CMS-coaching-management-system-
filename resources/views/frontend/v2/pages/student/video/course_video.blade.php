@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('style')
    <style>
        .play-icon{
            background: white;
            color: red;
            padding: 11px;
            font-size: 23px;
            border-radius: 50%;
            border: 1px solid gray;
        }
        .course-video{
            -webkit-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            -moz-box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            box-shadow: 0px 0px 8px -2px rgba(0,0,0,1);
            border-radius: 5px; 
        }
        .list-group-item{
                padding-left: 2px;
                padding-right: 2px;
        }
        .list-group-item + .list-group-item {
                padding-left: 2px;
                padding-right: 2px;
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
        } 
    </style>
@endsection
@section('student_content')
        <ul class="list-group list-group-flush" style="height: 850px;" data-simplebar >
            {{-- <li class="list-group-item course_video_heading">
                <h4 class="mb-0">All Chapters And Class Videos</h4>
                <p class="m-0 text-danger text-bold fw-bold">You Can view a video for maximum <span class="text-success"> {{ $course->courseDetails->video_view_permit ?? '' }} times. </span> </p>
            </li> --}}
            @foreach($chapters as $key => $chapter)
                @if($chapter->videos->count() > 0)
                    <li class="list-group-item">
                        <!-- Toggle -->
                        <a class="course_video_heading d-flex align-items-center text-inherit text-decoration-none h4 mb-0" data-bs-toggle="collapse"
                           href="#courseThree{{$key}}" role="button" aria-expanded="false" aria-controls="courseThree{{$key}}">
                            <div class="me-auto">
                                <!-- Title -->
                                {{ $chapter->name ?? '' }} - ({{ $chapter->videos->count() }} videos)
                            </div>
                            <!-- Chevron -->
                            <span class="chevron-arrow  ms-4">
                              <i class="fe fe-chevron-down fs-4"></i>
                            </span>
                        </a>
                        <!-- Row -->
                        <!-- Collapse -->
                        <div class="collapse p-0" id="courseThree{{$key}}" data-bs-parent="#courseAccordion{{$key}}">
                            <div class="py-4 nav" id="course-tabTwo" role="tablist" aria-orientation="vertical" style="display: inherit;">
                                @foreach($chapter->videos as $video)
                               
                                    @php
                                         $playVideo = App\Models\Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($video->id);
                                    @endphp
                                    <div class="shadow-md mb-4">
                                        <div class="d-flex justify-content-between course-video bg-white">
                                            <a style="width: 100%; padding: 10px" href="{{ route('student.show-video',$video->id) }}">
                                                <div class="d-flex align-items-center gap-3" style="width: 70%; float: left; padding-top: 11px;">
                                                    {{-- <i class="fe fe-play play-icon"></i> --}}
                                                    <i class="fa-solid fa-play" style="background: red; padding: 15px 18px; border-radius: 50%;; color: #fff; font-size: 20px"></i>
                                                    <p class="m-0" style="color: #475569">{{ $video->title ?? '' }}</p>
                                                </div>
                                                <div class="d-flex flex-column gap-2" style="float: right;">
                                                    <button class="btn btn-sm btn-primary border-black border-1">
                                                        {{ $video->duration }} Min
                                                    </button>
                                                    <button class="btn btn-primary btn-sm float-end">
                                                        Q & A :  {{ $playVideo->comments->count() }}
                                                    </button>
                                                </div>
                                            </a>
                                            
                                             {{-- <a
                                                    @if($video->userVideoHitCount->count() >= $course->courseDetails->video_view_permit)
                                                    onclick="maxShowVideo({{ $course->courseDetails->video_view_permit }})"
                                                    @else
                                                    href="{{ route('student.show-video',$video->id) }}"
                                                    @endif
                                                    class="btn btn-primary btn-sm float-end">View - ( {{ $video->userVideoHitCount->count() }} )
                                            </a> --}}    
                                            
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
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
