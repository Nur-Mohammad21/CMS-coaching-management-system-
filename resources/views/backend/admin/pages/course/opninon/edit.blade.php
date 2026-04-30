@extends('backend.admin.layouts.app')
@section('title','Edit Course Content')

@section('content')
    <!-- Start Content-->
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
                        <h4 class="header-title d-inline">{{ $title }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mx-auto">
                                <form action="{{ route('admin.course-opinion.update',$opinion->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <label for="">Serial</label>
                                        <input type="number" class="form-control" name="serial" value="{{ $opinion->serial }}">
                                    </div>
                                    <div class="mb-2">
                                        <label for="">Image</label>
                                        <input type="file" class="form-control" name="image">
                                        <small><a href="{{ asset($opinion->image) }}" target="_blank">{{ $opinion->image }}</a></small>
                                    </div>
                                    <div class="mb-2">
                                        <label for="">Description</label>
                                        <textarea name="description" id="" class="form-control" rows="4">{!! $opinion->description !!}</textarea>
                                    </div>

                                    <div class="mb-2">
                                        <button type="submit" class="btn btn-success float-end">Submit</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
