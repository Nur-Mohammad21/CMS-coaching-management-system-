@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('student_content')
    <ul class="list-group list-group-flush" style="height: 850px;" data-simplebar>
        <li class="list-group-item">
            @if ($chapters->count() > 0)
                <h4 class="mb-0">All Chapters And Exams</h4>
            @else
                <h4 class="mb-0 text-center p-4">No Exam Found</h4>
            @endif
        </li>
        @foreach ($chapters as $key => $chapter)
            @if ($chapter->chapterExams->count() > 0)
                <li class="list-group-item">
                    <!-- Toggle -->
                    <a class="d-flex align-items-center text-inherit text-decoration-none h4 mb-0" data-bs-toggle="collapse"
                        href="#courseThree{{ $key }}" role="button" aria-expanded="false"
                        aria-controls="courseThree{{ $key }}">
                        <div class="me-auto">
                            <!-- Title -->
                            {{ $chapter->name ?? '' }} - ({{ $chapter->chapterExams->count() }} Exams)
                        </div>
                        <!-- Chevron -->
                        <span class="chevron-arrow  ms-4">
                            <i class="fe fe-chevron-down fs-4"></i>
                        </span>
                    </a>
                    <!-- Row -->
                    <!-- Collapse -->
                    <div class="collapse" id="courseThree{{ $key }}"
                        data-bs-parent="#courseAccordion{{ $key }}">
                        <div class="py-4 nav" id="course-tabTwo" role="tablist" aria-orientation="vertical"
                            style="display: inherit;">
                         
                            @foreach ($chapter->chapterExams as $key => $chapterExam)
                                @php
                               
                                    $studentExam = \App\Models\StudentExam::where('user_id', auth()->id())
                                        ->where('course_id', stdCourseId())
                                        ->where('exam_id', $chapterExam->exam_id)
                                        ->first();

                                @endphp
                                <a
                                    @if (!empty($studentExam) && $studentExam->status == 'success') href="{{ route('student.complete-questions', $studentExam->id) }}" @else href="#" @endif>


                                    <div class="my-3 py-4 mb-13 mt-1">
                                        <div class="d-flex align-items-center gap-3" style="width: 70%; float: left;">
                                            <span>
                                                {{-- <i class="fe fe-book-open  fs-6"></i>
                                                {{ $chapterExam->title ?? '' }} , <br>
                                                <i class="mdi mdi-watch"></i>Time : {{ $chapterExam->exam->minutes }} Min
                                                ,<br>  <i class="mdi mdi-access-point-plus"></i> Total Marks :
                                                {{ $chapterExam->exam->questions->count() }} , <br> Passing Score :
                                                {{ $chapterExam->exam->pass_mark }} % --}}
                                                
                                                    <i class="fe fe-book-open  fs-6"></i>
                                                    {{ $chapterExam->title ?? '' }} &nbsp; <br>
                                                    <i class="mdi mdi-watch"></i> Time :
                                                    {{ $chapterExam->exam->minutes }} Min , <br /><i class="mdi mdi-access-point-plus"></i> Total
                                                    Mark :
                                                    {{ $chapterExam->exam->questions->count() }}
                                                    <br> Passing Score :
                                                    {{ $chapterExam->exam->pass_mark }} %
                                                
                                            </span>
                                        </div>

                                        
                                        @if (!empty($studentExam) && $studentExam->status == 'success')
                                            <a href="{{ route('student.complete-questions', $studentExam->id) }}"
                                                class="btn btn-sm float-end"><i class="mdi mdi-eye"> </i>See <br /> Result
                                            </a>

                                            {{-- <a href="{{ route('student.complete-questions', $studentExam->id) }}" class="bigbutton btn btn-sm btn-success mt-5 me-2"
                                            style="float: right;">
                                            See <br> Result
                                        </a> --}}
                                        @else
                                          

                                            <button type="button" class="bigbutton btn btn-sm btn-danger mt-5 me-2"
                                                style="float: right;" data-bs-toggle="modal"
                                                data-bs-target="#exampleModal-{{ $chapterExam->exam_id }}">
                                               Start <br> Exam
                                            </button>
                                      
                                            <div class="modal fade" id="exampleModal-{{ $chapterExam->exam_id }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header d-flex justify-content-between align-items-center">
                                                            <div class="w-100 text-center position-relative">
                                                                <img class="img-fluid" src="{{ asset('frontend/images/ensiner_logo.png') }}" alt=""
                                                                    style="height: 50px; width: auto;">
                                                                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                        </div>
                                                         
                                                        <div class="modal-body" style="text-align: justify;">
                                                          
                                                        <p class="text-dark mt-2">আপনি একটি পরীক্ষায় অংশ নিতে যাচ্ছেন।
                                                                পরীক্ষাটি আপনি একবারই দিতে পারবেন। পরীক্ষা শুরু হলে আর বন্ধ
                                                                করার সুযোগ থাকবে না। আপনি কি পরীক্ষা শুরু করতে চান ?</p>
                                                            <p class="mt-2 text-dark">You are Going to start an exam. You
                                                                can attend the exam for only once. Once you run, it can't be
                                                                stopped. Are you sure to start the exam ?</p>
                                                            {{-- <a class="btn btn-primary float-end"
                                                                href="{{ route('student.exam.show', $chapterExam->exam_id) }}">Start
                                                                Now</a> --}}
                                                                
                                                                <form action="{{ route('student.exam.show', $chapterExam->exam_id) }}">
                                                                    <input type="hidden" name="chapter_id" value="{{ $chapterExam->id }}">
                                                                    <button class="btn btn-primary float-end"> Start Now</button>
                                                                </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        @endif
                                    </div>
                                </a>
                                {{-- <hr class="text-white" style="font-size: fw-bold;"> --}}
                            @endforeach
                        </div>
                    </div>
                </li>
            @endif
        @endforeach
    </ul>
    {{-- <div class="modal fade" id="centermodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myCenterModalLabel">Center modal</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <p>

                    </p>
                    <div class="" id="chapterExamStart"> </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script>
        /*        $(document).ready(()=>{
                $('.chapterExam').on('click',(e)=>{
                    const id = e.target.attributes[1].value;
                    const aTag = `<a href="${href}" class="btn btn-sm float-end"><i class="mdi mdi-eye"> </i>See Result</a>`
                    $('#chapterExamStart').append(aTag)
                    $(`#centermodal`).modal('show')
                })
            })*/

            
            localStorage.removeItem('targetTime');


        function maxShowVideo(count) {
            Swal.fire({
                title: 'Sorry!',
                text: `You Exam Given Count ${count} Maxmium!`,
                icon: 'warning',
            })
        }
    </script>
@endsection
