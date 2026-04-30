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
                        <h3 class="header-title d-inline">{{ $title }} <span class="badge badge-success-lighten">{{\App\Models\Tag::count()}}</span></h3>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <a href="{{ route('admin.tag.create') }}" class="btn btn-success btn-sm float-end"><i class="mdi mdi-plus"></i> Create Tag</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                                            <thead>
                                            <tr>
                                                <th>SL No</th>
                                                <th class="text-center">Tag Name</th>
                                                <th class="text-center">Status</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($tags as $tag)
                                                <tr>
                                                    <td>{{ $tag->serial }}</td>
                                                    <td>{{ $tag->name ?? '' }}</td>
                                                    <td>
                                                        @if($tag->status)
                                                            <a href="{{ route('admin.tag.show',$tag->id) }}" class="badge bg-success">Published</a>
                                                        @else
                                                            <a href="{{ route('admin.tag.show',$tag->id) }}" class="badge bg-danger">Unpublished</a>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{-- @can('Tag.Edit') --}}
                                                        <a href="{{ route('admin.tag.edit',$tag->id) }}" class="btn btn-sm btn-success">Edit</a>
                                                        {{-- @endcan
                                                        @can('Tag.Delete') --}}
                                                            <a onclick="deleteData({{ $tag->id }})" class="btn btn-sm btn-danger">Delete</a>
                                                                <form action="{{ route('admin.tag.destroy',$tag->id) }}" id="delete-form-{{$tag->id}}" method="post" class="d-none">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                        {{-- @endcan --}}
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
                </div>
            </div>
        </div>
    </div>
@endsection
