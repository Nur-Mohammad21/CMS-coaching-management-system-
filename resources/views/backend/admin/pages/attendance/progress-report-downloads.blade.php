@extends('backend.admin.layouts.app')
@section('title', $title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                        <h5>Course : {{ $course->title ?? '' }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}<span
                                class="badge badge-success-lighten">{{ $course->users->count() }}</span></h3>
                    </div>
                    <div class="card-body">
                        <table>
                            <tr>
                                <th>Student Name :</th>
                                <td>{{ $user->name ?? 'Student Name' }}</td>
                            </tr>
                            <tr>
                                <th>Student Id :</th>
                                <td>{{ $user->unique_id ?? '******' }}</td>
                            </tr>
                            <tr>
                                <th>Contact No:</th>
                                <td>{{ $user->phone ?? '01* *** ** ***' }}</td>
                            </tr>
                            <tr>
                                <th>Thana :</th>
                                <td>{{ $user->thana ?? 'Thana name' }}</td>
                            </tr>
                            <tr>
                                <th>District :</th>
                                <td>{{ $user->district ?? 'District name' }}</td>
                            </tr>
                            <tr>
                                <th>School/College :</th>
                                <td>{{ $user->institute ?? 'School/College Name' }}</td>
                            </tr>
                            <tr>
                                <th>Student Email :</th>
                                <td>{{ $user->email ?? 'example@email.com' }}</td>
                            </tr>

                        </table>
                        <div class="" id="progressReportPrint">
                            <div class="mt-2">
                                <h3 class="text-center">Class Status</h3>
                                <div class="">
                                    @foreach ($course->chapters as $chapter)
                                        <div class="mb-2 table-responsive overflow-y-hidden">
                                            <table class="table table-hover table-striped table-bordered table-responsive"
                                                style="width: 100%;border: 1px solid;">
                                                <thead>
                                                    <tr>
                                                        <th colspan="4"> {{ $chapter->name ?? 'Chapter Name' }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th>SL of Class</th>
                                                        <th>Class name</th>
                                                        <th>Class Length (Min)</th>
                                                        <th>Total Viewed</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($chapter->videos as $video)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $video->title ?? 'Chapter name' }}</td>
                                                            <td>{{ $video->duration ?? '0 - 0' }}</td>
                                                            <td style="display: none">
                                                                {{ $totalView = \App\Models\UserVideo::where('user_id', $user->id)->where('video_id', $video->id)->count() }}
                                                            </td>
                                                            @if ($totalView == 0)
                                                                <td class="text-danger">Not Viewed</td>
                                                            @else
                                                                <td>{{ \App\Models\UserVideo::where('user_id', $user->id)->where('video_id', $video->id)->count() ?? '0' }}
                                                                </td>
                                                            @endif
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
                                                    @if ($studentVideos->count() < $hulfVideo)
                                                        <span class="badge text-danger" style="font-size : 15px;">Bad</span>
                                                    @elseif($studentVideos->count() > $hulfVideo && $studentVideos->count() < $course->videos->count())
                                                        <span class="">Good</span>
                                                    @elseif($studentVideos->count() == $course->videos->count())
                                                        <span class="badge text-primary" style="font-size : 15px;">Very
                                                            Good</span>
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
                                <h3 class="text-center">Exam Status</h3>
                                <div class="">
                                    @foreach ($exams as $chapter)
                                        @foreach ($chapter->chapterExams as $exam)
                                            @php

                                                $mainExam = \App\Models\Exam::with(['questions'])
                                                    ->where('unique_id', $exam->exam_link)
                                                    ->first();

                                                $studentExam = \App\Models\StudentExam::where('user_id', $user->id)
                                                    ->where('exam_id', $exam->id)
                                                    ->first();

                                                $totalExamStudent = \App\Models\StudentExam::where(
                                                    'exam_id',
                                                    $mainExam->id,
                                                )
                                                    ->get()
                                                    ->groupBy('user_id')
                                                    ->count();

                                                //         $studentResults = \App\Models\StudentExam::with(['student:id,name,image'])
                                                // ->select(
                                                //     '*',
                                                //     \DB::raw(
                                                //         'SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time',
                                                //     ),
                                                // )
                                                // ->orderBy('get_mark', 'desc')
                                                // ->orderByRaw('exam_end_time - exam_start_time ASC')
                                                // ->where('user_id', $user->id)
                                                // ->where('exam_id', $mainExam->id)
                                                // ->first();

                                                $studentResults = \App\Models\StudentExam::with([
                                                    'student:id,name,image',
                                                ])
                                                    ->select(
                                                        '*',
                                                        \DB::raw(
                                                            'SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time',
                                                        ),
                                                    )
                                                    ->orderBy('get_mark', 'desc')
                                                    ->orderByRaw('exam_end_time - exam_start_time ASC')
                                                    ->where('user_id', $user->id)
                                                    ->where('exam_id', $mainExam->id)
                                                    ->first();

                                                $heightMark = App\Models\StudentExam::where(
                                                    'exam_id',
                                                    $mainExam->id,
                                                )->max('get_mark');

                                                $student = DB::table('student_exams')
                                                    ->where('exam_id', $mainExam->id)
                                                    ->where('user_id', $user->id)
                                                    ->first();

                                                if ($student) {
                                                    $studentMark = $student->get_mark;
                                                    $studentTimeTaken = $student->time_taken;

                                                    // Calculate the rank of the student considering the time_taken for tie-breaking
                                                    $rank =
                                                        DB::table('student_exams')
                                                            ->where('exam_id', $mainExam->id)
                                                            ->where(function ($query) use (
                                                                $studentMark,
                                                                $studentTimeTaken,
                                                            ) {
                                                                $query
                                                                    ->where('get_mark', '>', $studentMark)
                                                                    ->orWhere(function ($query) use (
                                                                        $studentMark,
                                                                        $studentTimeTaken,
                                                                    ) {
                                                                        $query
                                                                            ->where('get_mark', '=', $studentMark)
                                                                            ->where(
                                                                                'time_taken',
                                                                                '<',
                                                                                $studentTimeTaken,
                                                                            );
                                                                    });
                                                            })
                                                            ->count() + 1;

                                                    // Calculate the position of the student considering the time_taken for tie-breaking
                                                    $studentPosition = DB::table('student_exams')
                                                        ->select(
                                                            'get_mark',
                                                            'time_taken',
                                                            DB::raw(
                                                                'DENSE_RANK() OVER (ORDER BY get_mark DESC, time_taken ASC) as position',
                                                            ),
                                                        )
                                                        ->where('exam_id', $mainExam->id)
                                                        ->get()
                                                        ->where('get_mark', $studentMark)
                                                        ->where('time_taken', $studentTimeTaken)
                                                        ->first();

                                                    $position = $studentPosition ? $studentPosition->position : null;
                                                } else {
                                                    $rank = null;
                                                    $position = null;
                                                }

                                            @endphp
                                            <div class="mb-2 table-responsive overflow-y-hidden">
                                                <table
                                                    class="table table-hover table-striped table-bordered table-responsive"
                                                    style="width: 100%;border: 1px solid;">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="6">{{ $exam->title ?? 'Exam title' }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Exam Time (Minutes)</th>
                                                            <th>Full Marks</th>
                                                            <th>Marks Obtained</th>
                                                            <th>Heigest Mark</th>
                                                            <th>Merit Position</th>
                                                            <th>Score</th>
                                                            <th>Total Examinee</th>
                                                            <th>Note</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{ $mainExam->minutes ?? '---' }}</td>
                                                            <td>{{ $mainExam->full_mark ?? '---' }}</td>
                                                            <td>{{ $studentResults->get_mark ?? '0' }}</td>
                                                            <td> {{ $heightMark }} </td>
                                                            <td>{{ $position }}</td>
                                                            {{-- {{ dd($studentResultsData) }} --}}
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
                                                            <td>{{ $totalExamStudent }}</td>
                                                            <td>{{ $studentResults->note ?? '' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
