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
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <a href="{{ route('admin.tag.create') }}" class="btn btn-success btn-sm float-end"><i class="mdi mdi-plus"></i> Create Tag</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form action="{{ route('admin.tag.update',$tag->id) }}" method="post">
                                            @csrf
                                            @method('put')
                                            <div class="mb-3">
                                                <label class="form-label">Tag name <span class="text-danger">*</span></label>
                                                <input type="text" name="name" value="{{ $tag->name }}" class="form-control" placeholder="Enter tag name">
                                                @error('name')
                                                <small id="emailHelp" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tag Serial Number <span class="text-danger">*</span></label>
                                                <input type="number" name="serial" value="{{ $tag->serial }}" class="form-control" placeholder="Enter tag serial number">
                                                @error('serial')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </form>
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
