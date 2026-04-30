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
    <div class="col-md-12">
        <form action="{{ route('admin.faq.update',$faq->id) }}" method="post" class="card border shadow">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h3 class="d-inline-block">Your content</h3>
                    <button class="btn btn-dark float-end" type="submit">Update Now</button>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <label for="title">Serial : <span class="text-danger fw-bolder">*</span></label>
                        </div>
                        {{-- <input type="hidden" name="types[]" value="invoice_content_one">
                        <textarea name="invoice_content_one" class="form-control" id="invoice_content_one" rows="7">{!! get_setting('invoice_content_one') !!}</textarea> --}}
                       <div class="col-md-9">

                        <input type="number" name="serial" value="{{ $faq->serial ?? '' }}" class="form-control">
                        {{-- <input type="hidden" name="types[]" value="serial">
                        <div id="invoice_content_one-post"></div>
                        <div class="form-control" id="services_editor_one" style="border: 1px solid #ccced1; border-top: 0;">
                            {!! $faq->serial ?? '' !!}
                        </div>
    
                        <input type="hidden" name="serial" id="invoice_content_one"
                            value="{{ $faq->serial ?? '' }}"> --}}

                        </div>   
                    
                    </div>

                    <div class="row mb-2">

                         <div class="col-md-3">
                            <label for="title">Faq Title : <span class="text-danger fw-bolder">*</span></label>
                        </div>
                        <div class="col-md-9">
                        <input type="hidden" name="types[]" value="title">
                        <div id="invoice_content_two-post"></div>
                        <div class="form-control" id="services_editor_two" style="border: 1px solid #ccced1; border-top: 0;">
                            {!! $faq->title ?? '' !!}
                        </div>
                        </div>
                        <input type="hidden" name="title" id="invoice_content_two"
                            value="{{ $faq->title ?? '' }}">
                        {{-- <input type="hidden" name="types[]" value="invoice_content_two">
                        <textarea name="invoice_content_two" class="form-control" id="invoice_content_two" rows="7">{!! get_setting('invoice_content_two') !!}</textarea> --}}
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-3">
                            <label for="description">Faq Details : <span class="text-danger fw-bolder">*</span></label>
                        </div>
                        {{-- <input type="hidden" name="types[]" value="invoice_footer_content">
                        <textarea name="invoice_footer_content" class="form-control" id="invoice_footer_content" rows="7">{!! get_setting('invoice_footer_content') !!}</textarea> --}}
                        <div class="col-md-9">
                        <input type="hidden" name="types[]" value="description">
                        <div id="invoice_footer_content-post"></div>
                        <div class="form-control" id="services_editor" style="border: 1px solid #ccced1; border-top: 0;">
                            {!! $faq->description ?? '' !!}
                        </div>
    
                        <input type="hidden" name="description" id="invoice_footer_content"
                            value="{{ $faq->description ?? '' }}">
                        </div>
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
