@extends('frontend.v2.pages.student.layout.student_layout')
{{-- @extends('frontend.v2.layout.app') --}}
@section('title', 'Dashboard')
@section('style')
<style>
    .student-dashboard-menu {
        padding-top: 25px;
    }

    .student-dashboard-menu i {
        border: 1px solid #ddd;
        border-radius: 50%;
        padding: 13px;
    }

</style>
@endsection
@php
$user = App\Models\User::with(
'approvedCourses',
'approvedCourses.courseDetails:id,course_id,enrollment_validity',
)->findOrFail(Auth::id());

$deviceLimitation = $user->device_limitation;

$userUsagesdevice = App\Models\UserIp::where('user_id',Auth::id())->count();

$limitationCross = $userUsagesdevice >= $deviceLimitation; 

// $userCourse = User::where('selected_course_id',courseId())->with('approvedCourses', 'approvedCourses.courseDetails:id,course_id,enrollment_validity')->findOrFail(Auth::id());

$userCourse = App\Models\Enrole::where('user_id', $user->id)
->where('course_id', courseId())->where('status','approve')
->get();
 
$userApi = App\Models\UserIp::where('user_id',Auth::id())->where('device_id',request()->cookie('deviceId'))->first();

@endphp

@section('student_content')

<div class="row">
    @foreach ($userCourse as $userCoursePermission)
    @if ($userCoursePermission->is_suspend == 0)
    <div class="col-6 col-lg-2 mb-2">
       
        @if($userApi)
        @if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender))
        <a href="{{ route('student.chapter') }}" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        @else
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        @endif


        @elseif($limitationCross)
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        @else
        <a class="btn btn-primary btn-lg d-block student-dashboard-menu" href="#" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-video"></i></p>
            <p><span>Class <br />Videos</span></p>
        </a>
        @endif
    </div>
    @endif
    @endforeach
    <div class="col-6 col-lg-2 mb-2">
       
        @if($userApi)
        @if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender))
        <a href="{{ route('frontend.v2.all-course','all') }}" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        @endif
        @elseif($limitationCross)
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-book-open"></i></p>
            <span>Buy <br /> Courses</span></p>
        </a>
        @endif
    </div>
    @foreach ($userCourse as $userCoursePermission)
    @if ($userCoursePermission->is_post_approval == 0)
    <div class="col-6 col-lg-2 mb-2">
      
       @if($userApi)
        @if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender))
        <a href="{{ route('student.post.index') }}" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        @endif
        @elseif($limitationCross)
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-edit"></i></p>
            <p><span>Community<br /> Post</span></p>
        </a>
        @endif
    </div>
    @endif
    @endforeach
    <div class="col-6 col-lg-2 mb-2">
       
        @if($userApi)
        @if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender))
        <a href="{{ route('student.complain.index') }}" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        @endif
        @elseif($limitationCross)
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-box"></i></p>
            <p><span>Complain <br />Box</span></p>
        </a>
        @endif
    </div>
    @foreach ($userCourse as $userCoursePermission)

    @if ($userCoursePermission->is_suspend == 0)
    <div class="col-6 col-lg-2 mb-2">
       
        @if($userApi)
        @if(auth()->check() && !empty(auth()->user()->name) && !empty(auth()->user()->father_name) && !empty(auth()->user()->mother_name) && !empty(auth()->user()->email ) && !empty(auth()->user()->phone) && !empty(auth()->user()->others_phone) && !empty(auth()->user()->house) && !empty(auth()->user()->post_office) && !empty(auth()->user()->thana) && !empty(auth()->user()->district) && !empty(auth()->user()->dob) && !empty(auth()->user()->gender))
        <a href="{{ route('student.exam.index') }}" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#phoneWarningModal">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        @endif
        @elseif($limitationCross)
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#limiteCrossDevice">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        @else
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu" data-bs-toggle="modal" data-bs-target="#verifyDevice">
            <p><i class="fe fe-database"></i></p>
            <p><span>MCQ <br />Exams</span></p>
        </a>
        @endif
    </div>

    <div class="col-6 col-lg-2 mb-2">
        <a href="#" class="btn btn-primary btn-lg d-block student-dashboard-menu">
            <p>
                <i class="fe fe-bar-chart"></i>
            </p>
            <p><span>Discussion <br />group</span></p>
        </a>
    </div>
    @endif
    @endforeach
