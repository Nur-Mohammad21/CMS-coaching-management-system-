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
                        
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        @can('Discount.Create')
                            <a href="{{ route('admin.coupon.create') }}" class="btn btn-success btn-sm float-end" style="margin-right: 20px;"><i class="mdi mdi-plus"></i>Create Coupon</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Discount</th>
                                <th>Usage Limit</th>
                                <th>Total User Use</th>
                                <th>Discount Validity</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($coupons as $discount)
                                <tr>
                                    <th>{{$loop->iteration }}</th>
                                    <th>
                                        <div class="fw-bold text-danger text-center">{{ $discount->code }}</div>
                                    </th>
                                    <th>{{ $discount->title ?? '' }}</th>
                                    <td>{{ $discount->discount ?? '' }}</td>
                                    <td>{{ $discount->usage_limit ?? '' }}</td>
                                    <td>{{ App\Models\Payment::where('coupon_id',$discount->id)->count() }}</td>
                                    <td>{{ \Carbon\Carbon::parse($discount->discount_validity)->format('d-M-Y') }}</td>
                                    <td>
                                      @if(Auth::user()->type == 'super_admin')
                                            <a href="{{ route('admin.coupon.edit',$discount->id) }}" class="btn btn-dark btn-sm"><i class="mdi mdi-book-edit"></i>Edit</a>
                                            <a href="Javascript:void(0);" onclick="deleteData({{ $discount->id }})" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can"></i>Delete</a>
                                            <form action="{{ route('admin.coupon.destroy',$discount->id) }}" id="delete-form-{{$discount->id}}" method="post">@csrf @method('DELETE')</form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
