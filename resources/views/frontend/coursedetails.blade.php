@extends('frontend.v2.layout.app')
@section('content')
<div class="container my-5">
    <div class="card shadow">
        <img src="{{ asset($course->image ?? 'default-course.jpg') }}" class="card-img-top" alt="{{ $course->title }}" style="height: 300px; object-fit: cover;">
        <div class="card-body">
            <h2 class="card-title">{{ $course->title }}</h2>
            <p><strong>Regular Fee:</strong> <del>{{ number_format($course->regular_course_fee, 2) }} Tk</del></p>
            <p><strong>Discount:</strong> {{ number_format($course->discount_fee ?? 0, 2) }} Tk</p>
            <p><strong>Current Fee:</strong> <span class="text-success">{{ number_format(($course->regular_course_fee ?? 0) - ($course->discount_fee ?? 0), 2) }} Tk</span></p>

            <hr>

            <h5>Description</h5>
            <p>{!! $course->courseDetails->course_description ?? 'No description available.' !!}</p>




            <a href="{{ route('show.admission') }}" class="btn btn-primary mt-3">Enroll Now</a>
        </div>
    </div>
</div>
@endsection
