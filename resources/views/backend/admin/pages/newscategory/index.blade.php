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
                        <h3 class="header-title d-inline">{{ $title }} <span class="badge badge-success-lighten">{{$categories->count()}}</span></h3>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @if (Auth::user()->type == 'super_admin')
                        <a href="{{ route('admin.newscategory.create') }}" class="btn btn-success btn-sm float-end"><i class="mdi mdi-plus"></i> Create Category</a>
                        @endcan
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
                                                <th class="text-center">Category Name</th>
                                                <th class="text-center">Status</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($categories as $category)
                                                <tr>
                                                    <td>{{ $category->serial }}</td>
                                                    <td>{{ $category->name ?? '' }}</td>
                                                    <td>
                                                        @if($category->is_status)
                                                            <a href="{{ route('admin.newscategory.show',$category->id) }}" class="badge bg-success">Published</a>
                                                        @else
                                                            <a href="{{ route('admin.newscategory.show',$category->id) }}" class="badge bg-danger">Unpublished</a>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{-- @can('Category.Edit') --}}
                                                            <a href="{{ route('admin.newscategory.edit',$category->id) }}" class="btn btn-sm btn-success">Edit</a>
                                                        {{-- @endcan
                                                        @can('Category.Delete') --}}
                                                            <a onclick="deleteData({{ $category->id }})" class="btn btn-sm btn-danger">Delete</a>
                                                            <form action="{{ route('admin.newscategory.destroy',$category->id) }}" id="delete-form-{{$category->id}}" method="post" class="d-none">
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
