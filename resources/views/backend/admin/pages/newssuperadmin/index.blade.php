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
                        <h3 class="header-title d-inline">{{ $title }} <span class="badge badge-success-lighten">{{$news->count()}}</span></h3>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @if (Auth::user()->type == 'super_admin')
                        <a href="{{ route('admin.newsadmin.create') }}" class="btn btn-success btn-sm float-end"><i class="mdi mdi-plus"></i> Create News</a>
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
                                                <th class="text-center">Title</th>
                                                <th class="text-center">Description</th>
                                                <th class="text-center">Status</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($news as $key=> $newsData)
                                                <tr>
                                                    <td>{{ $key +1 }}</td>
                                                    <td>{{ $newsData->category->name ?? '' }}</td>
                                                    <td>{!! Str::limit($newsData->title ?? '', 20) !!}</td>
                                                    <td>{!! Str::limit($newsData->description ?? '', 100) !!}</td>


                                                    <td>
                                                        @if($newsData->status == 1)
                                                            <a href="{{ route('admin.newsadmin.show',$newsData->id) }}" class="badge bg-success">Published</a>
                                                        @else
                                                            <a href="{{ route('admin.newsadmin.show',$newsData->id) }}" class="badge bg-danger">Unpublished</a>
                                                        @endif
                                                    </td>


                                                    <td>
                                                        {{-- @can('Category.Edit') --}}
                                                            <a href="{{ route('frontend.v2.news.details',$newsData->slug) }}" class="btn btn-sm btn-success">View</a>
                                                            <a href="{{ route('admin.newsadmin.edit',$newsData->id) }}" class="btn btn-sm btn-success">Edit</a>
                                                        {{-- @endcan
                                                        @can('Category.Delete') --}}
                                                            <a onclick="deleteData({{ $newsData->id }})" class="btn btn-sm btn-danger">Delete</a>
                                                            <form action="{{ route('admin.newsadmin.destroy',$newsData->id) }}" id="delete-form-{{$newsData->id}}" method="post" class="d-none">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        {{-- @endcan --}}
                                                        @if($newsData->status == 1)

                                                        <a href="{{ route('admin.unpublished.news',$newsData->id) }}" class="btn btn-sm btn-warning">Unpublish</a>

                                                        @else
                                                        <a href="{{ route('admin.published.news',$newsData->id) }}" class="btn btn-sm btn-primary">Publish</a>

                                                        @endif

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
