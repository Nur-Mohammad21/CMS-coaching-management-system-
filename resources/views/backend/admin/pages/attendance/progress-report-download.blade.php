@extends('backend.admin.layouts.app')
@section('title',$title)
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
                        <h3 class="header-title d-inline">{{ $title }}<span class="badge badge-success-lighten">{{$course->users->count()}}</span></h3>
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive table-responsive nowrap w-100 text-dark">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>STD Id</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Total Class</th>
                                <th>Attend Class</th>
                                <th>Attend Class Score</th>
                                <th>Class Note</th>
                                <th>Total Exams</th>
                                <th>Attend Exam</th>
                                <th>Attend Exam Score</th>
                                <th>Exam Note</th>
                                <th>Progress Report</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($course->users as $student)
                                @php
                                    $studentChapters = \App\Models\UserVideo::where('user_id',$student->id)->where('course_id',$course->id)->whereNotNull('course_chapter_id')->get()->groupBy('course_chapter_id')->count();
                                    $studentExams = \App\Models\StudentExam::where('user_id',$student->id)->where('course_id',$course->id)->get()->groupBy('exam_id')->count();
                                    $courseTotalExams = $course->exams->count();
                                    $totalcourseChapterCount = $course->chapters->count();

                                   if($studentChapters!=0 || $totalcourseChapterCount!=0)
                                    { 
                                         $classNoteRes = round(((100 * $studentChapters)/$totalcourseChapterCount));
                                    }
                                    else
                                    {     
                                        $classNoteRes = 0;
                                    } 
                                    if ($classNoteRes < 24 && $classNoteRes >=0 ){
                                        $note = "Poor";
                                    }elseif ($classNoteRes < 49 && $classNoteRes >=25 ){
                                        $note = "Good";
                                    }elseif ($classNoteRes < 74 && $classNoteRes >=50 ){
                                        $note = "Very Good";
                                    }elseif ($classNoteRes < 100 && $classNoteRes >=75 ){
                                        $note = "Excellent";
                                    }

                                    if($studentExams!=0 || $courseTotalExams!=0)
                                    {    
                                        $examNoteRes = round(((100 * $studentExams)/$courseTotalExams));
                                    }
                                    else
                                    {
                                        $examNoteRes = 0;
                                    }
                                    if ($examNoteRes < 24 && $examNoteRes >=0 ){
                                        $eNote = "Poor";
                                    }elseif ($examNoteRes < 49 && $examNoteRes >=25 ){
                                        $eNote = "Good";
                                    }elseif ($examNoteRes < 74 && $examNoteRes >=50 ){
                                        $eNote = "Very Good";
                                    }elseif ($examNoteRes < 100 && $examNoteRes >=75 ){
                                        $eNote = "Excellent";
                                    }

                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration ?? "" }}</td>
                                    <td>{{ $student->unique_id ?? "Unique Id" }}</td>
                                    <td>{{ $student->name ?? "Student Name" }}</td>
                                    <td>{{ $student->phone ?? "Phone" }}</td>
                                    <td>{{ $student->email ?? "Email" }}</td>
                                    <td>{{ $totalcourseChapterCount ?? "0" }}</td>
                                    <td>{{ $studentChapters ?? "0" }}</td>
                                    <td>{{$classNoteRes . " %"}}</td>
                                    <td> @if(isset($note))
                                        {{ $note }}
                                        @endif
                                    </td>
                                    <td>{{ $courseTotalExams ?? "0" }}</td>
                                    <td>{{ $studentExams }}</td>
                                    <td>{{ $examNoteRes." %" }}</td>
                                    <td>{{ $eNote }}</td>
                                    <td>
                                         <a class="nav-link" href="{{ route('admin.progress-report-view', $student->unique_id) }}">View</a>
                                          <a class="nav-link" href="{{ route('admin.progress-report-download', $student->unique_id) }}">Download</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
