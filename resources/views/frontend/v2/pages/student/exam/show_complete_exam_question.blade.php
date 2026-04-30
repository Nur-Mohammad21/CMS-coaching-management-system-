@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')
    <style>
        .optionGreenBorder {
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
@endsection
@section('student_content')
    <section class="">

        <div class="row mb-6">
            <div class="col-md-12">
                <!-- Nav -->
                <ul class="nav nav-lb-tab mb-6" id="tab" role="tablist">
                    <li class="nav-item ms-0" role="presentation">
                        <a class="nav-link active" id="most-popular-tab" data-bs-toggle="pill" href="#most-popular"
                            role="tab" aria-controls="most-popular" aria-selected="true">Correct Answer</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="trending-tab" data-bs-toggle="pill" href="#trending" role="tab"
                            aria-controls="trending" aria-selected="false">Merit Position</a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="trending-tab" data-bs-toggle="pill" href="#solution" role="tab"
                            aria-controls="trending" aria-selected="false">Solution</a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="tabContent">

                    <p style="display: none">
                        {{ $heightMark = App\Models\StudentExam::where('exam_id', $exam->id)->max('get_mark') }}



                        <?php
                      
                        $student = DB::table('student_exams')
                            ->where('exam_id', $exam->id)
                            ->where('user_id', Auth::user()->id)
                            ->first();

                           
                        
                        $studentMark = $student->get_mark;
                        $studentTimeTaken = $student->time_taken;
                        
                        // Calculate the rank of the student considering the time_taken for tie-breaking
                        $position =
                            DB::table('student_exams')
                                ->where('exam_id', $exam->id)
                                ->where(function ($query) use ($studentMark, $studentTimeTaken) {
                                    $query->where('get_mark', '>', $studentMark)->orWhere(function ($query) use ($studentMark, $studentTimeTaken) {
                                        $query->where('get_mark', '=', $studentMark)->where('time_taken', '<', $studentTimeTaken);
                                    });
                                })
                                ->count() + 1;
                        
                        // Calculate the position of the student considering the time_taken for tie-breaking
                        // $position = DB::table('student_exams')
                        //     ->select('get_mark', 'time_taken', DB::raw('DENSE_RANK() OVER (ORDER BY get_mark DESC, time_taken ASC) as position'))
                        //     ->where('exam_id', $exam->id)
                        //     ->get()
                        //     ->where('get_mark', $studentMark)
                        //     ->where('time_taken', $studentTimeTaken)
                        //     ->first()->position;
                        
                        ?>

                    </p>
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
                                        <h6>Question No: <span>{{ $studentExam->total_question ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->total_question ?? '' }}</h4> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Answer Given:<span> {{ $studentExam->given_ans ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Right Answer :<span> {{ $studentExam->correct_answer ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Wrong Answer :<span> {{ $studentExam->wrong_answer ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->given_ans ?? '' }}</h4> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Pass Mark: <span>{{ $studentExam->pass_mark ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->pass_mark ?? '' }}</h4> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Marks Obtained:<span> {{ $studentExam->get_mark ?? '' }}</span></h6>
                                        {{-- <h4>{{ $studentExam->get_mark ?? ''}}</h4> --}}
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mb-2">
                            <div class="exam-result-note">
                                <span>Notes: </span>
                                @if ($studentExam->note == 'Fail')
                                    <spa style="font-size: 18px;">
                                        Sorry Dear ❌, You have failed. Very Bad. Try to Improve Yourself.
                                    </spa>
                                    {{-- {{ $exam->fail_message ?? ''}} --}}
                                @else
                                    @if ($studentResults->exam_end_time == null)
                                        <div>
                                            Your Phone/PC/Laptop was Re-Started or webtab was Closed. Exam was not
                                            completed. Sorry .
                                        </div>
                                    @else
                                        <div>
                                            Congratulation Dear. 👍 You have Passed.
                                        </div>
                                        {{-- {{ $exam->pass_message ?? ''}} --}}
                                    @endif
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
                                @php
                                    $datetime_1 = $studentResults->exam_start_time;
                                    $datetime_2 = $studentResults->exam_end_time;

                                    $from_time = strtotime($datetime_1);
                                    $to_time = strtotime($datetime_2);
                                    // $diff_minutes = round(abs($from_time - $to_time) / 60,2). " minutes";
                                    $diff_minutes = round(abs($from_time - $to_time) / 60, 2);

                                    $decimal_minutes = $diff_minutes;

                                    // Convert decimal minutes to seconds
                                    $total_seconds = round($decimal_minutes * 60);

                                    // Extract whole number of minutes
                                    $whole_minutes = floor($total_seconds / 60);

                                    // Calculate remaining seconds
                                    $remaining_seconds = $total_seconds % 60;

                                    // Format the result
                                    $result = "$whole_minutes minutes $remaining_seconds seconds";

                                @endphp
                                <div class="text-left">

                                    <h5><span>Student Name:</span> {{ $studentInfo->name ?? '' }}</h5>
                                    <h5><span>Student Id:</span> {{ $studentInfo->unique_id ?? '' }}</h5>
                                    <h5><span>Exam Started at:</span>
                                        {{ Illuminate\Support\Carbon::parse($studentExam->exam_start_time)->format('d-m-Y / h:i:s A') ?? '' }}
                                    </h5>
                                    <h5><span>Exam Finished at:</span>
                                        @if ($studentResults->exam_end_time == null)
                                        @else
                                            {{ Illuminate\Support\Carbon::parse($studentExam->exam_end_time)->format('d-m-Y / h:i:s A') ?? '' }}
                                        @endif
                                    </h5>
                                    <h5><span>Time Taken:</span>
                                        @if ($studentResults->exam_end_time == null)
                                        @else
                                            {{ $result }} @endif
                                    </h5>
                                    <h5><span>Total Questions:</span> {{ $studentExam->total_question ?? '' }}</h5>
                                    <!-- New Field -->
                                    <h5><span>Total Answer:</span> {{ $studentExam->given_ans ?? '' }}</h5>
                                    <!-- New Field -->
                                    <h5><span>Wrong Answer:</span> {{ $studentExam->wrong_answer ?? '' }}</h5>
                                    <!-- New Field -->
                                    {{-- <h5><span>Full Marks:</span> {{ $exam->full_mark ?? "" }}</h5> --}}
                                    <h5><span>Obtained Marks:</span> {{ $studentExam->get_mark ?? '' }}</h5>

                                    <h5><span>Score:</span>
                                        @if ($studentExam->total_question != null)
                                            {{ round(($studentExam->get_mark / $studentExam->total_question) * 100, 2) ?? '' }}%
                                        @else
                                            {{ round(($studentExam->get_mark / 1) * 100, 2) ?? '' }}%
                                        @endif
                                    </h5>
                                    <h5><span>Notes:</span> {{ $studentExam->note ?? '' }}</h5>
                                    <h5><span>Highest Marks:</span> {{ $heightMark }} </h5> <!-- New Field -->
                                </div>
                                @php
                                    $total_student = App\Models\StudentExam::where(
                                        'exam_id',
                                        $studentExam->exam_id,
                                    )->count('user_id');
                                @endphp
                                <div class="text-left">
                                    <h5><span>Total Examinee: &nbsp;</span> {{ $total_student ?? '' }}</h5>
                                    <h5><span>Merit Position: &nbsp;</span>

                                        @if ($position == 1)
                                            1st
                                        @elseif($position == 2)
                                            2nd
                                        @elseif($position == 3)
                                            3rd
                                        @else
                                            {{ $position }}th
                                        @endif

                                    </h5>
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
                                <p class="font-bold" style="float: right">Pass Score <br> {{ $exam->pass_mark ?? '' }} %
                                </p>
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
                                                <h6 class="font-bold fw-bold text-editor-image">Q{{ $loop->iteration }}.
                                                </h6>
                                            @endif
                                            @if (!empty($question->question_image))
                                                <div class="">
                                                    <img class="img-fluid" src="{{ asset($question->question_image) }}"
                                                        alt="">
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

    </section>
@endsection
