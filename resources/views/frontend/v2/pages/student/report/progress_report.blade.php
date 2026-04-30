@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('style')
    <style>
        .table {
            --geeks-table-color: var(--geeks-body-color);
            --geeks-table-bg: transparent;
            --geeks-table-border-color: var(--geeks-border-color);
            --geeks-table-accent-bg: transparent;
            --geeks-table-striped-color: var(--geeks-body-color);
            --geeks-table-striped-bg: var(--geeks-body-bg);
            --geeks-table-active-color: var(--geeks-body-color);
            --geeks-table-active-bg: var(--geeks-body-bg);
            --geeks-table-hover-color: var(--geeks-body-color);
            --geeks-table-hover-bg: var(--geeks-body-bg);
            border-color: var(--geeks-table-border-color);
            color: var(--geeks-table-color);
            margin-bottom: 1rem;
            vertical-align: top;
            width: 100%;
        }
    </style>
@endsection
@section('student_content')
    @php
        $user = auth()->user();
    @endphp
    <div class="row">
        <div class="col-md-12">
            {{-- <button onclick="PrintDiv('progressReportPrint')" class="btn btn-primary float-end d-inline-block">Print</button> --}}
            {{-- <div class="card">
                <div class="card-header">
                    <button onclick="PrintDiv('progressReportPrint')" class="btn btn-primary float-end d-inline-block">Print</button>
                </div>
                <div class="card-body">


                </div>
            </div> --}}
            <a href="{{ route('student.progress.print_view') }}" class="btn btn-primary btn-sm float-end" target="_blank"> <i
                    class="mdi mdi-printer"></i> Print</a>
            <div class="mx-auto">
                <div class="mx-auto" style="width: 100px;">
                    <img style="max-width: 100%;width:100px;height: 100%;"
                        src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
                </div>
                <div class="">
                    <h3 class="text-center">{{ config('app.name' ?? 'Ensiner Educare') }}</h3>
                    <p class="m-0 p-0">{{ $course->title ?? 'Course Title' }}</p>
                    {{-- <p class="m-0 p-0">Contact Us: +8801614759131</p> --}}
                    <p class="m-0 p-0">Contact Us: +8801716-993830</p>
                    <p class="m-0 p-0">Address: Dhaka-1205, Bangladesh.</p>
                </div>
            </div>
            <h1 class="text-center fw-bold my-2">Progress Report</h1>
            <div class="">
                <table class="">
                    <tr>
                        <th>Student Name : &nbsp;</th>
                        <td>{{ $user->name ?? 'Student Name' }}</td>
                    </tr>
                    <tr>
                        <th>Student Id : &nbsp;</th>
                        <td>{{ $user->unique_id ?? '******' }}</td>
                    </tr>
                    <tr>
                        <th>Contact No : &nbsp;</th>
                        <td>{{ $user->phone ?? '01* *** ** ***' }}</td>
                    </tr>
                    <tr>
                        <th>Thana : &nbsp;</th>
                        <td>{{ $user->thana ?? 'Thana name' }}</td>
                    </tr>
                    <tr>
                        <th>District : &nbsp;</th>
                        <td>{{ $user->district ?? 'District name' }}</td>
                    </tr>
                    <tr>
                        <th>School/College : &nbsp;</th>
                        <td>{{ $user->institute ?? 'School/College Name' }}</td>
                    </tr>
                    <tr>
                        <th>Student Email : &nbsp;</th>
                        <td>{{ $user->email ?? 'example@email.com' }}</td>
                    </tr>
                </table>
            </div>   
            <div class="" id="progressReportPrint">
                <div class="mt-2">
                   
                    <h1 class="text-center text-primary">Class Status</h1>
                    <div class="">
                        @foreach ($course->chapters as $chapter)
                            <div class="mb-2 table-responsive overflow-y-hidden">
                                <table class="table table-hover table-striped table-bordered table-responsive"
                                    style="width: 100%;border: 1px solid;">
                                    <thead>
                                        <tr>
                                            {{-- <th colspan="4">{{ $chapter->name ?? 'Chapter Name' }}</th> --}}
                                            <th colspan="12" class="text-center"><h3>{{ $chapter->name ?? 'Chapter Name' }}</h3></th>
                                        </tr>
                                        <tr style="text-align: center !important;">
                                            <th>SL of Class</th>
                                            <th>Class name</th>
                                            <th>Class Length (Min)</th>
                                            <th>Total Viewed</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($chapter->videos as $video)
                                            <span
                                                class="d-none">{{ $totalView = \App\Models\UserVideo::where('user_id', $user->id)->where('video_id', $video->id)->count() }}</span>
                                            <tr style="text-align: center !important;">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $video->title ?? 'Chapter name' }}</td>
                                                <td>{{ $video->duration ?? '0 - 0' }}</td>
                                                <td>
                                                    @if ($totalView > 0)
                                                        {{ $totalView }}
                                                    @else
                                                        <span class="text-danger"> Not Viewed </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-2 table-responsive overflow-y-hidden">
                        <table class="table table-hover table-striped table-bordered table-responsive"
                            style="width: 100%;border: 1px solid;">
                            <thead>
                                <tr style="text-align: center !important;">
                                    <th colspan="4"><h3 style="color: rgb(22, 194, 73);"> Class View Summary</h3></th>
                                </tr>
                                <tr style="text-align: center !important;">
                                    <th>No of Class Attended</th>
                                    <th>Total Classes</th>
                                    <th>Note</th>
                                </tr>
                                <tr style="text-align: center !important;">
                                    <td>{{ $studentVideos->count() ?? 0 }}</td>
                                    <td>{{ $course->videos->count() ?? 0 }}</td>
                                    <td>
                                        @php
                                            $hulfVideo = $course->videos->count() / 2;

                                        @endphp
                                        @if ($studentVideos->count() < $hulfVideo)
                                            <span class="badge text-danger" style="font-size : 15px;">Bad</span>
                                        @elseif($studentVideos->count() > $hulfVideo && $studentVideos->count() < $course->videos->count())
                                            <span class="">Good</span>
                                        @elseif($studentVideos->count() == $course->videos->count())
                                            <span class="badge text-primary" style="font-size : 15px;">Very Good</span>
                                        @else
                                            <span class="badge badge-warning">---</span>
                                        @endif
                                    </td>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>


                <div class="mt-2">
                    <h1 class="text-center text-primary">Exam Result</h1>
                    <div class="">
                        @foreach ($chapters as $key => $chapter)
                        @if ($chapter->chapterExams->count() > 0)
                            <div class="mb-2 table-responsive overflow-y-hidden">
                                <table class="table table-hover table-striped table-bordered table-responsive"
                                    style="width: 100%;border: 1px solid;">
                                    <thead>
                                        <tr class="bg-gray-200">
                                            <th colspan="12" class="text-center"><h3>{{ $chapter->name ?? 'Exam title' }}</h3></th>
                                        </tr>
                                        <tr style="text-align: center !important;">
                                            <th>Exam Name</th>
                                            <th>Exam time</th>
                                            <th>Full Marks</th>
                                            <th>Marks Obtained</th>
                                            <th>Score</th>
                                            <th>Merit Position</th>
                                            <th>Height Mark</th>
                                            <th>Total Examinee</th>
                                            <th>Note</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($chapter->chapterExams as $key => $exam)

                                        @php

                                        $mainExam = \App\Models\Exam::with(['questions'])
                                            ->where('unique_id', $exam->exam_link)
                                            ->first();
    
                                        // dd($exam);
    
                                        $studentExam = \App\Models\StudentExam::where('user_id', auth()->id())
                                            ->where('exam_id', $exam->id)
                                            ->first();
    
                                        $studentResults = \App\Models\StudentExam::with(['student:id,name,image'])
                                            ->select(
                                                '*',
                                                \DB::raw(
                                                    'SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time',
                                                ),
                                            )
                                            ->orderBy('get_mark', 'desc')
                                            ->orderByRaw('exam_end_time - exam_start_time ASC')
                                            ->where('user_id', auth()->id())
                                            ->where('exam_id', $mainExam->id)
                                            ->first();
    
                                        $totalExamStudent = \App\Models\StudentExam::where('exam_id', $mainExam->id)
                                            ->get()
                                            ->groupBy('user_id')
                                            ->count();
    
                                        // exam data start
    
                                        $heightMark = App\Models\StudentExam::where('exam_id', $mainExam->id)->max(
                                            'get_mark',
                                        );
    
                                        $student = DB::table('student_exams')
                                            ->where('exam_id', $mainExam->id)
                                            ->where('user_id', Auth::user()->id)
                                            ->first();
                                             
                                            //  dd($student);
                                        if ($student) {
                                            $studentMark = $student->get_mark;
                                            $studentTimeTaken = $student->time_taken;
    
                                            // Calculate the rank of the student considering the time_taken for tie-breaking
                                            $rank =
                                                DB::table('student_exams')
                                                    ->where('exam_id', $mainExam->id)
                                                    ->where(function ($query) use ($studentMark, $studentTimeTaken) {
                                                        $query
                                                            ->where('get_mark', '>', $studentMark)
                                                            ->orWhere(function ($query) use (
                                                                $studentMark,
                                                                $studentTimeTaken,
                                                            ) {
                                                                $query
                                                                    ->where('get_mark', '=', $studentMark)
                                                                    ->where('time_taken', '<', $studentTimeTaken);
                                                            });
                                                    })
                                                    ->count() + 1;
    
                                            // Calculate the position of the student considering the time_taken for tie-breaking
                                            $mainExamId = $mainExam->id;
                                            $studentMark = $studentMark;
                                            $studentTimeTaken = $studentTimeTaken;
    
                                            $studentPosition = DB::table('student_exams')
                                                ->select(
                                                    'student_exams.get_mark',
                                                    'student_exams.time_taken',
                                                    DB::raw('
                                                        (SELECT COUNT(*)
                                                        FROM student_exams as se
                                                        WHERE se.exam_id = student_exams.exam_id
                                                        AND (se.get_mark > student_exams.get_mark
                                                        OR (se.get_mark = student_exams.get_mark AND se.time_taken < student_exams.time_taken)))
                                                        + 1 AS position'),
                                                )
                                                ->where('student_exams.exam_id', $mainExamId)
                                                ->where('student_exams.get_mark', $studentMark)
                                                ->where('student_exams.time_taken', $studentTimeTaken)
                                                ->first();
    
                                            $position = $studentPosition ? $studentPosition->position : null;
                                        } else {
                                            $rank = null;
                                            $position = null;
                                        }
    
                                        // exam data end
    
                                    @endphp



                                            <span
                                                class="d-none">{{ $totalView = \App\Models\UserVideo::where('user_id', $user->id)->where('video_id', $video->id)->count() }}</span>
                                             <tr style="text-align: center !important;">

                                                {{-- {{ dd($mainExam) }} --}}

                                                <td>{{ $exam->title ?? '' }}</td>
                                                <td>{{ $mainExam->minutes ?? '---' }}</td>
                                                <td>{{ $mainExam->full_mark ?? '---' }}</td>
                                                {{-- <td>{{ $studentExam->get_mark ?? '0' }}</td> --}}
                                                <td>{{ $studentResults->get_mark ?? '0' }}</td>

                                                {{-- <td>{{ round(($studentResults->get_mark / $studentResults->total_question) * 100, 2) ?? '' }}%</td> --}}
                                                @if ($studentResults)
                                                    @if ($studentResults->get_mark >= 0)
                                                        <td>{{ number_format(($studentResults->get_mark / $studentResults->total_question) * 100, 2) ?? 0 }}
                                                            % </td>
                                                    @else
                                                        <td>{{ number_format(($studentResults->get_mark / $studentResults->total_question) * 100, 2) ?? 0 }}
                                                            % </td>
                                                    @endif
                                                @else
                                                    <td><span class="text-danger">Not Atttended</span></td>
                                                @endif

                                                <td class="text-danger">

                                                    @if (isset($position))
                                                        {{ $position ? $position : 'Not Atttended' }}
                                                    @else
                                                        Not Atttended
                                                    @endif
                                                </td>

                                                <td>{{ $heightMark }}</td>
                                                <td>{{ $totalExamStudent }}</td>
                                                <td>{{ $studentResults->note ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @endif
                        @endforeach
                    </div>
                    
                    @php
                    $studentAttended = App\Models\StudentExam::where('course_id',$course->id)->where('user_id',Auth::id())->get();
                    $totalQuestions = $studentAttended->sum('total_question');
                    $studentGetMark = $studentAttended->sum('get_mark');
                    $studentPassMark = $studentAttended->sum('pass_mark');
                    
                    if ($totalQuestions > 0) {
                        $percentage = ($studentGetMark / $totalQuestions) * 100;
                    } else {
                        $percentage = 0; // Avoid division by zero  
                    }
                    @endphp

                    <div class="mb-2 table-responsive overflow-y-hidden">
                        <table class="table table-hover table-striped table-bordered table-responsive"
                            style="width: 100%;border: 1px solid;">
                            <thead>
                                <tr style="text-align: center !important;">
                                    <th colspan="4"> <h3 style="color: rgb(22, 194, 73);"> Exam Summary</h3></th>
                                </tr>
                                <tr style="text-align: center !important;">
                                    <th>No of Exam Attended</th>
                                    <th>Total Exam</th>
                                    <th>Average Marks</th>
                                    <th>Exam Note</th>
                                </tr>
                                <tr style="text-align: center !important;">
                                    <td>{{ $studentAttended->count() ?? 0 }}</td>
                                    <td>{{ $course->exams->count() ?? 0 }}</td>
                                    <td> {{  number_format($percentage, 2) }} %</td>
                                    <td>
                                        @if($studentPassMark > $studentGetMark && $percentage < 80)
                                        <p class="text-danger">Fail</p>
                                        @else
                                            <p class="text-primary">Pass</p>
                                        @endif
                                        @if($percentage > 80)
                                            <p class="text-success">Very Good</p>
                                        @endif
                                    </td>
                                </tr>
                            </thead>
                        </table>
                    </div>



                </div>

                {{-- <div class="mt-2">
                    <h3 class="text-center">Exam Status</h3>
                    <div class="">
                        @foreach ($exams as $chapter)
                            @foreach ($chapter->chapterExams as $exam)
                                @php

                                    $mainExam = \App\Models\Exam::with(['questions'])
                                        ->where('unique_id', $exam->exam_link)
                                        ->first();

                                    // dd($exam);

                                    $studentExam = \App\Models\StudentExam::where('user_id', auth()->id())
                                        ->where('exam_id', $exam->id)
                                        ->first();

                                    $studentResults = \App\Models\StudentExam::with(['student:id,name,image'])
                                        ->select(
                                            '*',
                                            \DB::raw(
                                                'SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time',
                                            ),
                                        )
                                        ->orderBy('get_mark', 'desc')
                                        ->orderByRaw('exam_end_time - exam_start_time ASC')
                                        ->where('user_id', auth()->id())
                                        ->where('exam_id', $mainExam->id)
                                        ->first();

                                    $totalExamStudent = \App\Models\StudentExam::where('exam_id', $mainExam->id)
                                        ->get()
                                        ->groupBy('user_id')
                                        ->count();

                                    // exam data start

                                    $heightMark = App\Models\StudentExam::where('exam_id', $mainExam->id)->max(
                                        'get_mark',
                                    );

                                    $student = DB::table('student_exams')
                                        ->where('exam_id', $mainExam->id)
                                        ->where('user_id', Auth::user()->id)
                                        ->first();
                                         
                                        //  dd($student);
                                    if ($student) {
                                        $studentMark = $student->get_mark;
                                        $studentTimeTaken = $student->time_taken;

                                        // Calculate the rank of the student considering the time_taken for tie-breaking
                                        $rank =
                                            DB::table('student_exams')
                                                ->where('exam_id', $mainExam->id)
                                                ->where(function ($query) use ($studentMark, $studentTimeTaken) {
                                                    $query
                                                        ->where('get_mark', '>', $studentMark)
                                                        ->orWhere(function ($query) use (
                                                            $studentMark,
                                                            $studentTimeTaken,
                                                        ) {
                                                            $query
                                                                ->where('get_mark', '=', $studentMark)
                                                                ->where('time_taken', '<', $studentTimeTaken);
                                                        });
                                                })
                                                ->count() + 1;

                                        // Calculate the position of the student considering the time_taken for tie-breaking
                                        $mainExamId = $mainExam->id;
                                        $studentMark = $studentMark;
                                        $studentTimeTaken = $studentTimeTaken;

                                        $studentPosition = DB::table('student_exams')
                                            ->select(
                                                'student_exams.get_mark',
                                                'student_exams.time_taken',
                                                DB::raw('
            (SELECT COUNT(*)
             FROM student_exams as se
             WHERE se.exam_id = student_exams.exam_id
             AND (se.get_mark > student_exams.get_mark
             OR (se.get_mark = student_exams.get_mark AND se.time_taken < student_exams.time_taken)))
+ 1 AS position'),
                                            )
                                            ->where('student_exams.exam_id', $mainExamId)
                                            ->where('student_exams.get_mark', $studentMark)
                                            ->where('student_exams.time_taken', $studentTimeTaken)
                                            ->first();

                                        $position = $studentPosition ? $studentPosition->position : null;
                                    } else {
                                        $rank = null;
                                        $position = null;
                                    }

                                    // exam data end

                                @endphp
                                <div class="mb-2 table-responsive overflow-y-hidden">
                                    <table class="table table-hover table-striped table-bordered table-responsive"
                                        style="width: 100%;border: 1px solid;">
                                        <thead>
                                            <tr>
                                                <th colspan="6">{{ $exam->title ?? 'Exam title' }}</th>
                                            </tr>
                                            <tr style="text-align: center !important;">
                                                <th>Exam time</th>
                                                <th>Full Marks</th>
                                                <th>Marks Obtained</th>
                                                <th>Score</th>
                                                <th>Merit Position</th>
                                                <th>Height Mark</th>
                                                <th>Total Examinee</th>
                                                <th>Note</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="text-align: center !important;">



                                                <td>{{ $mainExam->minutes ?? '---' }}</td>
                                                <td>{{ $mainExam->full_mark ?? '---' }}</td>
                                               
                                                <td>{{ $studentResults->get_mark ?? '0' }}</td>



                                              
                                                @if ($studentResults)
                                                    @if ($studentResults->get_mark >= 0)
                                                        <td>{{ number_format(($studentResults->get_mark / $studentResults->total_question) * 100, 2) ?? 0 }}
                                                            % </td>
                                                    @else
                                                        <td>{{ number_format(($studentResults->get_mark / $studentResults->total_question) * 100, 2) ?? 0 }}
                                                            % </td>
                                                    @endif
                                                @else
                                                    <td><span class="text-danger">Not Atttended</span></td>
                                                @endif

                                                <td class="text-danger">

                                                    @if (isset($position))
                                                        {{ $position ? $position : 'Not Atttended' }}
                                                    @else
                                                        Not Atttended
                                                    @endif
                                                </td>

                                                <td>{{ $heightMark }}</td>
                                                <td>{{ $totalExamStudent }}</td>
                                                <td>{{ $studentResults->note ?? '' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function PrintDiv(id) {
            var data = document.getElementById(id).innerHTML;
            var myWindow = window.open('', 'my div', 'height=400,width=600');
            myWindow.document.write('<html><head><title>my div</title>');
            /*optional stylesheet*/ //myWindow.document.write('<link rel="stylesheet" href="main.css" type="text/css" />');
            myWindow.document.write('</head><body >');
            myWindow.document.write(data);
            myWindow.document.write('</body></html>');
            myWindow.document.close(); // necessary for IE >= 10

            myWindow.onload = function() { // necessary if the div contain images

                myWindow.focus(); // necessary for IE >= 10
                myWindow.print();
                myWindow.close();
            };
        }
    </script>
@endsection
