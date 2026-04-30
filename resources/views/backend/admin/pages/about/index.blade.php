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
                        <h3 class="header-title d-inline-block">আমাদের কথা <span class="badge badge-success-lighten"></span></h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                          

<form action="{{ route('admin.setting.update') }}" method="POST" enctype="multipart/form-data" class="col-6 mt-3 px-3">
    @csrf
    <div class="card h-100 border border-dark">
        <div class="card-header bg-dark text-white">
            <h4>Our Message</h4>
        </div>
        <div class="card-body">
            <input type="hidden" name="types[]" value="about_image">

            <div class="mb-3">
                <label for="about_image" class="form-label">Upload Image</label>
                <input type="file" name="about_image" id="about_image" class="form-control" accept="image/*" required>
            </div>

           
                <div class="mt-3">
                    <label class="form-label">Current Image:</label><br>
                    <img src="{{ asset($aboutImage->value) }}" alt="About Image" class="img-thumbnail" width="200">
                </div>
       
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-dark btn-sm float-end">Submit</button>
        </div>
    </div>
</form>


                            <form action="{{ route('admin.setting.update') }}" method="post" class="col-6 mt-3 px-3">
                                @csrf
                                <div class="card h-100 border border-dark">
                                    <div class="card-header bg-dark text-white">
                                        <h4>Description</h4>
                                    </div>
                                    <div class="card-body">
                                        <input type="hidden" name="types[]" value="our_home_description">

                                        <!-- The toolbar will be rendered in this container. -->
                                        <div id="toolbar-container"></div>

                                        <!-- This container will become the editable. -->
                                        <div class="form-control" id="editor" style="border: 1px solid #ccced1; border-top: 0;">
                                            {!!  get_setting('our_home_description')  !!}
                                        </div>

                                        <input type="hidden" name="our_home_description" id="our_home_description" value="{{ get_setting('our_home_description') }}">

                                       {{-- <textarea name="our_home_description" class="form-control" rows="5"
                                                  placeholder="Insert text 5000 characters max" id="our_home_description">{!! nl2br(get_setting('our_home_description')) !!}</textarea>
                                  --}}  </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-dark btn-sm float-end">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const hiddenInput = document.getElementById('our_home_description')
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
