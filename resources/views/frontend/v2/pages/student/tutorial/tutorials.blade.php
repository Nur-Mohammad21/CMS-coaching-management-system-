@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('student_content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div style="margin-left: 7px; text-align: center;">
                <h3 class="text-primary p-2 text-uppercase">{{ $title ?? "" }}</h3>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    @foreach($tutorials as $tutorial)
                    {{-- <div class="col-md-12 mb-2">
                                <div class="card border border-dark">
                                    <div class="img-fluid">
                                        <iframe class="w-100 h-100" {!! $tutorial->video ?? "" !!} allowfullscreen></iframe>
                                    </div>
                                    <div class="card-body">
                                        <h4>{!! $tutorial->title ?? "" !!}</h4>
                                    </div>
                                </div>
                            </div> --}}
                    <div class="col-md-12 {{ $loop->first ? '' : 'mt-5' }}">
                        <div class="card border border-dark">
                            <div class="video-wrapper">
                                <iframe style="height: 155 !important;" class="w-100" {!! $tutorial->video ?? "" !!} allowfullscreen></iframe>
                            </div>
                            <div class="card-body">
                                <h4 style="padding-left: 7px; padding-right: 7px; text-align: justify; padding-top: 3px; !important;">{!! $tutorial->title ?? "" !!}</h4>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .video-wrapper {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        /* 16:9 aspect ratio (height/width = 9/16 = 0.5625) */
    }

    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .card-header{
        padding: 5px !important;
    }
   
    .card-body { 
        padding: 4px !important;
    }

</style>
@endsection
