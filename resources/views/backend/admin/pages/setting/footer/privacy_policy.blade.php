@extends('backend.admin.pages.setting.all_setting')
@section('setting_title', $title)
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
                        <input type="hidden" name="types[]" value="privacy_policy">
                        <textarea name="privacy_policy" id="privacyPolicy" rows="20">{!! get_setting('privacy_policy') !!}</textarea>
                    </div> <!-- end card-body --> --}}


                    <input type="hidden" name="types[]" value="privacy_policy">
                    <div id="refund-policy"></div>
                    <div class="form-control" id="services_editor" style="border: 1px solid #ccced1; border-top: 0;">
                        {!! get_setting('privacy_policy') !!}
                    </div>

                    <input type="hidden" name="privacy_policy" id="privacy_policy"
                        value="{{ get_setting('privacy_policy') }}">


                </div> <!-- end card-->
            </form>
        </div> <!-- end col -->
    </div>
@endsection
@section('script')
    <script>
        const hiddenInput = document.getElementById('privacy_policy')
        DecoupledEditor
            .create(document.querySelector('#services_editor'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#refund-policy');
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
