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
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ route('admin.newsyoutube.index') }}" class="btn btn-danger btn-sm float-end">All Video</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form action="{{ route('admin.newsyoutube.store') }}" method="post">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label">Serial <span class="text-danger">*</span></label>
                                                <input type="number" name="serial" class="form-control" placeholder="Enter Serial">
                                                @error('serial ')
                                                <small id="serial" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" placeholder="Enter Title">
                                                @error('title ')
                                                <small id="text" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description<span class="text-danger">*</span></label>
                                               
                                                    <div id="toolbar-container"></div>
            
                                                    <div class="form-control" id="editor" style="border: 1px solid #ccced1; border-top: 0;">
                                                       
                                                    </div>
            
                                                    <input type="hidden" name="description" id="description" value="">
                                                @error('description')
                                                <small id="description" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>



                                            <div class="mb-3">
                                                <label class="form-label">Link<span class="text-danger">*</span></label>
                                                <input type="text" name="link" class="form-control" placeholder="Enter Link">
                                                @error('text')
                                                <small id="text" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('script')
    <script>
        const hiddenInput = document.getElementById('description')
        DecoupledEditor
            .create( document.querySelector( '#editor' ) )
            .then( editor => {
                const toolbarContainer = document.querySelector( '#toolbar-container' );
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