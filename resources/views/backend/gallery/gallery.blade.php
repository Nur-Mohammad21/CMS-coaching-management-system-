@extends('backend.admin.layouts.app')
@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('gallery.store') }}" method="post" enctype="multipart/form-data" class="card border shadow">
                @csrf
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline">{{ $title }}</h3>
                    <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end">
                        <i class="mdi mdi-arrow-left"></i> Go Back
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" id="mediaType" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="image">Image</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="imageUpload" style="display: none;">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="row" id="videoUpload" style="display: none;">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Video</label>
                                <input type="file" name="video" class="form-control" accept="video/*">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                        <i class="mdi mdi-content-save"></i> Save
                    </button>
                </div>
            </form>

        </div>
    </div>


    <!-- Gallery List -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow border">
                <div class="card-header bg-dark text-white">
                    <h4>Gallery List</h4>
                </div>
                <div class="card-body">
                    <div class="row">
    @forelse($galleries as $gallery)
        <div class="col-md-3">
            <div class="card mb-3">
                @if($gallery->type === 'image')
                    <img src="{{ asset($gallery->image_path) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height:200px; object-fit:cover;">
                @elseif($gallery->type === 'video')
                    <video class="card-img-top" style="height:200px; object-fit:cover;" controls>
                        <source src="{{ asset($gallery->image_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $gallery->title }}</h5>
                    <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this gallery?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p>No gallery items found.</p>
        </div>
    @endforelse
</div>

                </div>
            </div>
        </div>
    </div>
</div>



<!-- Image/Video toggle script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mediaType = document.getElementById('mediaType');
        const imageUpload = document.getElementById('imageUpload');
        const videoUpload = document.getElementById('videoUpload');

        mediaType.addEventListener('change', function () {
            if (this.value === 'image') {
                imageUpload.style.display = 'flex';
                videoUpload.style.display = 'none';
            } else if (this.value === 'video') {
                videoUpload.style.display = 'flex';
                imageUpload.style.display = 'none';
            } else {
                imageUpload.style.display = 'none';
                videoUpload.style.display = 'none';
            }
        });
    });
</script>
@endsection
