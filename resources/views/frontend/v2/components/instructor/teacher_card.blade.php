<div class="card h-100">
    <div class="card-header p-4">
        <a href="{{ route('frontend.v2.teacher.profile',$teacher->id) }}">   <img src="{{asset($teacher->image) ?? defaultImage()}}" class="card-img-top rounded" alt="{{ $teacher->name ?? '' }}"> </a>
    </div>

    <div class="card-body">

       <a href="{{ route('frontend.v2.teacher.profile',$teacher->id) }}">  <span class="h4 font-weight-normal text-gray">{{ $teacher->name ?? "Teacher Name" }}</span></a>
        <br/>
        <a href="{{ route('frontend.v2.teacher.profile',$teacher->id) }}"> <span class="h5 font-weight-normal text-gray">{{ $teacher->line2 ?? ''}}</span> </a>

        {{-- {{ dd($teacher) }} --}}
        <div class="mt-2">
            <a href="{{ route('frontend.v2.teacher.profile',$teacher->id) }}" style="color: black;">
            <div class="">{{ $teacher->line3 ?? ''}}</div>
            <div class="">{{ $teacher->line4 ?? ''}}</div>
            <div class="">{{ $teacher->line5 ?? ''}}</div>
        </a>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <div class="{{ route('frontend.v2.teacher.profile',$teacher->id) }}">
                <a href="{{ $teacher->fb_page ??'' }}"><i class="mdi mdi-facebook" style="font-size: 30px;color: #0866FF;"></i></a>
                <a href="{{ $teacher->youtube_channel ?? '' }}"><i class="mdi mdi-youtube" style="font-size: 34px;color: #ff0600;"></i></a> &nbsp; &nbsp;&nbsp; &nbsp;
                <a href="{{ route('frontend.v2.teacher.profile',$teacher->id) }}"><i class="mdi mdi-eye" style="font-size: 30px; color: gray;"></i></a>
                {{-- <a href="{{ route('frontend.v2.teacher-course',$teacher->id) }}" class="">All Courses</a> --}}

            </div>
            <div class="">
                <a href="{{ route('frontend.v2.teacher-course',$teacher->id) }}" class="btn btn-sm">All Courses</a>
            </div>
        </div>
    </div>
</div>
