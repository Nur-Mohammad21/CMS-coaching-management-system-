@extends('frontend.v2.pages.student.layout.student_layout')
@section('student_content')
    <div class="card">
        <div class="card-header">
            <h4 class="justify-content-center" style="text-align: justify !important; width: 100%; margin: auto !important;">{{ $pdf->title ?? '' }}</h4>
            <div class="text-center">
            <a href="{{ route('student.pdf',$pdf->type) }}" class="btn btn-primary btn-sm float-end">Go Back</a>
            </div>
        </div>
        <div class="card-body justify-content-center" style="text-align: center; width: 100%; margin: auto !important;">
            {{-- <embed
                src="{{ asset($pdf->pdf ?? '') }}#toolbar=0&navpanes=0&scrollbar=0"
                style="text-align: center; height: 650px; width: 100%; margin: auto !important;" /> --}}
            {{-- <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; height: auto;">
                <embed 
                    src="{{ asset($pdf->pdf ?? '') }}#toolbar=0&navpanes=0&scrollbar=0" 
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" 
                />
            </div> --}}
              <iframe src="{{ asset($pdf->pdf ?? '') }}" style="text-align: center; height: 650px; width: 100%; margin: auto !important;" frameborder="0"></iframe>
        </div>
    </div>
@endsection

