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
                <form action="{{ route('admin.course.store') }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @can('Course.Create')
                            <button type="submit" class="btn btn-success btn-sm d-inline-block float-end" style="margin-right: 10px;"><i class="mdi mdi-content-save"></i> Save Course </button>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card border">
                                    <div class="card-header text-dark">
                                        <p class="font-weight-bold">Select Course Tag , Category And Teacher</p>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="mb-3 col-md-6">
                                                <label for="inputEmail4" class="form-label text-dark">Select Available Tag <span class="text-danger">*</span></label>
                                                <select class="form-control select2 @error('tag_id') is-invalid @enderror" name="tag_id" data-toggle="select2">
                                                    <option class="" disabled selected>Select</option>
                                                    @foreach($tags as $tag)
                                                        <option value="{{ $tag->id }}">{{ $tag->name ?? '' }}</option>
                                                    @endforeach
                                                </select>
                                                @error('tag_id')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label for="inputEmail4" class="form-label text-dark"> <span class="text-danger">*</span></label>
                                                <select class="form-control select2 @error('category_id') is-invalid @enderror" name="category_id" data-toggle="select2" required>
                                                    <option class="" disabled selected>Select</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name ?? '' }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="mb-3 col-md-12">
                                                <label for="" class="form-label text-dark">Select Course Teacher <span class="text-danger">*</span></label>
                                                <select class="select2 form-control border-dark text-dark select2-multiple" name="teachers_id[]" data-toggle="select2" multiple="multiple" data-placeholder="Select Course Teacher">
                                                    @foreach($teachers as $teacher)
                                                        <option value="{{ $teacher->id }}">{{ $teacher->name ?? '' }}</option>
                                                    @endforeach
                                                </select>
                                                @error('teachers_id')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card border">
                                    <div class="card-header">
                                        <p class="font-weight-bold">Course Information</p>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="mb-3 col-md-12">
                                                <label for="" class="form-label">Course name or course title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="title" placeholder="Course name or course title">
                                                @error('title')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="mb-3 col-md-12">
                                                <label for="" class="form-label">কোর্স এর বিস্তারিত বিবরন</label>
                                                <textarea name="course_description" id="courseDescription" placeholder='Insert text 5000 characters max'></textarea>
                                                @error('title')
                                                <small id="" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <p class="text-dark">Course Thumbnail And Caver Image</p>
                                    </div>
                                    <div class="card-body">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#courseDescription'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
