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
                        <a href="{{ route('admin.news.index') }}" class="btn btn-danger btn-sm float-end">All Category</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form action="{{ route('admin.news.update',$news->id) }}" method="post">
                                            @csrf
                                            @method('put')
                                            <div class="mb-3">
                                                <label class="form-label">Select Category <span class="text-danger">*</span></label>
                                                <select name="category_id" class="form-control" required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ $category->id == $news->category_id ? 'selected' : '' }}>{{ $category->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id ')
                                                <small id="emailHelp" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Post Title<span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" placeholder="Post Title" value="{{ $news->title }}">
                                                @error('title')
                                                <small id="emailHelp" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
    
    
                                            <div class="mb-3">
                                                <label class="form-label">Post Serial<span class="text-danger">*</span></label>
                                                <input type="number" name="serial" class="form-control" placeholder="Post Serial" value="{{ $news->serial }}">
                                                @error('serial')
                                                <small id="emailHelp" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
    
    
                                            <div class="mb-3">
                                                <label class="form-label">Description<span class="text-danger">*</span></label>
                                               
                                                <div id="toolbar-container"></div>
                                                <!-- This container will become the editable. -->
                                                <div class="form-control" id="editor" style="border: 1px solid #ccced1; border-top: 0;">
                                                    {!!  $news->description  !!}
                                                </div>
        
                                                <input type="hidden" name="description" id="description" value="{{ $news->description }}">
            
                                                
                                                @error('description')
                                                <small id="description" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Image<span class="text-danger">*</span> ( Heignt 720 * Width  430 ) </label>
                                                <input type="file" name="image" class="form-control">
                                                @error('image')
                                                <small id="emailHelp" class="form-text text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
    
                                    </div>
    
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    </form>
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