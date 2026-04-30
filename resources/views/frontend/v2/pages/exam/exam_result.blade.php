@extends('frontend.v2.layout.app')
@section('title',"Course Details")
@section('content')
    <div class="row">
        <div class="col-md-7 mx-auto my-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h4>Your exam successfully done</h4>
                    <h1>Your Get {{ $student->get_mark ?? " "  }} Mark</h1>
                    <a href="{{ route('frontend.v2.details',$student->course->slug) }}" class="btn btn-primary">Go Back To Course</a>
                </div>
            </div>
        </div>
    </div>
@endsection
