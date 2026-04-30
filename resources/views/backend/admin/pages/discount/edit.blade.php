@extends('backend.admin.layouts.app')
@section('title','Dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                        <h5>Course : {{ $course->title ?? '' }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <form action="{{ route('admin.discount.update',$discount->id) }}" method="post" class="card border shadow">
                    @csrf
                    @method('PUT')
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 position-relative">
                            <label class="form-label">Title</label>
                            @include('backend.admin.components.form_element.input',['type'=>'text','name'=>'title','Placeholder'=>'Discount Card Title','value'=>$discount->title])
                        </div>
                        <div class="mb-3 position-relative">
                            <label class="form-label">Discount</label>
                            @include('backend.admin.components.form_element.input',['type'=>'number','name'=>'discount','Placeholder'=>'Discount ( TK )','value'=>$discount->discount])
                        </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label">Usage Limit</label>
                            @include('backend.admin.components.form_element.input',['type'=>'number','name'=>'usage_limit','Placeholder'=>'Discount ( TK )','value'=>$discount->usage_limit])
                        </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label">Cupon Code</label>
                            @include('backend.admin.components.form_element.input',['type'=>'text','name'=>'code','Placeholder'=>'Discount ( TK )' ,'value'=>$discount->code])
                        </div>
                        <div class="mb-3 position-relative">
                            <label class="form-label">Discount Validity </label>
                            @include('backend.admin.components.form_element.input',['type'=>'date','name'=>'discount_validity','Placeholder'=>'Discount ( TK )','value'=>$discount->discount_validity])
                        </div>


                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-dark float-end btn-lg">Update Discount</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
