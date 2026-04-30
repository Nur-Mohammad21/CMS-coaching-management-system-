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
                        <h3 class="header-title d-inline">All Tutorial <span class="badge badge-success-lighten">{{$tutorials->count()}}</span></h3>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @can('Tutorial')
                            <a href="{{ route('admin.tutorial.create') }}" class="btn btn-success btn-sm float-end" style="margin-right: 20px;"><i class="mdi mdi-plus"></i>Add Tutorial</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($tutorials as $tutorial)
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100">
                                        <div class="video-wrapper">
                                            <iframe class="w-100 h-100" {!! $tutorial->video ?? "" !!} allowfullscreen></iframe>
                                        </div>
                                        <div class="card-body">
                                            <p>{!! $tutorial->title ?? "" !!}</p>
                                        </div>
                                        <div class="card-footer">
                                            <a href="{{ route('admin.tutorial.edit',$tutorial->id) }}" class="btn btn-sm btn-primary"><i class="mdi mdi-book-edit"></i></a>
                                            <a href="" onclick="deleteData({{ $tutorial->id }})" class="btn btn-sm btn-danger"><i class="mdi mdi-trash-can"></i></a>
                                            <form action="{{ route('admin.tutorial.destroy',$tutorial->id) }}" id="delete-form-{{$tutorial->id}}" method="post" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <p class="float-end text-primary" style="margin-left: 100px;"> Serial : {{ $tutorial->serial }}</p>
                                        </div>
                                        
                                    </div>
                                </div>
                                {{-- <div class="col-md-12 {{ $loop->first ? '' : 'mt-5' }}">
                                    <div class="card border border-dark">
                                        <div class="video-wrapper">
                                            <iframe style="height: 155 !important;" class="w-100" {!! $tutorial->video ?? "" !!} allowfullscreen></iframe>
                                        </div>
                                        <div class="card-body">
                                            <h4 style="padding-left: 7px; padding-right: 7px; text-align: justify; padding-top: 3px; !important;">{!! $tutorial->title ?? "" !!}</h4>
                                        </div>
                                    </div>
                                </div> --}}
                            @endforeach
                        </div>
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
        height: auto !important;
    }

</style>
@endsection
