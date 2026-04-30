@extends('backend.admin.layouts.app')
@section('content')
    <!-- Start Content-->
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-xl-7 mx-auto">
                <div class="card border border-secondary">
                    <div class="card-body">
                        <form action="{{ route('admin.post.update',$post->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="simpleinput" class="form-label">Image</label>
                                <input name="image" type="file" id="dropify"  class="form-control dropify" data-default-file="{{ asset($post->image) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Post Details</label>
                                <textarea class="form-control" name="description">{!! $post->description ?? old('description') !!}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Publish Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('backend/assets/js/lib/dropify.js') }}"></script>

    <!-- quill js -->
    <script src="{{asset('/')}}backend/assets/js/vendor/quill.min.js"></script>
    <!-- quill Init js-->
    <script src="{{asset('/') }}backend/assets/js/pages/demo.quilljs.js"></script>

<!-- SimpleMDE js -->
{{--<script src="{{ asset('/') }}backend/assets/js/vendor/simplemde.min.js"></script>--}}
{{--<!-- SimpleMDE demo -->--}}
{{--<script src="{{ asset('/') }}backend/assets/js/pages/demo.simplemde.js"></script>--}}



@endsection
