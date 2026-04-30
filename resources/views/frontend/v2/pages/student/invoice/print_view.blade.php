<!DOCTYPE html>
<html>

<head>

    <title>Invoice</title>

    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/ensiner_logo.png') }}">

    <link rel="stylesheet" href="{{ asset('/') }}frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <!-- Libs CSS -->
    <link href="{{ asset('/') }}frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/fonts/font-awesome/all.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="{{ asset('/') }}frontend/libs/tiny-slider/dist/tiny-slider.css" rel="stylesheet">



    <style>
        .invoice-detals-mobile {
            display: none
        }

        @media only screen and (max-width: 768px) {
            .invoice-detals-desktop {
                display: none
            }

            .invoice-detals-mobile {
                display: block
            }
        }

        @media only screen and (max-width: 800px) {
            .mobileFront {
                font-size: 15px !important;
            }
        }



        @font-face {
            font-family: 'Cerebri Sans',
                url('storage/fonts/Poppins-Regular.ttf');
            font-weight: 400;
            font-style: normal;
        }

        @font-face {
            font-family: 'Cerebri Sans',
                url('storage/fonts/Poppins-Medium.ttf');
            font-weight: 500;
            font-style: normal;
        }

        @font-face {
            font-family: 'Cerebri Sans',
                url('storage/fonts/Poppins-SemiBold.ttf');
            font-weight: 600;
            font-style: normal;
        }

        .invoice_heading {
            border-bottom: 1px solid black;
            padding: 20px;
            text-transform: capitalize;
        }

        body {
            font-family: "Poppins", sans-serif;
        }

        .invoice_logo {
            width: 33.33%;
            float: left;
            text-align: left;
        }

        .invoice_no {
            text-align: right;
            color: #415094;
        }

        .invoice_info {
            padding: 20px;
            width: 100%;
            text-transform: capitalize;
        }

        .t-100 {
            min-height: 100px;
        }

        .billing_info {
            margin-top: 115px;
        }

        table {
            text-align: left;
            font-family: "Poppins", sans-serif;
        }

        td,
        th {
            color: #828bb2;
            font-size: 13px;
            font-weight: 400;
            font-family: "Poppins", sans-serif;
        }

        th {
            font-weight: 600;
            font-family: "Poppins", sans-serif;
        }

        li {
            list-style-type: none;
            text-align: right;
        }

        .sale_note {
            width: 45%;
            float: left;
            text-align: left;
        }

        .notes {
            color: #415094;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .note_details {
            font-size: 12px;
            font-weight: 600;
            color: #828BB2 !important;
        }

        .margin_120 {
            margin-top: 120px;
            font-size: 12px;
        }

        .margin_12 {
            margin-bottom: 120px;
            font-size: 12px;
        }

        .invoice_footer {
            /* position: absolute;
            left: 0;
            bottom: 180px; */
            width: 100%;
        }

        .invoice_info_footer {
            padding: 0px;
            width: 100%;
            left: 0;
            text-transform: capitalize;
            position: inherit;
        }

        p {
            font-size: 18px;
            color: #454545;
            line-height: 16px;
        }

        /* .extra_div {
            height:500px;
        } */
        .a4_width {
            max-width: 210mm;
            margin: auto;
        }

        .nowrap {
            white-space: nowrap;
        }

        .hpb-1 {
            padding-bottom: 5px;
        }

        .dashed-underline {
            display: block;
            border-bottom: 1px dashed #000;
            margin: 5px 0;
            width: 100%;
        }

        html {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .invoice_info {
            padding: 20px;
            width: 100%;
            flex: 1 0 auto;
            text-transform: capitalize;
        }

        .flex_auto_div {
            padding: 20px;
            display: flex;
            width: 100%;
            flex: 1 0 auto;
            text-transform: capitalize;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;

        }

        .float-left {
            float: left;
        }
    </style>
</head>

<body>
    <div class="row">

        <div class="col-md-12" id="printInvoice">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <div class="">
                                    <h1 class="">Invoice</h1>
                                    <h4>{{ $invoice->created_at->format('d-M-Y H:s A') }}</h4>
                                </div>
                                <div class="">
                                    <div class="mx-auto text-center right-0" style="width: 100px;">
                                        <img style="width: 100%;height: 100%;"
                                            src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
                                    </div>
                                    <h3 class="text-end">Approved</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row  mt-5 pt-5 ">
                        <div class="col-6" style="border: 2px solid black;">
                            <h4 class="fw-bold">Payment Received From </h4>

                            <p class="m-3 p-0"> <span class="fw-bold"> Name :</span>
                                {{ auth()->user()->name ?? 'Student Name' }}</p>
                            <p class="m-3 p-0"><span class="fw-bold">Student ID :</span>
                                {{ auth()->user()->unique_id ?? 'Student Id' }}</p>
                            <p class="m-3 p-0"><span class="fw-bold">Phone :
                                </span>{{ auth()->user()->phone ?? 'Phone Number' }}</p>
                            <p class="m-3 p-0"><span class="fw-bold">Email :
                                </span>{{ auth()->user()->email ?? 'Email Address' }}</p>
                            <p class="m-3 p-0"><span class="fw-bold">College :</span>
                                {{ auth()->user()->institute ?? 'Institute Name' }}</p>
                            {{--                             
                                <p class="m-3 p-0">{{ auth()->user()->name ?? "Student Name" }}</p>
                                <p class="m-3 p-0">{{ auth()->user()->phone ?? "Phone Number" }}</p>
                                <p class="m-3 p-0">{{ auth()->user()->email ?? "Email Address" }}</p>
                                <p class="m-3 p-0">{{ auth()->user()->institute ?? "Institute Name" }}</p> --}}
                        </div> 
                        <div class="col-6" style="text-align: left; border: 2px solid black;">
                            <h4 class="fw-bold">Paid To </h4>
                            <p class="m-3 p-0">Ensiner Educare</p>
                            <p class="m-3 p-0"> Dhaka , Bangladesh</p>
                            <p class="m-3 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web"> </i>
                                    {{ route('frontend.v2.home') }}</a></p>
                            <p class="m-3 p-0"><a href="https://www.facebook.com/ensiner"><i
                                        class="mdi mdi-facebook"> </i>
                                    {{ get_setting('fb_url') ?? 'https://www.facebook.com/ensiner' }}</a>
                            </p>
                            <p class="m-3 p-0"><a href="https://www.facebook.com/Barun.ORASKA"><i
                                        class="mdi mdi-facebook"> </i>
                                    {{  'https://www.facebook.com/Barun.ORASKA' }}</a></p>
                        </div>
                    </div>
                    <div class="row mt-5 pt-5">
                        <div class="col-md-12">
                            <table class="table table-hover table-striped" style="border: 3px solid black;">
                                <thead>
                                  
                                    <tr style="border: 3px solid black;">
                                        <th> <span class="text-danger" style="font-size: 18px !important;"> Course Name : </span> <p style="font-size: 18px !important;">{{ $invoice->course->title ?? 'Course Name'}} </p></th>
                                       
                                    </tr>
                                    <tr>
                                        <th>
                                           <span class="text-danger" style="font-size: 18px !important;">Payment Gateway:</span><span style="font-size: 18px !important;"> Manual Payment </span> <br>
                                           <span class="text-danger" style="font-size: 18px !important;">Payment Number:</span><span style="font-size: 18px !important;"> {{ $invoice->payment->number ?? "Payment Number"}} </span> <br>
                                           <span class="text-danger" style="font-size: 18px !important;">Payment Method:</span><span style="font-size: 18px !important;"> {{ $invoice->payment->method ?? "Payment method"}} </span> <br>
                                           <span class="text-danger" style="font-size: 18px !important;">Transition ID : </span><span style="font-size: 18px !important;"> {{ $invoice->payment->transition_id ?? 'Transition Id'}}</span> <br> 
                                           <span class="text-danger" style="font-size: 18px !important;">Payment at : </span><span style="font-size: 18px !important;"> {{ $invoice->payment->created_at->format('d-M-y / h:s a')}}</span><br> 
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
                                <input class="form-control" id="copyFbAccessCode"
                                    value="{{ $invoice->facebook_group_code ?? 'Facebook Group Access Code' }}"
                                    readonly type="text">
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
                            <a href="{{ $invoice->course->courseDetails->fb_private_discussion_group ?? '' }}"
                                class="btn btn-primary" target="_blank">
                                <i class="mdi mdi-facebook"></i> Join Secret Discussion Group</a>
                                <p class="mt-2">{{$invoice->course->courseDetails->fb_private_discussion_group ?? ''}}</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <a href="{{ route('frontend.v2.home') }}" class="btn btn-primary">
                                <i class="mdi mdi-web"></i>Join Ensiner Web App  </a>
                                <p class="mt-2">{{ url()->current() }}</p>
                        </div>
                    </div>




                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p style="line-height: 1.6;">{!! get_setting('invoice_content_two') !!}</p>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 110px;;">
                        <div class="col-md-12">
                            <p style="line-height: 1.6;">{!! get_setting('invoice_footer_content') !!}</p>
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
                                    <h4>{{ $invoice->created_at->format('d-M-Y H:s A') }}</h4>
                                </div>
                                <div class="">
                                    <div class="mx-auto text-center right-0" style="width: 100px;">
                                        <img style="width: 100%;height: 100%;"
                                            src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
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
                                <p class="m-0 p-0">{{ auth()->user()->name ?? 'Student Name' }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->phone ?? 'Phone Number' }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->email ?? 'Email Address' }}</p>
                                <p class="m-0 p-0">{{ auth()->user()->institute ?? 'Institute Name' }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="fw-bold">Paid To </h6>
                            <div class="">
                                <p class="m-0 p-0">Ensiner Educare</p>
                                <p class="m-0 p-0">Green Road , Faramget , Dhaka , Bangladesh</p>
                                <p class="m-0 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web">
                                        </i> {{ route('frontend.v2.home') }}</a></p>
                                <p class="m-0 p-0"><a href="{{ get_setting('fb_url') }}"><i class="mdi mdi-facebook">
                                        </i> {{ get_setting('fb_url') ?? 'https://www.facebook.com' }}</a></p>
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
                                        <td>{{ $invoice->unique_id ?? 'Unique Id' }}</td>
                                        <td>{{ $invoice->course->title ?? 'Course Name' }}</td>
                                        <td>{{ $invoice->payment->unique_id ?? 'Unique Id' }}</td>
                                        <td>{{ $invoice->payment->method ?? 'Payment method' }}</td>
                                        <td>{{ $invoice->payment->created_at->format('d-m-y H:s a') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-6 mx-auto">
                            <div class="input-group">
                                <input class="form-control" id="copyFbAccessCode"
                                    value="{{ $invoice->facebook_group_code ?? 'Facebook Group Access Code' }}"
                                    readonly type="text">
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
                            <a href="{{ $invoice->course->courseDetails->fb_private_discussion_group ?? '' }}"
                                class="btn btn-primary" target="_blank">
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

    <script src="{{ asset('/') }}frontend/libs/jquery/dist/jquery.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            window.print();
        });
    </script>
</body>

</html>
