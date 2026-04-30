@extends('backend.admin.layouts.app')
@section('title','Edit Course Content')
@section('content')
    <!-- Start Content-->
    <div class="row"> 
        <div class="col-12">
            <div class="card bg-dark text-white border shadow text-center">
                <div class="card-body">
                    <h1>{{ $title }}</h1>
                    <h4>Course : {{ $course->title ?? '' }}</h4>
                </div>
                <div class="card-header text-white bg-dark">
                    <a href="{{ route('admin.course.edit-course') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
            
                <div class="card border border-secondary">
                    <div class="card-body">
                        @include('backend.admin.components.main.pdf_tabs')
                    </div>
                </div>
            </div>
            <div class="col-12 mt-3">
                <div class="card border border-secondary">
                    <div class="card-header">
                        <h4 class="header-title d-inline">All Course Opinion</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped border border-dark text-dark">
                            <thead>
                            <tr>
                                <th>Serial</th>
                                <th class="text-center">Image</th>
                                <th>Description</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <form action="{{ route('admin.course-opinion.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <td><input type="number" name="serial" class="form-control" placeholder="Order Number"></td>
                                    <td><input type="file" name="image" class="form-control" placeholder="Image"></td>
                                    <td><textarea name="description" id="" class="form-control"></textarea></td>
                                    <td><button type="submit" class="btn btn-sm btn-success">Save  Opinion</button></td>
                                </form>
                            </tr>
                            @foreach($opinions as $key => $opinion)
                                <tr>
                                    <td>
                                        <a href="">{{ $opinion->serial }}</a>
                                    </td>
                                    <td class="text-center mx-auto">
                                        <div class="text-center mx-auto" style="width: 65px;height: 65px;overflow: hidden;border-radius: 50px;">
                                            <img class="text-center" src="{{ asset($opinion->image) ?? defaultImage() }}" style="width: 100%;height: 100%;" alt="Opinion Image">
                                        </div>
                                    </td>
                                    <td>
                                        {!! Str::limit($opinion->description,500) !!}
                                    </td>
                                    <td class="text-center">
                                        @can('Edit.Course')
                                            <a href="{{ route('admin.course-opinion.edit',$opinion->id) }}" class="btn btn-dark btn-sm"><i class="mdi mdi-book-edit"></i></a>
                                        @endcan
                                        @can('Edit.Course')
                                            <a href="Javascript:void(0);" onclick="deleteData({{ $opinion->id }})" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can"></i></a>
                                            <form action="{{ route('admin.course-opinion.destroy',$opinion->id) }}" id="delete-form-{{$opinion->id}}" method="post">@csrf @method('DELETE')</form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
        <!-- end row-->
    </div> <!-- container -->
@endsection
