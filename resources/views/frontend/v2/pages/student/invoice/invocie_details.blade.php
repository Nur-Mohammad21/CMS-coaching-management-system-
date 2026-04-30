@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')
<style>
    
.invoice-detals-mobile{
display: none
}
@media only screen and (max-width: 768px) {
    .invoice-detals-desktop{
display: none
}
.invoice-detals-mobile{
display: block
}
}

@media only screen and (max-width: 800px) {
  .mobileFront {
    font-size: 15px !important;
  }
}
</style>
@endsection
@section('student_content')
    <div class="row">
        <div class="col-md-12 mb-2">
            <div class="d-flex gap-3 float-end">
                <a href="{{ route('student.invoice') }}" class="btn btn-primary btn-sm float-end"> <i class="mdi mdi-arrow-left"></i> Go Back</a>
                <a href="{{ route('student.invoice.print_view',$invoice->id) }}" class="btn btn-primary btn-sm float-end" target="_blank"> <i class="mdi mdi-printer"></i> Download</a>
            </div>
        </div>
        <div class="col-md-12" id="printInvoice">
            <div class="card">
                <div class="card-body">
                   <div class="row mb-5">
                       <div class="col-md-12">
                           <div class="d-flex justify-content-between">
                               <div class="">
                                   <h1>INVOICE</h1>
                                   <h4 class="mobileFront">{{ $invoice->created_at->format("d-M-Y / h:s A") }}</h4>
                               </div>
                               <div class="" >
                                   <div class="mx-auto text-center right-0" style="width: 100px; margin-right: 0px;">
                                       <img style="width: 100%;height: 100%;" src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
                                   </div>
                                   <h4 class="mobileFront text-success text-end">Approved</h4>
                               </div>
                           </div>
                       </div>
                   </div>

                   <div class="row mt-5 invoice-detals-desktop" style="border: 1px solid #000">
                        <div class="col-md-6" style="border-right: 1px solid #000">
                            <div style="padding: 10px">
                                <h4 class="fw-bold">Payment Received From </h4>
                                <div class="">
                                
                                    <p class="m-0 p-0"> <span class="fw-bold"> Name :</span> {{ auth()->user()->name ?? "Student Name" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">Student ID :</span> {{ auth()->user()->unique_id ?? "Student Id" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">Phone : </span>{{ auth()->user()->phone ?? "Phone Number" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">Email : </span>{{ auth()->user()->email ?? "Email Address" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">College :</span> {{ auth()->user()->institute ?? "Institute Name" }}</p>
                                </div>
                            </div>    
                        </div>

                        <div class="col-md-6">
                            <div style="padding: 10px">
                                <h4 class="fw-bold">Paid To </h4>
                                <div class="">
                                    <p class="m-0 p-0">Ensiner Educare</p>
                                    <p class="m-0 p-0">Dhaka , Bangladesh</p>
                                    
                                    <p class="m-0 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web"> </i> {{ route('frontend.v2.home') }}</a></p>

                                    <p class="m-0 p-0"><a href="https://www.facebook.com/ensiner"><i class="mdi mdi-facebook"> </i> {{ get_setting('fb_url') ?? 'https://www.facebook.com/ensiner' }}</a></p>
                                    <p class="m-0 p-0"><a href="https://www.facebook.com/Barun.ORASKA"><i class="mdi mdi-facebook"> </i> https://www.facebook.com/Barun.ORASKA</a></p>
                                </div>
                            </div>    
                        </div>
                    </div>


                    <div class="row mt-5 invoice-detals-mobile" style="border: 1px solid #000">
                        <div class="col-md-6">
                            <div style="padding: 10px">
                                <h6 class="fw-bold">Payment Received From </h6>
                                <div class="">
                                    <p class="m-0 p-0"><span class="fw-bold">Name : </span>{{ auth()->user()->name ?? "Student Name" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">Student ID : </span>{{ auth()->user()->unique_id ?? "Student Id" }}</p>
                                   
                                    <p class="m-0 p-0"><span class="fw-bold">Phone No: </span>{{ auth()->user()->phone ?? "Phone Number" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">Email ID: </span> {{ auth()->user()->email ?? "Email Address" }}</p>
                                    <p class="m-0 p-0"><span class="fw-bold">College Name : </span>{{ auth()->user()->institute ?? "Institute Name" }}</p>


                                    

                                 
                                </div>
                            </div>    
                        </div>

                        <div class="col-md-6">
                            <div style="padding: 10px">
                                <h6 class="fw-bold">Paid To </h6>
                                <div class="">
                                    <p class="m-0 p-0">Ensiner Educare</p>
                                    <p class="m-0 p-0"> Dhaka , Bangladesh</p>
                                    <p class="m-0 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web"> </i> {{ route('frontend.v2.home') }}</a></p>
                                    <p class="m-0 mt-2 p-0"><a href="{{ get_setting('fb_url') }}"><i class="mdi mdi-facebook"> </i> {{ get_setting('fb_url') ?? 'https://www.facebook.com' }}</a></p>


                                    <p class="m-0 mt-2 p-0"><a href="https://www.facebook.com/Barun.ORASKA"><i class="mdi mdi-facebook"> </i> https://www.facebook.com/Barun.ORASKA</a></p>

                                </div>
                            </div>    
                        </div>
                    </div>

                    

                    
                   <div class="row mt-5 pt-5">
                        <div class="col-md-12">
                            {{-- <table class="table">
                                <thead style="background: #999; color: whitesmoke;">
                                    <tr>
                                        <th class="">Course Name</th>
                                        <th>Transition ID</th>
                                        <th>Gateway</th>
                                        <th>Payment At</th>
                                    </tr>
                                </thead>
                                <tbody style="background: #ddd">
                                    <tr>
                                        <td>{{ $invoice->course->title ?? 'Course Name'}}</td>
                                        <td>{{ $invoice->payment->unique_id ?? 'Unique Id'}}</td>
                                        <td>{{ $invoice->payment->method ?? "Payment method"}}</td>
                                        <td>{{ $invoice->payment->created_at->format('d-M-y H:s a')}}</td>
                                    </tr>
                                </tbody>
                            </table> --}}


                            <table class="table table-hover table-striped" style="border: 3px solid black;">
                                <thead>
                                  
                                    <tr style="border: 3px solid black;">
                                        <th> <span class="text-danger"> Course Name : </span>{{ $invoice->course->title ?? 'Course Name'}} </th>
                                       
                                    </tr>
                                    <tr style="border: 3px solid black;">
                                        <th> <span class="text-danger"> Course Expired Date : </span>{{ $invoice->course->title ?? 'Course Name'}} </th>
                                       
                                    </tr>
                                    <tr>
                                        <th>
                                           <span class="text-danger">Payment Gateway:</span> Manual Payment <br>
                                           <span class="text-danger">Payment Number:</span> {{ $invoice->payment->number ?? "Payment Number"}}  <br>
                                           <span class="text-danger">Payment Method:</span> {{ $invoice->payment->method ?? "Payment method"}}  <br>
                                           <span class="text-danger">Transition ID : </span> {{ $invoice->payment->transition_id ?? 'Transition Id'}} <br> 
                                           <span class="text-danger">Payment at : </span> {{ $invoice->payment->created_at->format('d-M-y / h:s a')}}<br> 
                                            <div style="text-align: center;">
                                         
                                        </div>
                                        </th>
                                    </tr>
                                </thead>
                            </table>


                        </div>
                   </div>
                    <div class="row mt-4">
                        <div class="col-md-6 mx-auto">
                            <div class="input-group">
                                <input class="form-control" id="copyFbAccessCode" value="{{ $invoice->facebook_group_code ?? "Facebook Group Access Code" }}" readonly type="text">
                                <button class="btn btn-primary" onclick="copyFbAccessCode()">Copy Access Code</button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p style="text-align: justify !important;">{!! get_setting('invoice_content_one') !!}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="{{$invoice->course->courseDetails->fb_private_discussion_group ?? ''}}" class="btn btn-primary" target="_blank">
                                <i class="mdi mdi-facebook"></i> Join Secret Discussion Group</a>
                                <p class="mt-3">{{$invoice->course->courseDetails->fb_private_discussion_group ?? ''}}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="{{ route('frontend.v2.home') }}" class="btn btn-primary">
                                <i class="mdi mdi-web"></i> Join ensiner Web App </a>
                                <p class="mt-3">{{ url()->current() }}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p style="text-align: justify !important;">{!! get_setting('invoice_content_two') !!}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p style="text-align: justify !important;">{!! get_setting('invoice_footer_content') !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-md-12 d-none" id="printInvoice">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <div class="">
                                    <h1 class="">Invoice</h1>
                                    <h4>{{ $invoice->created_at->format("d-M-Y H:s A") }}</h4>
                                </div>
                                <div class="" >
                                    <div class="mx-auto text-center right-0" style="width: 100px;">
                                        <img style="width: 100%;height: 100%;" src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
                                    </div>
                                    <h3>Status : Approve To Course</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5 pt-5">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Payment Received From </h6>
                            <div class="">
                                <p class="m-0 p-0">{{ auth()->user()->name ?? "Student Name" }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->phone ?? "Phone Number" }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->email ?? "Email Address" }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->institute ?? "Institute Name" }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="fw-bold">Paid To </h6>
                            <div class="">
                                <p class="m-0 p-0">Ensiner Educare</p>
                                <p class="m-0 p-0">Green Road , Dhaka , Bangladesh</p>
                                <p class="m-0 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web"> </i> {{ route('frontend.v2.home') }}</a></p>
                                <p class="m-0 p-0"><a href="{{ get_setting('fb_url') }}"><i class="mdi mdi-facebook"> </i> {{ get_setting('fb_url') ?? 'https://www.facebook.com' }}</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5 pt-5">
                        <div class="col-md-12">
                            <table class="table table-striped table-hover table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Invoice Id</th>
                                    <th>Course Name</th>
                                    <th>Payment Id</th>
                                    <th>Payment Method</th>
                                    <th>Payment At</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ $invoice->unique_id ?? 'Unique Id'}}</td>
                                    <td>{{ $invoice->course->title ?? 'Course Name'}}</td>
                                    <td>{{ $invoice->payment->unique_id ?? 'Unique Id'}}</td>
                                    <td>{{ $invoice->payment->method ?? "Payment method"}}</td>
                                    <td>{{ $invoice->payment->created_at->format('d-m-y H:s a')}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-6 mx-auto">
                            <div class="input-group">
                                <input class="form-control" id="copyFbAccessCode" value="{{ $invoice->facebook_group_code ?? "Facebook Group Access Code" }}" readonly type="text">
                                <button class="btn btn-primary" onclick="copyFbAccessCode()">Copy Access Code</button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p>{!! get_setting('invoice_content_one') !!}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="{{$invoice->course->courseDetails->fb_private_discussion_group ?? ''}}" class="btn btn-primary" target="_blank">
                                <i class="mdi mdi-facebook"></i> Join Our Private Facebook Group</a>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="{{ route('frontend.v2.home') }}" class="btn btn-primary">
                                <i class="mdi mdi-web"></i> Join Our Ensiner Educare </a>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p class="justify-content-center mobile-contene">{!! get_setting('invoice_content_two') !!}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p class="justify-content-center mobile-contene">{!! get_setting('invoice_footer_content') !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media screen and (max-width: 800px) {
  .mobile-contene {
    font-size: 8px !important;
  }
}
    </style>
@endsection
@section('script')
    <script>
        function printDiv(divId) {
            // Clone the content of the specified div
            var content = document.getElementById(divId).cloneNode(true);

            // Create a new window
            var printWindow = window.open('', '_blank');

            // Append the cloned content to the new window
            printWindow.document.body.appendChild(content);

            // Call the window's print function
            printWindow.print();
        }
    </script>

@endsection
