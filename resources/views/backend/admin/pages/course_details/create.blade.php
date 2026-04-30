@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                        <h4>Course : {{ $course->title ?? '' }}</h4>
                        <h6 class="text-capitalize">filup all input field carefully</h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <form action="{{ route('admin.course-details.update',$course->id)  }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    @method('put')
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
{{--                        <a href="{{ route('admin.course-by-chapter',$course->id)  }}" class="btn btn-success btn-sm float-end" style="margin-right: 10px;"><i class="mdi mdi-book-alert"></i>Classes</a>--}}
{{--                        <a href="{{  route('admin.course.show',$course->id)  }}" class="btn btn-primary btn-sm float-end"  style="margin-right: 10px;"><i class="mdi mdi-pen-lock"></i> Exams</a>--}}
                    </div>



                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">Course Title</label>
                                    @include('backend.admin.components.form_element.input',['type'=>'text','name'=>'title','value'=>$course->title ??""])
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">কোর্স এর বিস্তারিত বিবরন</label>
                                    {{-- <textarea name="course_description" id="courseDescription" placeholder='Insert text 5000 characters max'>{!! $course->courseDetails->course_description ??"" !!}</textarea> --}}
                                    <div id="toolbar-course"></div>
                                    <div class="form-control" id="course-editor" style="border: 1px solid #ccced1; border-top: 0;">
                                        {!! $course->courseDetails->course_description ??"" !!}
                                    </div>
                                    <input type="hidden" name="course_description" id="course_description" value="{{ get_setting('course_description') }}">
                                </div>

                                
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Regular Course Fee</label>
                                    @include('backend.admin.components.form_element.input',['type'=>'number','name'=>'regular_course_fee','value'=>$course->regular_course_fee])
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Discount</label>
                                    @include('backend.admin.components.form_element.input',['type'=>'number','name'=>'discount_fee','value'=>$course->discount_fee])
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Cover Image (W-1350 by H-350)</label>
                                    <input type="file" name="image" class="form-control dropify" data-default-file="{{ asset(optional($course->courseDetails)->image) }}" />
                                </div>
                                {{--<div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Thumbnail ( W-257 by H-220 )</label>
                                    <input type="file" name="course_image" class="form-control dropify" data-default-file="{{ asset($course->image) }}" />
                                </div>--}}



                                
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                            <i class="mdi mdi-content-save"></i> Update Course </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script>
        ClassicEditor
            .create(document.querySelector('#courseDescription'))
            .catch(error => {
                console.error(error);
            });
    </script> --}}
    @section('script')
    <script>
        const hiddenInput = document.getElementById('course_description')
        DecoupledEditor
            .create( document.querySelector( '#course-editor' ) )
            .then( editor => {
                const toolbarContainer = document.querySelector( '#toolbar-course' );
                toolbarContainer.appendChild( editor.ui.view.toolbar.element );
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInput.value = editor.getData();
                });
            })
            .catch( error => {
                console.error( error );
            });
    </script>
@endsection
@endsection
