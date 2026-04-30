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
                        <h3 class="header-title d-inline">All Success Student <span class="badge badge-success-lighten">{{$students->count()}}</span></h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @if (Auth::user()->type == 'super_admin')
                            <a href="" class="btn btn-success btn-sm float-end" style="margin-right: 20px;"><i class="mdi mdi-plus"></i>Add Student</a>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($students as $student)
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100">
                                        <div class="card-header p-4">
                                            <img src="{{asset($student->image) ?? defaultImage()}}" class="card-img-top rounded" alt="{{ $student->name ?? '' }}">
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray">{{ $student->name ?? "student Name" }}</span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray">{{ $student->position ?? "student Name" }}</span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray">{{ $student->department ?? "student Name" }}</span>
                                        </div>
                                        <div class="card-body">
                                            <span class="h4 font-weight-normal text-gray">{{ $student-> college ?? "student Name" }}</span>
                                        </div>
                                        {{-- <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center"
                                                <div class="">
                                                    @if (Auth::user()->type == 'super_admin')
                                                        <a href="" class="btn btn-sm btn-success" title="Edit"><i class="mdi mdi-home-edit-outline"></i></a>
                                                    @endif
                                                    @if (Auth::user()->type == 'super_admin')
                                                        <a href="" class="btn btn-sm btn-danger" onclick="deleteData({{ $student->id }})">
                                                            <i class="mdi mdi-trash-can"></i>
                                                            <form action=""></form>
                                                        </a>
                                                        <form action="" id="delete-form-{{$student->id}}" method="post" class="d-none">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