</div>
<div class="row mt-5">
    @foreach($user->approvedCourses as $enrole)


    @if($enrole->status == 'published')
    <div class="col-lg-4 col-md-4 col-12">
        <div class="card  mb-4 card-hover">
            <a @if($enrole->pivot->is_suspend)
                onclick="sespendMessage()"
                @else
                @if($enrole->deactive)
                onclick="alertMessage()"
                @else

                @if($user->selected_course_id == $enrole->id)
                onclick="changeSelectedCourse({{ $enrole->id }})"
                @else
               onclick="changeCourse({{ $enrole->id }})"
                @endif

                @endif
                @endif
                class="card-img-top">
                @if($enrole->image)
                <img src="{{ asset($enrole->image) }}" alt="course" class="card-img-top rounded-top-md">
                @else
                <img src="{{ asset(config('filesystems.noimage')) }}" alt="">
                @endif
            </a>
            <form action="{{ route('student.change-course',$enrole->id) }}" id="changeCourse-{{$enrole->id}}" method="post">@csrf @method('DELETE')</form>
            <!-- Card body -->
            <div class="card-body">
                <h3 class="h4 mb-2 text-truncate-line-2 "><a @if($enrole->pivot->is_suspend)
                        onclick="sespendMessage()"
                        @else
                        @if($enrole->deactive)
                        onclick="alertMessage()"
                        @else
                        @if($user->selected_course_id == $enrole->id)
                        onclick="changeSelectedCourse({{ $enrole->id }})"
                        @else
                        onclick="changeCourse({{ $enrole->id }})"
                        @endif
                        @endif
                        @endif class="text-inherit">{{ Str::limit($enrole->title,40) ?? '' }}</a>
                </h3>
                <!-- List inline -->

                <ul class="mb-3  list-inline">
                    {{-- Remaining Course {{ $enrole->remaning }} Days --}}
                    সাবস্ক্রিপশন এর মেয়াদঃ {{ $enrole->course_duration }}
                </ul>
                <div class="lh-1">
                    <span>
                        {{-- <del style="font-size: 18px;" class="text-danger fw-bolder">BDT{{$enrole->regular_course_fee}}</del> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="font-size: 18px;" class="fw-bolder text-primary">BDT {{ $enrole->full_course_fee }}</span> --}}
                        <span style="font-size: 18px;" class="fw-bolder text-primary">You have enrolled in this course.</span>
                    </span>
                </div>
            </div>
            <!-- Card footer -->
            @if($user->selected_course_id == $enrole->id)
            <div class="card-footer">
                <div class="row align-items-center g-0 text-success">
                    <div class="col-auto">
                        <a href="#" class="">
                            <i class="mdi mdi-check-circle mdi-18px"></i>
                        </a>
                        This Course is Selected Now.
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
    @endforeach
</div>
@endsection

@section('script')


<script>
    function changeCourse(id) {
        Swal.fire({
            title: 'Are you sure?'
            , text: "Do you want to switch to this course ?"
            , icon: 'warning'
            , showCancelButton: true
            , confirmButtonColor: '#3085d6'
            , cancelButtonColor: '#d33'
            , confirmButtonText: 'Yes, Change It!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('changeCourse-' + id).submit();
            }
        })
    }


    function changeSelectedCourse(id) {
    Swal.fire({
        title: 'You have already selected this course',
        icon: 'warning',
        showCancelButton: true,
        showConfirmButton: false,
        cancelButtonColor: '#d33',
        cancelButtonText: 'Close'
    });
}


    function alertMessage() {
        Swal.fire({
            title: 'Sorry!'
            , text: "You course is date expired. contact administrator!"
            , icon: 'warning'
        , })
    }

    function sespendMessage() {
        Swal.fire({
            title: 'Sorry!'
            , text: "You are suspended from this course for some days. Please contact with administrator! "
            , icon: 'warning'
        , })
    }

    function copyLink() {
        const url = document.getElementById('copyLink').value;
        navigator.clipboard.writeText(url);
        alert("Shear Link Copid")
    }





    $(document).on('click', '#sendEmailOtp', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
       
        $.ajax({
            url: url
            , type: 'get'
            , success: function(data) {
                toastr.error(data)
                office__table.ajax.reload();
            }
            , error: function(err) {
                toastr.error(err.responseJSON)
                office__table.ajax.reload();
            }
        });

    })

</script>
@endsection
