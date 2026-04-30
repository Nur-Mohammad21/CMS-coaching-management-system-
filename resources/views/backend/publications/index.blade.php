@extends('backend.admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Upload Prospectus (PDF/Image)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.publications.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="mb-3">
            <input type="text" name="name" class="form-control" >
        </div>
        <div class="mb-3">
            <input type="file" name="file_path" class="form-control" required>
            @error('file') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <h4>Uploaded Files</h4>
    <ul class="list-group">
    @foreach($prospectuses as $item)
        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center gap-3">
                @php
                    $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                @endphp

                @if ($isImage)
                    <img src="{{ asset($item->file_path) }}" alt="Image" style="width: 50px; height: auto;">
                @else
                    <img src="https://techterms.com/img/lg/pdf_109.png" alt="PDF" style="width: 50px; height: auto;">
                @endif

                <a href="{{ asset($item->file_path) }}" target="_blank">
                    {{ $item->name ?? 'View File' }}
                </a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-muted">{{ $item->created_at->format('d M Y, h:i A') }}</span>

                <form action="{{ route('admin.publications.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this file?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </li>
    @endforeach
</ul>


</div>
@endsection
