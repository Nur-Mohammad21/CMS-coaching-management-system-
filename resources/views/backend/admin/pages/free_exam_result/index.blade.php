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
                        <h3 class="header-title d-inline">{{ $title }}<span class="badge badge-success-lighten">{{$students->count()}}</span></h3>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Institute</th>
                                <th>Exam Date</th>
                                <th>Chapter Name</th>
                                <th>Exam Name</th>
                                <th>Total mark</th>
                                <th>Right Ans</th>
                                <th>Wrong Ans</th>
                                <th>Mark Obtained</th>
                                <th>Note</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($students as $key => $student)
                              
                            <p style="display: none;">{{ $examData = \App\Models\Exam::where('id',$student->exam_id)->first() }}

                                {{ $chapterData = \App\Models\CourseChapter::where('id',$student->exam_id)->first() }}
                                
                            </p>
                               
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->name ?? "Student name" }}</td>
                                    <td>{{ $student->phone ?? "Student Phone" }}</td>
                                    <td>{{ $student->institute ?? "Institute" }}</td>
                                    <td>{{ $student->created_at->format('d-m-y') ?? "Institute" }} <br> {{ $student->created_at->format('g:i A') ?? "Institute" }}</td>
                                   
                                    <td>
                                        @if(isset($chapterData))
                                        {{ $chapterData->name ? $chapterData->name : ''}}
                                        @endif
                                    </td>
                                   <td>

                                   
                                        @if(isset($examData))
                                        {{ $examData->name ? $examData->name : ''}}
                                        @endif
                                   </td>


                                    <td>{{ $student->total_mark ?? "0" }}</td>
                                    <td>{{ $student->right_ans ?? "0" }}</td>
                                    <td>{{ $student->wrong_ans ?? "0" }}</td>
                                    <td>{{ $student->get_mark ?? "0" }}</td>
                                    <td>{{ $student->note ?? "" }}</td>
                                    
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
