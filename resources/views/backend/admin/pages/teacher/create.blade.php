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
                <form action="{{ route('admin.teacher.store') }}" method="post" enctype="multipart/form-data"
                    class="card border shadow">
                    @csrf
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i
                                class="mdi mdi-arrow-left"></i> Go Back</a>
                        <button type="submit" class="btn btn-success btn-sm d-inline-block float-end"
                            style="margin-right: 10px;"><i class="mdi mdi-content-save"></i> Save Teacher </button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Image ( W-255 by H-170 ) <span
                                    class="text-danger font-weight-bold">*</span></label>
                            <div class="col-9">
                                <input type="file" class="form-control" placeholder="Teacher Image" name="image">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Full Name <span
                                    class="text-danger font-weight-bold"> * </span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Teacher full name" name="name">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="role" class="col-3 col-form-label">Role <span
                                    class="text-danger font-weight-bold">*</span></label>
                            <div class="col-9">
                                <select name="role" class="form-control" required>
                                    <option value="">Select Role</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="staff">Staff</option>
                                </select>
                                @error('role')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label"> University <span
                                    class="text-danger font-weight-bold">*</span></label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Line 2 teacher information"
                                    name="line2">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">College </label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Line 3 teacher information"
                                    name="line3">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Profession </label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Line 5 teacher information"
                                    name="line5">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Facebook Page URL</label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Teacher facebook page url"
                                    name="fb_page">
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label">Youtube Channel</label>
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Teacher youtube channel url"
                                    name="youtube_channel">
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="" class="col-3 col-form-label"> Year Of Experience </label>
                            <div class="col-9">
                                <input type="number" class="form-control" placeholder="Year Of Experience"
                                    name="experience_year">
                            </div>
                        </div>

                    </div>


                </form>
            </div>
        </div>
    </div>
@endsection
