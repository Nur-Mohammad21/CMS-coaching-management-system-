
<div class="row"> 
    <div class="col-12">
        <div class="card bg-dark text-white border shadow text-center">
            <div class="card-body">
                <h1>{{ $title }}</h1>
                <h4>Course : {{ $course->title ?? '' }}</h4>
            </div>
            <div class="card-header text-white bg-dark">
                <a href="{{ route('admin.course.edit-course') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
            </div>
        </div>
    </div>
</div>