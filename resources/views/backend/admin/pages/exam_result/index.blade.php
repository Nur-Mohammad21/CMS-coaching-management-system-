@extends('backend.admin.layouts.app')
@section('title', $title)
@section('content')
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
                    <div class="me-auto text-success">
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
                                        
                                                <i class="fe fe-book-open  fs-6"></i>
                                                {{ $chapterExam->title ?? '' }} &nbsp; <br>
                                                <i class="mdi mdi-watch"></i> Time :
                                                {{ $chapterExam->exam->minutes }} Min , <br /><i class="mdi mdi-access-point-plus"></i> Total
                                                Mark :
                                                {{ $chapterExam->exam->questions->count() }}
                                                <br> Passing Score :
                                                {{ $chapterExam->exam->pass_mark }} %
                                          
                                                <br> Appeared Students : {{ App\Models\StudentExam::where('exam_id',$chapterExam->exam_id)->count() }}
                                            
                                        </span>
                                    </div>
                                        <a href="{{ route('admin.exam-result.show', $chapterExam->id) }}"
                                            class="btn btn-sm float-end"><i class="mdi mdi-eye"> </i>See Result
                                        </a>
                                </div>
                            </a>
                           <br> <br>
                        @endforeach
                    </div>
                </div>
            </li>
        @endif
    @endforeach
</ul>

@endsection
