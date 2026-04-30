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
                                <th>Total Class Video</th>
                                <th>Attended Class</th>
                                <th>Attended Class Score</th>
                                <th>Class Note</th>
                                <th>Total Exams</th>
                                <th>Attended Exam</th>
                                <th>Attended Exam Score</th>
                                <th>Exam Note</th>
                                <th>Progress Report</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($course->users as $student)
                          
                                @php
                                    $studentChapters = \App\Models\UserVideo::where('user_id',$student->id)->where('course_id',$course->id)->whereNotNull('course_chapter_id')->get()->groupBy('course_chapter_id')->count(); 
                                    $studentShowVideoCount = \App\Models\UserVideo::where('user_id',$student->id)->where('course_id',$course->id)->whereNotNull('course_chapter_id')->get()->groupBy('video_id')->count(); 
                                    $studentExams = \App\Models\StudentExam::where('user_id',$student->id)->where('course_id',$course->id)->get()->groupBy('exam_id')->count();
                                    $courseTotalExams = $course->exams->count();
                                    $totalcourseChapterCount = $course->chapters->count();
                             
                                   if($studentChapters!=0 || $totalcourseChapterCount!=0)
                                    { 
                                         $classNoteRes = round(((100 * $studentShowVideoCount)/$course->videos->count()));
                                    }
                                    else
                                    {     
                                        $classNoteRes = 0;
                                    } 


                                    if ($classNoteRes <= 24 && $classNoteRes >=0 ){
                                        $note = "Too Bad";
                                    }elseif ($classNoteRes <= 49 && $classNoteRes >=25 ){
                                        $note = "Poor";
                                    }elseif ($classNoteRes <= 79 && $classNoteRes >=50 ){
                                        $note = "Good";
                                    }elseif ($classNoteRes <= 100 && $classNoteRes >=80 ){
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
                                    if ($examNoteRes <= 24 && $examNoteRes >=0 ){
                                        $eNote = "Too bad";
                                    }elseif ($examNoteRes <= 49 && $examNoteRes >=25 ){
                                        $eNote = "Poor";
                                    }elseif ($examNoteRes <= 79 && $examNoteRes >=50 ){
                                        $eNote = "Good";
                                    }elseif ($examNoteRes <= 100 && $examNoteRes >=80 ){
                                        $eNote = "Excellent";
                                    }

                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration ?? "" }}</td>
                                    <td>{{ $student->unique_id ?? "Unique Id" }}</td>
                                    <td>{{ $student->name ?? "Student Name" }}</td>
                                    <td>{{ $student->phone ?? "Phone" }}</td>
                                    <td>{{ $student->email ?? "Email" }}</td>
                                    <td>{{ $course->videos->count() ?? "0" }}</td>
                                    <td>{{ $studentShowVideoCount ?? "0" }}</td>
                                    <td>{{$classNoteRes . " %"}}</td>
                                    <td>{{$note}}</td>
                                    <td>{{ $courseTotalExams ?? "0" }}</td>
                                    <td>{{ $studentExams }}</td>
                                    <td>{{ $examNoteRes." %" }}</td>
                                    <td>{{ $eNote }}</td>
                                    <td>
                                         <a class="nav-link" href="{{ route('admin.progress-report-view', $student->id) }}">View</a>
                                          <a class="nav-link" href="{{ route('admin.progress-report-download', $student->id) }}">Download</a>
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
