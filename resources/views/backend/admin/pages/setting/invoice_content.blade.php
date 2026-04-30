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
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="">Invoice Content One</label>
                            {{-- <input type="hidden" name="types[]" value="invoice_content_one">
                            <textarea name="invoice_content_one" class="form-control" id="invoice_content_one" rows="7">{!! get_setting('invoice_content_one') !!}</textarea> --}}
                        
                            <input type="hidden" name="types[]" value="invoice_content_one">
                            <div id="invoice_content_one-post"></div>
                            <div class="form-control" id="services_editor_one" style="border: 1px solid #ccced1; border-top: 0;">
                                {!! get_setting('invoice_content_one') !!}
                            </div>
        
                            <input type="hidden" name="invoice_content_one" id="invoice_content_one"
                                value="{{ get_setting('invoice_content_one') }}">
                        
                        </div>

                        <div class="mb-4">
                            <label for="">Invoice Content Two</label>

                            <input type="hidden" name="types[]" value="invoice_content_two">
                            <div id="invoice_content_two-post"></div>
                            <div class="form-control" id="services_editor_two" style="border: 1px solid #ccced1; border-top: 0;">
                                {!! get_setting('invoice_content_two') !!}
                            </div>
        
                            <input type="hidden" name="invoice_content_two" id="invoice_content_two"
                                value="{{ get_setting('invoice_content_two') }}">
                            {{-- <input type="hidden" name="types[]" value="invoice_content_two">
                            <textarea name="invoice_content_two" class="form-control" id="invoice_content_two" rows="7">{!! get_setting('invoice_content_two') !!}</textarea> --}}
                        </div>

                        <div class="mb-4">
                            <label for="">Invoice Footer Content</label>
                            {{-- <input type="hidden" name="types[]" value="invoice_footer_content">
                            <textarea name="invoice_footer_content" class="form-control" id="invoice_footer_content" rows="7">{!! get_setting('invoice_footer_content') !!}</textarea> --}}

                            <input type="hidden" name="types[]" value="invoice_footer_content">
                            <div id="invoice_footer_content-post"></div>
                            <div class="form-control" id="services_editor" style="border: 1px solid #ccced1; border-top: 0;">
                                {!! get_setting('invoice_footer_content') !!}
                            </div>
        
                            <input type="hidden" name="invoice_footer_content" id="invoice_footer_content"
                                value="{{ get_setting('invoice_footer_content') }}">
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </form>
        </div> <!-- end col -->
    </div>
@endsection

@section('script')
    <script>
        
        const hiddenInput = document.getElementById('invoice_footer_content')
        DecoupledEditor
            .create(document.querySelector('#services_editor'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#invoice_footer_content-post');
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInput.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });


            const hiddenInputone = document.getElementById('invoice_content_one')
        DecoupledEditor
            .create(document.querySelector('#services_editor_one'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#invoice_content_one-post');
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInputone.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });




            const hiddenInputwo = document.getElementById('invoice_content_two')
        DecoupledEditor
            .create(document.querySelector('#services_editor_two'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#invoice_content_two-post');
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInputwo.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });


    </script>
@endsection
