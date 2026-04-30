@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                        <h5>Course : {{ $freeClass->title  ?? '' }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <form action="{{ route('admin.freeclass.update',$freeClass->id) }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    @method('PUT')
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ route('admin.freeclass.index') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <button type="submit" class="btn btn-success btn-sm d-inline-block float-end" style="margin-right: 10px;">
                            <i class="mdi mdi-content-save"></i> Update Video
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered border border-dark">
                                <tr>
                                    <th>Serial</th>
                                    <th>Name</th>
                                </tr>
                                <tbody id="myTable">
                                <tr>
                                    <td>
                                        @include('backend.admin.components.form_element.input',['type'=>'number','name'=>'serial','placeholder'=>'Serial Number','value'=>$freeClass->serial ?? ''])
                                    </td>
                                    <td>
                                        @include('backend.admin.components.form_element.input',['type'=>'text','name'=>'name','placeholder'=>'Chapter Name','value'=>$freeClass->name ?? ''])
                                    </td>
                                </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
