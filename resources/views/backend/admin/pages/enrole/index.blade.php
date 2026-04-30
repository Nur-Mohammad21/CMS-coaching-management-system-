@extends('backend.admin.layouts.app')
@section('title','Enrole List')
@section('content')

<style>
    .text-full {
    word-wrap: break-word; /* Break words when they are too long */
    word-break: break-word; /* For older browser support */
    white-space: normal;    /* Allow text to wrap to the next line */
}
</style>
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <form class="d-flex">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-light" value="{{ date('Y-m-d') }}">
                            <span class="input-group-text bg-primary border-primary text-white">
                                <i class="mdi mdi-calendar-range font-13"></i>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                {{-- <div class="card-header">
                        <h4 class="header-title d-inline">Enrole List <span class="badge badge-success-lighten">{{$enrols->count()}}</span></h4>
                <h3 class="header-title text-center flex-grow-1">saffffffffffffffffffff</h3>
                <a href="{{ route('admin.recycle.bin') }}" class="btn btn-primary float-md-end">Recycle Bin</a> &nbsp;&nbsp;
                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger float-end">Go Back</a> &nbsp;&nbsp;
            </div> --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title d-inline">
                    Enrole List <span class="badge badge-success-lighten">{{$enrols->count()}}</span>
                </h4>
                <h2 class="header-title text-center flex-grow-1 text-primary" style="font-size: 25px;">Student's Enrole Request</h2>
                <div>
                    <a href="{{ route('admin.recycle.bin') }}" class="btn btn-primary">Recycle Bin</a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-danger">Go Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane show active" id="buttons-table-preview">
                        <table id="dataTableBtn" class="table table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>User Photo</th>
                                    <th>User Info</th>
                                    <th>Payment Info</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrols as $key => $enrole)

                             
                              
                                @if($enrole)

                                @php
                                $paymentDetails = App\Models\Payment::where('user_id',$enrole->user->id)->where('course_id',$enrole->course_id)->first();
                                @endphp

                                @endif
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="" style="width: 60%; height: auto; margin: auto;">
                                            <img src="{{ isset($enrole->user->image) ? asset($enrole->user->image) : defaultUserImage() }}" alt="{{ $enrole->user->name ?? '' }}" class="img-fluid">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <p><span class="fw-bold">Name : </span> <a href="{{ route('admin.user.show',$enrole->user->id ?? '') }}">{{$enrole->user->name ?? '' }}</a></p>
                                            <p><span class="fw-bold">Phone : </span> {{ $enrole->user->phone ?? ''  }}</p>
                                            <p><span class="fw-bold">Email : </span> {{ $enrole->user->email ?? ''  }}</p>
                                            <p><span class="fw-bold">Payment Id : </span> <a href="">{{ $enrole->payment->unique_id ?? ''  }}</a></p>
                                            <p>
                                                <span class="fw-bold">Course : </span>
                                                {{-- <a href="{{ route('frontend.v2.details',$enrole->course->slug ?? '') }}" target="_blank">{{ Str::limit($enrole?->course?->title,30) ?? ''  }}</a> --}}
                                                <a href="{{ route('frontend.v2.details', $enrole->course->slug ?? '') }}" 
                                                    target="_blank" 
                                                    class="text-full">
                                                    {{ $enrole?->course?->title ?? '' }}
                                                 </a>
                                                 
                                                {{-- <a href="{{ route('frontend.v2.details',$enrole->course->slug ?? '') }}" style=" white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" target="_blank">{{ $enrole?->course?->title ?? ''  }}</a> --}}
                                            </p>
                                            <p><span class="fw-bold">Enrole Status : </span>
                                                <span class="badge badge-outline-dark text-uppercase">{{ $enrole->status }}</span>
                                            </p>
                                            <p><span class="fw-bold">Course Fee : </span>
                                                <span class="text-uppercase">{{ $enrole->course->full_course_fee }}</span>
                                            </p>
                                            <p><span class="fw-bold">Is use Coupon : </span>
                                                @if( $paymentDetails->coupon)
                                                <span class="text-uppercase">Yes</span>
                                                @else
                                                <span class="text-uppercase">No</span>
                                                @endif
                                            </p>
                                            <p><span class="fw-bold">Coupon Offer : </span>
                                                <span class="text-uppercase">{{ $paymentDetails->offer }}</span>
                                            </p>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <p><span class="fw-bold">Method : </span><span class="text-uppercase">{{ $enrole->payment->method }}</span></p>
                                            
                                            <p><span class="fw-bold">Payment Number : </span>{{ $enrole->payment->number ?? ''  }}</p>
                                            <p><span class="fw-bold">TrX ID : </span>{{ $enrole->payment->transition_id ?? ''  }}</p>
                                            <p><span class="fw-bold">Date : </span>{{ $enrole->payment->date ?? ''  }}</p>
                                            <p><span class="fw-bold">Coupon Code : </span>{{ $paymentDetails->coupon ?? ''  }}</p>
                                            <p><span class="fw-bold">Discount : </span>{{ $paymentDetails->discount ?? ''  }}</p>
                                            <p><span class="fw-bold">Price After Discount : </span>{{ $paymentDetails->amount ?? ''  }}</p>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ $enrole->status == 'approve' ? 'javascript:void(0)' : route('admin.enrole-approve',$enrole->id ?? '') }}" desiabled class="btn btn-success approve" data-id="{{ $enrole->id }}">Approve</a>
                                        <a href="{{ $enrole->status == 'approve' ? 'javascript:void(0)' : route('admin.enrole-decline',$enrole->id ?? '') }}" class="btn btn-danger decline" data-id="{{ $enrole->id }}">Decline</a>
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
</div>
</div>
@endsection


@section('script')
<script>
    $('.approve').on('click', (e) => {
        console.log($(this).data('id'));
    });

</script>
@endsection
