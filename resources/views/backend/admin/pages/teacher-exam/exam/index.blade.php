@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h4 class="d-inline-block">Question Lists</h4>
                        <a href="{{ route('admin.teacher_exam.teacher-exam.create') }}" class="btn btn-primary float-end">Create Exam</a>
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Created Date</th>
                                <th>Exam Name</th>
                                <th>Published Link</th>
                                <th>Total Questions</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($exams as $exam)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $exam->created_at->format('d-M-Y') }}<br><span class="text-primary">
                                        {{ $exam->created_at->format('h:i:s a') }}</span></td>
                                    <td>{{ $exam->name }}</td>
                                    <td>
                                        <span class="d-inline-block text-dark">{{ $exam->unique_id }}</span>
                                    </td>
                                    
                                    <td>
                                        {{ $exam->questions->count() ?? '' }}
                                    </td>
                                    <td class="">
                                       @if(Auth::user()->type == 'super_admin')
                                        <a href="{{ route('admin.teacher_exam.publish',$exam->id) }}" class="btn btn-sm btn-success">Publish</a>
                                        @endif
                                        {{-- @endcan --}}
                                      
                                        <a href="{{ route('admin.teacher_exam.question-index',$exam->id) }}" class="btn btn-sm btn-primary">Setup Question</a>
                                       
                                        <a href="{{ route('admin.teacher_exam.teacher-exam.edit',$exam->id) }}" class="btn btn-sm btn-success">Edit</a>
                                      
                                        <a href="" onclick="deleteData({{ $exam->id }})" class="btn btn-sm btn-danger">Delete</a>
                                        <form action="{{ route('admin.teacher_exam.teacher-exam.destroy',$exam->id) }}" class="d-none" method="post" id="delete-form-{{$exam->id}}">@csrf @method('DELETE')</form>
                                        {{-- <a class="btn btn-sm btn-danger" href="#ex1" rel="modal:open">Delete</a> --}}
                                       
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
<!-- Modal -->
<div id="ex1" class="modal">
  <p>Thanks for clicking. That felt good.</p>
  <a href="#" rel="modal:close">Close</a>
</div>

@endsection
