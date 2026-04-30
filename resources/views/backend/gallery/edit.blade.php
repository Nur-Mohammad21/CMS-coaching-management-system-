@extends('backend.admin.layouts.app')
@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <form action="{{ route('gallery.update', $gallery->id) }}" method="post" enctype="multipart/form-data" class="card border shadow">
                @csrf
                @method('PUT')

                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline">{{ $title }}</h3>
                    <a href="{{ route('gallery.index') }}" class="btn btn-danger btn-sm float-end">
                        <i class="mdi mdi-arrow-left"></i> Back to List
                    </a>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="{{ $gallery->title }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Change Image</label>
                                <input type="file" name="image" class="form-control">
                                <small class="text-muted">Leave blank to keep existing image.</small>
                            </div>
                            <div class="mb-3">
                                <img src="{{ asset($gallery->image_path) }}" width="150" height="auto" class="img-thumbnail">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                        <i class="mdi mdi-content-save"></i> Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
