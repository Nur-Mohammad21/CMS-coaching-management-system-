@extends('frontend.v2.layout.app')
@section('title', 'Course Details')

<style>
    <style>.optionGreenBorder {
        border: 2px solid green
    }

    .optionRedBorder {
        border: 2px solid red
    }

    .result-tab .card {
        border: 2px solid #c55a11;

    }

    .result-tab .card-body {
        padding: 10px !important;
    }

    .result-tab h6 {
        font-size: 20px;
        margin-bottom: 0;
    }

    .result-tab span {
        color: #ff0000;
    }

    .exam-title,
    .exam-result-note {
        color: #000;
        font-weight: bold;
        font-size: 16px;
    }

    .exam-title span,
    .exam-result-note span {
        color: #ff0000;
    }

    .card.merit-position {
        margin-bottom: 20px;
        border: 5px solid #000;
    }

    .card.merit-position .text-left {
        margin-bottom: 20px;
        border: 2px solid blue;
        border-radius: 10px;
        padding: 15px;
    }

    .card.merit-position .text-left h5 {
        font-weight: bold;
    }

    .card.merit-position .text-left h5 span {
        color: #e04831;
    }

    .exam-solution-tab-mobile {
        display: none !important;
    }

    @media only screen and (max-width: 540px) {
        .exam-solution-tab-desktop {
            display: none !important;
        }

        .exam-solution-tab-mobile {
            display: block !important;
        }
    }
</style>



<style>
    .navbar-image {
        width: 100px;
        margin-right: 30px;
    }

    .course-image {
        height: 200px;
    }

    .course-image img {
        height: 100%;
    }

    .replay-comment-border:before {
        content: "";
        border-left: 1.5px solid #cbd5e1;
        padding-left: 10px;
        border-radius: 0 0 0 50px;
        position: absolute;
        height: 152px;
        top: -29px;
        left: -10px;
    }
