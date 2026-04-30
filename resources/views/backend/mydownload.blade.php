<!DOCTYPE html>
<html>
<head>

    <title>Progress Report</title>

    <!-- Required meta tags -->
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">

    <style>
        @font-face {
            font-family: 'Cerebri Sans',
            url('storage/fonts/Poppins-Regular.ttf');
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Cerebri Sans',
            url('storage/fonts/Poppins-Medium.ttf');
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Cerebri Sans',
            url('storage/fonts/Poppins-SemiBold.ttf');
            font-weight: 600;
            font-style: normal;
        }
        .invoice_heading {
            border-bottom: 1px solid black;
            padding: 20px;
            text-transform: capitalize;
        }
        body{
            font-family: "Poppins", sans-serif;
        }
        .invoice_logo {
            width: 33.33%;
            float: left;
            text-align: left;
        }

        .invoice_no {
            text-align: right;
            color: #415094;
        }

        .invoice_info {
            padding: 20px;
            width: 100%;
            text-transform: capitalize;
        }
        .t-100{
            min-height: 100px;
        }

        .billing_info {
            margin-top: 115px;
        }

        table {
            text-align: left;
            font-family: "Poppins", sans-serif;
        }

        td, th {
            color: #828bb2;
            font-size: 13px;
            font-weight: 400;
            font-family: "Poppins", sans-serif;
        }

        th {
            font-weight: 600;
            font-family: "Poppins", sans-serif;
        }

        li {
            list-style-type: none;
            text-align: right;
        }

        .sale_note {
            width: 45%;
            float: left;
            text-align: left;
        }

        .notes {
            color: #415094;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .note_details {
            font-size: 12px;
            font-weight: 600;
            color: #828BB2 !important;
        }
        .margin_120{
            margin-top: 120px;
            font-size: 12px;
        }.margin_12{
            margin-bottom: 120px;
            font-size: 12px;
        }
        .invoice_footer{
            /* position: absolute;
            left: 0;
            bottom: 180px; */
            width: 100%;
        }

        .invoice_info_footer {
            padding: 0px;
            width: 100%;
            left: 0;
            text-transform: capitalize;
            position: inherit;
        }

        p {
            font-size: 10px;
            color: #454545;
            line-height: 16px;
        }
        /* .extra_div {
            height:500px;
        } */
        .a4_width {
           max-width: 210mm;
           margin: auto;
        }
        .nowrap{
            white-space: nowrap;
        }
        .hpb-1{
            padding-bottom: 5px;
        }
        .dashed-underline {
            display: block;
            border-bottom: 1px dashed #000;
            margin: 5px 0;
            width: 100%;
        }
        html{
            height: 100%;
        }
        body{
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .invoice_info {
            padding: 20px;
            width: 100%;
            flex: 1 0 auto;
            text-transform: capitalize;
        }
        .flex_auto_div {
            padding: 20px;
            display: flex;
            width: 100%;
            flex: 1 0 auto;
            text-transform: capitalize;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;

        }
    </style>
</head>
<body>

    <div class="row">
        <div class="col-md-12">
            <div class="mx-auto">
                <div class="mx-auto" style="width: 100px;">
                    <img style="max-width: 100%;width:100px;height: 100%;" src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
                </div>
                <div class="">
                    <h3 class="text-center">{{ config('app.name' ?? 'Ensiner Educare') }}</h3>
                    <p class="m-0 p-0">{{ $course->title ?? "Course Title" }}</p>
                    <p class="m-0 p-0">Contact Us: +8801614759131</p>
                    <p class="m-0 p-0">Address: Green Road, Farmgate, Dhaka-1205</p>
                </div>
            </div>
            <h1 class="text-center fw-bold my-2">Progress Report</h1>
            <div class="">
                <table>
                    <tr>
                        <th>Student Name :</th>
                        <td>{{ $user->name ?? 'Student Name' }}</td>
                    </tr>
                    <tr>
                        <th>Student Id :</th>
                        <td>{{ $user->unique_id ?? '******'}}</td>
                    </tr>
                    <tr>
                        <th>Contact No:</th>
                        <td>{{ $user->phone ?? '01* *** ** ***' }}</td>
                    </tr>
                    <tr>
                        <th>Thana :</th>
                        <td>{{ $user->thana ?? "Thana name" }}</td>
                    </tr>
                    <tr>
                        <th>District :</th>
                        <td>{{ $user->district ?? "District name" }}</td>
                    </tr>
                    <tr>
                        <th>School/College :</th>
                        <td>{{ $user->institute ?? "School/College Name" }}</td>
                    </tr>
                    <tr>
                        <th>Student Email :</th>
                        <td>{{ $user->email ?? "example@email.com" }}</td>
                    </tr>
                </table>
            </div>
            <div class="" id="progressReportPrint">
                <div class="mt-2">
                    <h3 class="text-center">Class Status</h3>
                    <div class="">
                        @foreach($course->chapters as $chapter)
                            <div class="mb-2 table-responsive overflow-y-hidden">
                                <table class="table table-hover table-striped table-bordered table-responsive" style="width: 100%;border: 1px solid;">
                                    <thead>
                                    <tr>
                                        <th colspan="4">{{ $chapter->name ?? 'Chapter Name' }}</th>
                                    </tr>
                                    <tr>
                                        <th>SL of Class</th>
                                        <th>Class name</th>
                                        <th>Class Length (Min)</th>
                                        <th>Total Viewed</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($chapter->videos as $video)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $video->title ??"Chapter name" }}</td>
                                            <td>{{ $video->duration ?? '0 - 0' }}</td>
                                            <td>{{ \App\Models\UserVideo::where('user_id',$user->id)->where('video_id',$video->id)->count() ?? '0' }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-2 table-responsive overflow-y-hidden">
                        <table class="table table-hover table-striped table-bordered table-responsive" style="width: 100%;border: 1px solid;">
                            <thead>
                            <tr>
                                <th colspan="4">Class View Summary</th>
                            </tr>
                            <tr>
                                <th>No of Class Attended</th>
                                <th>Total Classes</th>
                                <th>Note</th>
                            </tr>
                            <tr>
                                <td>{{ $studentVideos->count() ?? 0 }}</td>
                                <td>{{ $course->videos->count() ?? 0 }}</td>
                                <td>
                                    @php
                                        $hulfVideo = $course->videos->count() / 2;
                                    @endphp
                                    @if($studentVideos->count() < $hulfVideo)
                                        <span class="badge badge-danger">Bad</span>
                                    @elseif($studentVideos->count() > $hulfVideo && $studentVideos->count() < $course->videos->count())
                                        <span class="badge badge-info">Good</span>
                                    @elseif($studentVideos->count() == $course->videos->count())
                                        <span class="badge badge-success">Very Good</span>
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
    
                                        
    
                                        $studentExam = \App\Models\StudentExam::where('user_id', $user['id'])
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
                                            ->where('user_id', $user['id'])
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
                                            ->where('user_id', $user['id'])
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
                                                class="d-none">{{ $totalView = \App\Models\UserVideo::where('user_id', $user['id'])->where('video_id', $video->id)->count() }}</span>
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
                    
                </div>


                {{-- <div class="mt-2">
                    <h3 class="text-center">Exam Status</h3>
                    <div class="">
                        @foreach($exams as $chapter)
                            @foreach($chapter->chapterExams as $exam)
                                @php
                                    $mainExam = \App\Models\Exam::with(['questions'])->where('unique_id',$exam->exam_link)->first();
                                    $studentExam = \App\Models\StudentExam::where('user_id',auth()->id())->where('exam_id',$exam->id)->first();
                                    $totalExamStudent = \App\Models\StudentExam::get()->groupBy('user_id')->count()
                                @endphp
                                <div class="mb-2 table-responsive overflow-y-hidden">
                                    <table class="table table-hover table-striped table-bordered table-responsive" style="width: 100%;border: 1px solid;">
                                        <thead>
                                        <tr>
                                            <th colspan="6">{{ $exam->title ?? 'Exam title' }}</th>
                                        </tr>
                                        <tr>
                                            <th>Exam time</th>
                                            <th>Full Marks</th>
                                            <th>Marks Obtained</th>
                                            <th>Score</th>
                                            <th>Total Student</th>
                                            <th>Note</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>{{ $mainExam->minutes ?? "---" }}</td>
                                            <td>{{ $mainExam->full_mark ?? '---' }}</td>
                                            <td>{{ $studentExam->get_mark ?? '0' }}</td>
                                            <td>{{ number_format(((isset($studentExam->get_mark)/$mainExam->full_mark)*100),2) ?? 0  }} % </td>
                                            <td>{{ $totalExamStudent }}</td>
                                            <td>{{ $studentExam->note ?? "Fail" }}</td>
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

<script src="{{ asset('/') }}frontend/libs/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
window.print();
});
</script>
</body>
</html>
