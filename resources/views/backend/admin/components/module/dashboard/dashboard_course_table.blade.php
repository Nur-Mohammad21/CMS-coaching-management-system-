@php
    use App\Models\Course;
   
    if(Auth::user()->permission_course_id != null){

        $seleceCourseId = json_decode(Auth::user()->permission_course_id);
    }
    
        
    if (Auth::user()->type == 'super_admin') {
    
        $courses = Course::where('is_delete',0)->get();
    }else {
          if(Auth::user()->permission_course_id != null){
    
            $courses = Course::whereIn('id',$seleceCourseId)->where('is_delete',null)->where('status','published')->orWhere('status','pending')->with(['category:id,name','courseEnrole','videos','chapters','exams','comments'])->orderBy('id','DESC')->get();
         
    }
    }
  
@endphp
<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                @if(isset($courses))
                <h3 class="header-title d-inline">All Course <span class="badge badge-success-lighten"> {{$courses->count()   }}</span></h3>
                @endif
            </div>
            <div class="card-body">
{{--                datatable-buttons--}}
                <table id="dataTableBtn" class="table table-responsive table-striped dt-responsive nowrap w-100 text-dark www">
                   
                    <thead>
                    <tr>
                        <th style="width: 100px !important;">Course Title</th>
                        {{-- <th>Chapters</th> --}}
                        {{-- <th>Class Video</th> --}}
                        {{-- <th>Total video Min</th>
                        <th>Total Exam</th>
                        <th>Course View</th>
                        <th>Total Exam Held</th> --}}
                        {{-- <th>Total Student</th> --}}
                        <th>Course Free</th>
                        <th>Discount</th>
                        {{-- <th>Asked Question</th> --}}
                        {{-- <th class="text-center">Action</th> --}}
                        {{-- <th>Copy Status</th> --}}
                     </tr>
                    </thead>
                   
                    <tbody>
                        @if(isset($courses))
                    @foreach($courses as $key => $course)
                     @php
                         $chapterVideoDuration = \App\Models\Video::where('course_id',$course->id)->sum('duration');

                         $studentExams = \App\Models\StudentExam::where('course_id',$course->id)->count();
                    @endphp
                        <tr class="text-dark">
                            <td style="width: 20% !important;">
                                <div class="form-check form-radio-dark">
                                    <input type="radio" {{ $course->id == courseId() ? 'checked' : '' }} name="course_id" id="course-{{$course->id}}" onclick="setId({{ $course->id }})" class="form-check-input border border-dark">
                                    <label class="form-check-label fw-bolder" style="cursor: pointer;" for="course-{{$course->id}}">{{ optional($course)->title }}</label>
                                </div>
                            </td>
                            {{-- <td>{{ $course->chapters->count() ?? 0 }}</td> --}}
                            {{-- <td>{{ $course->videos->count() ?? 0 }}</td> --}}
                            {{-- <td>{{ $chapterVideoDuration }}</td> --}}
                            {{-- <td>{{ $course->exams->count() ?? 0 }}</td> --}}
                            {{-- <td>{{ $course->view_count ?? '' }}</td> --}}
                            {{-- <td>{{ $studentExams }}</td> --}}
                            {{-- <td>{{ $course->courseEnrole->count() ?? 0 }}</td> --}}
                            <td> {{$course->regular_course_fee ?? 0}} </td>
                            <td> {{$course->discount_fee ?? 0 }} </td>
                            {{-- <td>
                                {{ $course->comments->count() ?? 0 }} / <span class="fw-bold text-danger"> {{ $course->unreadComments->count() ?? 0 }}</span>
                            
                                @foreach ($course->videos as $video)
                                {{ $video->comments->count() ? $video->comments->count() : 0 }}
                                @endforeach
                            
                            </td> --}}
                            {{-- <td>
                                <a href="#" class="btn text-white shadow
                                    @if($course->status == 'published')
                                    btn-success
                                    @elseif($course->status == 'pending')
                                    btn-warning
                                    @elseif($course->status == 'disable')
                                    btn-danger
                                    @else
                                    btn-dark
                                    @endif
                                 btn-sm text-capitalize">{{ $course->status }}</a>
                            </td> --}}
                            {{-- <td>
                                @if($course->is_copy)
                                    <span class="badge badge-dark-lighten">Copied Course {{ $course->is_copy }}</span>
                                @endif
                            </td> --}}
                            @endforeach
                            @else
                        </tr>
                   
                    <tr>
                        No Course Seleve
                    </tr>
                    @endif

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