</style>
</style>
@section('content')
    <section class="py-6">
        <div class="container">
            <div class="row mb-6">
                <div class="col-md-12">
                    <!-- Nav -->
                    <ul class="nav nav-lb-tab mb-6" id="tab" role="tablist">
                        <li class="nav-item ms-0" role="presentation">
                            <a class="nav-link active" id="most-popular-tab" data-bs-toggle="pill" href="#most-popular"
                                role="tab" aria-controls="most-popular" aria-selected="true" style="font-size: 20px;">Correct Answer</a>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <a class="nav-link" id="trending-tab" data-bs-toggle="pill" href="#trending" role="tab"
                                aria-controls="trending" aria-selected="false">Merit Position</a>
                        </li> --}}

                        {{-- <li class="nav-item" role="presentation">
                            <a class="nav-link" id="trending-tab" data-bs-toggle="pill" href="#solution" role="tab"
                                aria-controls="trending" aria-selected="false">Solution</a>
                        </li> --}}
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="tabContent">

                        <!-- Tab Pane -->
                        <div class="tab-pane fade show active" id="most-popular" role="tabpanel"
                            aria-labelledby="most-popular-tab">
                            <div class="exam-title mb-2">
                                <span>Name of the Exam: </span> {{ $exam->name ?? '' }}
                            </div>
                            <div class="row mb-2 result-tab">
                                <div class="col-md-3">
                                    <div class="card mb-2">
                                        <div class="card-body">
                                            <h6>Question No: <span>{{ $studentResults->total_question ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->total_question ?? '' }}</h4> --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Answer Given:<span> {{ $givenAsn ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Right Answer:<span> {{ $rightAns ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Wrong Answer:<span> {{ $wrongAns ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                        </div>
                                    </div>
                                </div>

                              

                                <div class="col-md-3 mb-2">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Pass Mark: <span>{{ $studentResults->pass_mark ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->pass_mark ?? '' }}</h4> --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Marks Obtained:<span> {{ $totalMark ?? '' }}</span></h6>
                                            {{-- <h4>{{ $studentExam->get_mark ?? ''}}</h4> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="exam-result-note">
                                    <span>Notes: </span> 
                                   @if($totalMark < $studentResults->pass_mark)
                                    <spa style="font-size: 18px;">
                                        Sorry Dear ❌, You have failed. Very Bad. Try to Improve Yourself.
                                    </spa>
                                    {{-- {{ $exam->fail_message ?? ''}} --}}
                                    @elseif($totalMark >= $studentResults->pass_mark)
                                    <div>
                                      Congratulation Dear. 👍 You have Passed.
                                    </div>
                                    {{-- {{ $exam->pass_message ?? ''}} --}}
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mx-auto">
                                    @foreach ($studentExam->studentExamQuestions as $question)
                                        <div class="card mb-2">
                                            <div class="card-body">
                                                @if (!empty($question->question))
                                                    <h6 style="font-size: 18px"
                                                        class="font-bold fw-bold text-editor-image {{ $question->student_answer == $question->correct_answer ? 'text-success' : 'text-danger' }}">
                                                        Q{{ $loop->iteration }}
                                                        . {!! $question->question->question ?? '' !!} &nbsp;&nbsp;&nbsp;&nbsp;
                                                        @if ($question->student_answer == $question->correct_answer)
                                                        <span class="text-success">
                                                            <i class="mdi mdi-check-bold" style="font-size: 18px"></i>
                                                        </span>
                                                        @else
                                                            <span class="text-danger">
                                                                <i class="mdi mdi-close-thick"></i>
                                                            </span>
                                                        @endif
                                                    </h6>
                                                @else
                                                    <h6 class="font-bold fw-bold text-editor-image">
                                                        Q{{ $loop->iteration }}.</h6>
                                                @endif
                                                @if (!empty($question->question->question_image))
                                                    <div class="">
                                                        <img class="img-fluid"
                                                            src="{{ asset($question->question->question_image) }}"
                                                            alt="">
                                                    </div>
                                                @endif
                                                <div style="margin-left: 25px;">
                                                    @if ($question->question->options)
                                                        @foreach (json_decode($question->question->options ?? []) as $key => $options)
                                                            <div class="form-check mb-2">
                                                                <div style="font-size: 16px"
                                                                    class="d-inline-block p-1 rounded
                                                            @if ($question->correct_answer == $key && $question->correct_answer == $question->student_answer) bg-light-success optionGreenBorder text-dark
@else
                                                        @if ($key == $question->student_answer)
                                                            bg-light-danger optionRedBorder text-dark
@else
                                                        @if ($question->correct_answer == $key)
                                                            bg-light-success optionGreenBorder text-dark @endif
                                                        @endif
                                                        @endif">
                                                                    <input class="form-check-input border border-dark"
                                                                        type="radio" value="" disabled
                                                                        {{ $key == $question->student_answer ? 'checked' : '' }}
                                                                        id="answer-label-{{ $question->id }}-{{ $key }}">
                                                                    <label style="cursor: pointer;"
                                                                        class="form-check-label fw-bolder"
                                                                        for="answer-label-{{ $question->id }}-{{ $key }}">
                                                                        <span>
                                                                            {{ $options ?? '' }}
                                                                        </span>
                                                                    </label>
                                                                </div>


                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                @if ($exam->display_explanation)
                                                    <div class="mt-3 text-white">
                                                        @if (!empty($question->question->explanation_image))
                                                            <img class="img-fluid"
                                                                src="{{ asset($question->question->explanation_image) }}"
                                                                alt="">
                                                        @endif
                                                        @if ($question->question->explanation)
                                                            <h6>{!! $question->question->explanation !!}</h6>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>



                        <div class="tab-pane fade" id="trending" role="tabpanel" aria-labelledby="trending-tab">
                            <div class="card">
                                <div class="card-header">Merit Position</div>
                            </div>
                            <div class="card merit-position">
                                <div class="card-body">
                                    <div class="text-left">
                                        <h5><span>Exam Name:</span> {{ $exam->name ?? '' }}</h5>
                                        <h5><span>Exam Time:</span> {{ $exam->minutes ?? '' }} Minutes</h5>
                                        <h5><span>Full Mark:</span> {{ $exam->full_mark ?? '' }}</h5>
                                        <h5><span>Passing Score:</span> {{ $exam->pass_mark ?? '' }}%</h5>
                                    </div>
                                    {{-- <table class="table table-hover table-striped">
                                <tr>
                                    <th>Merit Position</th>
                                    <th>Name</th>
                                    <th>Mark</th>
                                </tr>
                                @foreach ($studentResults as $result)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="" style="display: flex;align-items: center;gap: 20px;">
                                                <div class="" style="width: 35px;height: 35px;overflow: hidden">
                                                    <img style="width:100%; height:100%; border-radius: 50px;" src="{{ asset($result->student->image) ?? "" }}" alt="{{ $result->student->name }}">
                                                </div>
                                                <div class="">
                                                    <p class="fw-bolder">{{ $result->student->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $result->get_mark ?? '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table> --}}

                                    @php
                                        $total_student = App\Models\StudentExam::where(
                                            'exam_id',
                                            $studentExam->exam_id,
                                        )->count('user_id');
                                    @endphp
                                    <div class="text-left">
                                        <h5><span>Total Student:</span> {{ $total_student ?? '' }}</h5>
                                        <h5><span>Merit Position:</span> {{ $studentInfo->unique_id ?? '' }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="solution" role="tabpanel" aria-labelledby="trending-tab">
                            <div class="text-center">
                                <h5>{{ $exam->name ?? '' }}</h5>
                                <p>{!! $exam->description ?? '' !!}</p>
                                <div class="d-flex justify-content-around align-items-center exam-solution-tab-desktop">
                                    <p class="font-bold">Exam Time : {{ $exam->minutes ?? '' }} Minutes</p>
                                    <p class="font-bold">Pass Score : {{ $exam->pass_mark ?? '' }} %</p>
                                    <p class="font-bold">Total Mark : {{ $exam->questions->count() ?? '' }}</p>
                                </div>
                                <div class="d-flex justify-content-around align-items-center exam-solution-tab-mobile">
                                    <p class="font-bold" style="float: left">Exam Time <br> {{ $exam->minutes ?? '' }}
                                        Minutes</p>
                                    <p class="font-bold" style="float: right">Pass Score <br>
                                        {{ $exam->pass_mark ?? '' }} %</p>
                                    <p class="font-bold">Total Mark <br> {{ $exam->questions->count() ?? '' }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mx-auto">
                                    @foreach ($exam->questions as $question)
                                        <div class="card mb-2">
                                            <div class="card-body">
                                                @if (!empty($question->question))
                                                    <h6 class="font-bold fw-bold">Q{{ $loop->iteration }}.
                                                        {!! $question->question ?? '' !!}</h6>
                                                @else
                                                    <h6 class="font-bold fw-bold text-editor-image">
                                                        Q{{ $loop->iteration }}. </h6>
                                                @endif
                                                @if (!empty($question->question_image))
                                                    <div class="">
                                                        <img class="img-fluid"
                                                            src="{{ asset($question->question_image) }}" alt="">
                                                    </div>
                                                @endif
                                                <div style="margin-left: 25px;">
                                                    @if ($question->options)
                                                        @foreach (json_decode($question->options ?? []) as $key => $options)
                                                            <div class="form-check mb-2">
                                                                <div class="d-inline-block p-1 rounded">
                                                                    <input class="form-check-input border border-dark"
                                                                        type="radio" value="" disabled
                                                                        {{ $key == $question->answer ? 'checked' : '' }}
                                                                        id="answer-label-{{ $question->id }}-{{ $key }}">
                                                                    <label style="cursor: pointer;"
                                                                        class="form-check-label fw-bolder"
                                                                        for="answer-label-{{ $question->id }}-{{ $key }}">
                                                                        <span>
                                                                            {{ $options ?? '' }}
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                @if ($exam->display_explanation)
                                                    <div class="mt-3 text-white">
                                                        @if (!empty($question->explanation_image))
                                                            <img class="img-fluid"
                                                                src="{{ asset($question->explanation_image) }}"
                                                                alt="">
                                                        @endif
                                                        @if ($question->explanation)
                                                            <h6>{!! $question->explanation !!}</h6>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
