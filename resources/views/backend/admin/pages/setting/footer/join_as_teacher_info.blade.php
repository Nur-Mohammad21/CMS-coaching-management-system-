@extends('backend.admin.pages.setting.all_setting')
@section('setting_title',$title)
@section('setting_content')
    <div class="row">
        <div class="col-md-12">
            <form class="form-horizontal" action="{{ route('admin.setting.update') }}" method="post"
                  enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Your content</h3>
                        <button class="btn btn-dark float-end" type="submit">Update Now</button>
                    </div>
                    {{-- <div class="card-body">
                        <input type="hidden" name="types[]" value="join_as_teacher">
                        <textarea name="join_as_teacher" id="join_as_teacher" rows="20">{!! get_setting('join_as_teacher') !!}</textarea>
                    </div> <!-- end card-body --> --}}
                    <input type="hidden" name="types[]" value="join_as_teacher">
                    <div id="join_as_teacher-post"></div>
                    <div class="form-control" id="services_editor" style="border: 1px solid #ccced1; border-top: 0;">
                        {!! get_setting('join_as_teacher') !!}
                    </div>

                    <input type="hidden" name="join_as_teacher" id="join_as_teacher"
                        value="{{ get_setting('join_as_teacher') }}">
                </div> <!-- end card-->
            </form>
        </div> <!-- end col -->
    </div>
@endsection
@section('script')
    <script>
       const hiddenInput = document.getElementById('join_as_teacher')
        DecoupledEditor
            .create(document.querySelector('#services_editor'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#join_as_teacher-post');
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInput.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
