@extends('frontend.v2.layout.app')
@section('title', 'Category Course')
@section('content')
    <style>
        /* Ensure the iframe is responsive */
        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            max-width: 100%;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        @media screen and (min-width: 780px) {
            .desktopmargin {
                padding-left: 20px !important;
            }
        }
    </style>
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4"> Free Class Videos</h1>
                        <p class="mb-0 text-white lead"> {{ $freeClass->name }} </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-7 desktopmargin">
        <div class="row mb-6">
            @foreach ($freeClass->video as $tutorial)
                <div class="col-lg-6 col-md-6 col-12 mb-3">
                    <!-- Card -->
                    <div class="card h-100">
                        <div class="text-center py-2 px-2">
                            <h4 class="text-dark">{{ $tutorial->title }}</h4>
                        </div>
                        <div class="video-container">
                            <iframe {!! $tutorial->link ?? '' !!} allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

@endsection
