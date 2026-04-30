@extends('frontend.v2.layout.app')
@section('title',"Course Details")
@section('content')
    <div class="row">
        <div class="col-md-7 mx-auto my-md-4">
            <div class="card">
                @if($chapterExam->is_free)
                    <div class="card-body">
                        <h4>Given The Information For Free Exam</h4>
                        <form action="{{ route('frontend.v2.free-exam-store') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <input type="text"
                                           class="form-control"
                                           name="name"
                                           required
                                           placeholder="Enter Your Name">

                                    <input type="hidden" value="{{ $id }}" name="chapterExamId">
                                    <input type="hidden" value="{{ $slug }}" name="courseSlug">
                                  
                                </div>
                                <div class="col-md-12 mb-2">
                                    <input type="number"
                                           class="form-control"
                                           name="phone"
                                           required
                                           placeholder="Enter Your Phone Number">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <input type="text"
                                           class="form-control"
                                           name="institute"
                                           required
                                           placeholder="Institute Name">
                                </div>
                            </div>
                            <button class="float-end btn btn-primary">Submit</button>
                        </form>
                    </div>
                @else
                    <div class="card-body">
                        <div class="card-body text-center text-dark">
                            <h1 class="text-dark">OOOOPS ! You are not Enrolled in this Course.
                                Please Enroll Quickly for awesome experience.</h1>
                            <p>তুমি আমাদের কোর্সটিতে ভর্তি হওনি আমাদের সাথে অসাধারণ অভিজ্ঞতা অর্জনের জন্য এখনই ভর্তি হয়ে যাও</p>
                            <a href="{{ route('frontend.v2.enrole',$slug) }}" class="btn btn-success">কোর্সটিতে এনরোল করো -&gt;</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
