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
                        <h3 class="header-title d-inline">{{ $title }}<span class="badge badge-success-lighten">{{$freeClasses->count()}}</span></h3>
                        <a href="{{ route('admin.course.edit-course') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @can('Edit.Course')
                            <a href="{{ route('admin.freeclass.create') }}" class="btn btn-success btn-sm float-end" style="margin-right: 20px;"><i class="mdi mdi-plus"></i>Add Free Playlist</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                            <tr>
                                <th>Playlist Name</th>
                                <th>Serial Number</th>
                                <th>Videos</th>
                                <th class="text-left">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($freeClasses as $key => $chapter)
                                    <tr>
                                        <td>
                                            <div class="form-check mb-2">
                                                {{--<input type="radio" name="chapter_id" id="chapter-{{optional($chapter)->id}}" onclick="setId({{ optional($chapter)->id }})">--}}
                                                <label class="form-check-label" style="cursor: pointer;" for="chapter-{{$chapter->id}}">{{ optional($chapter)->name }}</label>
                                            </div>
                                        </td>
                                        <td>{{ optional($chapter)->serial }}</td>
                                        <td>{{  $chapter->video->count() }}</td>
                                       
                                        <td class="text-left">
                                            @can('Edit.Course')
                                                <a href="{{ route('admin.freeclass.video',$chapter->id) }}"class="btn btn-dark btn-sm"><i class="mdi mdi-video"></i> Video</a>
                                                <a href="{{ route('admin.freeclass.edit',$chapter->id ?? '') }}" class="btn btn-dark btn-sm"><i class="mdi mdi-book-edit"></i> Edit</a>
                                           
                                                <a href="Javascript:void(0);" onclick="deleteData({{ $chapter->id }})" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can"></i> Delete</a>
                                                <form action="{{ route('admin.freeclass.destroy',$chapter->id) }}" id="delete-form-{{$chapter->id}}" class="d-none" method="post">@csrf @method('DELETE')</form>
                                            @endcan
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
