@extends('frontend.v2.layout.app')

@section('style')
<style>
    .prospectus-item {
        margin-bottom: 30px;
    }
    .prospectus-pdf, .prospectus-image {
        width: 100%;
        height: 600px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Publications</h2>

    @foreach($prospectuses as $prospectus)
        <div class="prospectus-item">
            @php
                $file = $prospectus->file_path; // assuming this contains just the filename, like "abc.pdf"
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $filePath = asset($file);
            @endphp

            @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                <img src="{{ $filePath }}" alt="Prospectus Image" class="prospectus-image">
            @elseif($extension === 'pdf')
                <embed src="{{ $filePath }}" type="application/pdf" class="prospectus-pdf">
            @else
                <p>Unsupported file type: {{ $extension }}</p>
            @endif
        </div>
    @endforeach
</div>
@endsection
