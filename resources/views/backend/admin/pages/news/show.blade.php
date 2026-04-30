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
        <div class="col-12 mx-auto">
            <div class="card border shadow">
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline">{{ $title }}</h3>
                    <a href="" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                </div>
                <div class="card-body col-md-12 mx-auto">
                   <div class="card border shadow">
                       <div class="card-header bg-dark text-white">
                        <h1>{{ $news->title }} </h1>
                       </div>
                       
                       <p style="text-align: justify !important; padding: 5px !important; margin-left: 5px;">  {!! $news->description !!} </p>

                       
                           
                        <img src="{{ asset($news->image) }}" class="img-fluid" alt="">
                       
                   </div>

                  
                </div>
            </div>
        </div>1
    </div>
</div>

@endsection