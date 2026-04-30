@extends('backend.admin.layouts.app')
@section('title', $title)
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
                <form action="{{ route('admin.success.store') }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i
                                class="mdi mdi-arrow-left"></i> Go Back</a>
                        <button type="submit" class="btn btn-success btn-sm d-inline-block float-end"
                            style="margin-right: 10px;"><i class="mdi mdi-content-save"></i> Save Student </button>
                    </div>
                    <div class="card-body">
                         {{-- <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">ID <span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Student Id" name="id">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Image ( W-255 by H-170 ) <span
                                    class="text-danger font-weight-bold">*</span></label>
                            <div class="col-9">
                                <input type="file" class="form-control" placeholder="Student Image" name="image">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Full Name <span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Student full name" name="name">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Position <span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Section Name" name="position">
                                @error('position')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Department<span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Department Name" name="department">
                                @error('department')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                          <div class="row mb-3">
                            <label for="" class="col-3 col-form-label"> college Name <span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder=" college name" name=" college">
                                @error(' college')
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
