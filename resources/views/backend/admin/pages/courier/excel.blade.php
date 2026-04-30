@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-white border shadow text-center">
                <div class="card-body">
                    <h1>{{ $title }}</h1>
                    <p>{{ $selectCourse->title }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card border shadow">
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline">{{ $title }}</h3>
                    <a href="{{ route('admin.student.index') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                </div>

                <div class="card-body">
                    <div style="text-align: right;">
                        <form action="{{ route('admin.generate.all.student') }}">
                            <div class="row">

                                <div class="col">
                                    <select class="form-select" aria-label="Default select example" id="courseSelect">
                                        <option selected disabled>Select Course</option>
                                        @foreach ($courses as $course)
                                        <option value="{{ route('admin.course.courseselect', $course->id) }}" {{ isset($selectCourse) && $course->id == $selectCourse->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- <div class="col">
                                    <input type="submit" class="btn btn-primary btn-sm" value="Generate Students">
                                </div> --}}
                            </div>
                        </form>
                    </div>

                    <div class="mt-3">
                        <form action="{{ route('admin.generate.excel.student') }}">

                            <div class="row">

                                <div class="col">
                                    <label for="from">From</label>
                                    <input type="date" class="form-control" name="from" id="from" aria-label="From" value="{{ old('from') }}">
                                    @error('from')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col">
                                    <label for="to">To</label>
                                    <input type="date" class="form-control" name="to" id="to" aria-label="To" value="{{ old('to') }}">
                                    @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>


                                <input type="hidden" name="course_id" value="{{ $selectCourse->id }}">

                                

                               
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <input type="number" class="form-control" name="price" placeholder="Price">
                                </div>
                                <div class="col">
                                    <input type="number" class="form-control" name="selling_price" placeholder="Selling Price">
                                </div>

                                <div class="col">
                                    <input type="text" class="form-control" name="category" placeholder="Category">
                                </div>

                                <div class="col">
                                    <input type="text" class="form-control" name="unit" placeholder="Unt">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="size" placeholder="Size">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="category_id" placeholder="Category Id">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="variant_id" placeholder="Variant ID">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="weight" placeholder="Weight(gm)">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="instruction" placeholder="Instruction">
                                </div>
                                <div class="col">
                                    <input type="submit" class="btn btn-primary btn-sm" value="Generate">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('courseSelect').addEventListener('change', function() {
        let url = this.value;
        if (url) {
            window.location.href = url;
        }
    });

</script>

@endsection
