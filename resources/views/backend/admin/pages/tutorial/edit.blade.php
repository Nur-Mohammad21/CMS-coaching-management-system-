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
                <form action="{{ route('admin.tutorial.update',$tutorial->id) }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    @method('put')
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ route('admin.tutorial.index') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <button type="submit" class="btn btn-success btn-sm d-inline-block float-end" style="margin-right: 10px;"><i class="mdi mdi-content-save"></i> Update Tutorial </button>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Serial <span class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="number"
                                       class="form-control"
                                       placeholder="Serial"
                                       name="serial"
                                       value="{{ $tutorial->serial ?? "" }}"
                                >
                                @error('title')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Title <span class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text"
                                       class="form-control"
                                       placeholder="Tutorial Title"
                                       name="title"
                                       value="{{ $tutorial->title ?? "" }}"
                                >
                                @error('title')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Video URL <span class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text"
                                       class="form-control"
                                       placeholder="Tutorial Video URL"
                                       name="video"
                                       value="{{ $tutorial->video ?? "" }}"
                                >
                                @error('video')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
