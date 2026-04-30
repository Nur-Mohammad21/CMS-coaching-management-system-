<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        .page{
            width: 21cm;
            height: 29.7cm;
            overflow: hidden;
            box-shadow: 0 0 5px 2px black;
            margin: 20px auto;
            padding: 10px;
        }
    </style>
</head>
<body>
    <section class="container border my-4 rounded">
        <div class="row">
            <div class="col-md-12 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="" style="width: 150px;overflow: hidden;">
                        <img style="width: 100%;height: 100%;" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('frontend/images/ensiner_logo.png'))) }}" alt="Logo">
                    </div>
                    <div class="">
                        <h1 class="fw-bold m-0 p-0">Invoice</h1>
                        <p class="m-0 p-0"><b>Status</b> : Approved to course</p>
                        <p class="m-0 p-0"><b>Date</b> : {{ $key['enrole']->created_at->format("d-M-Y H:s A") }}</p>
                    </div>
                </div>
            </div> 
        </div>
        <div class="row m-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <h6 class="fw-bold">Payment Received From </h6>
                <div class="">
                    <p class="m-0 p-0">{{ $key['user']->name ?? "Student Name" }}</p>
                    <p class="m-0 p-0">{{ $key['user']->phone ?? "Phone Number" }}</p>
                    <p class="m-0 p-0">{{ $key['user']->email ?? "Email Address" }}</p>
                    <p class="m-0 p-0">{{ $key['user']->institute ?? "Institute Name" }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <h6 class="fw-bold">Paid To </h6>
                <div class="">
                    <p class="m-0 p-0">Ensiner Educare</p>
                    <p class="m-0 p-0">Green Road , Faramget , Dhaka , Bangladesh</p>
                    <p class="m-0 p-0"><a href="{{ route('frontend.v2.home') }}"><i class="mdi mdi-web"> </i> {{ route('frontend.v2.home') }}</a></p>
                    <p class="m-0 p-0"><a href="{{ get_setting('fb_url') }}"><i class="mdi mdi-facebook"> </i> {{ get_setting('fb_url') ?? 'https://www.facebook.com' }}</a></p>
                </div>
            </div>
        </div>
        <div class="row mt-5 pt-5">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-hover table-bordered">
                        <thead>
                        <tr>
                            <th>Invoice Id</th>
                            <th>Course Name</th>
                            <th>Payment Id</th>
                            <th>Payment Method</th>
                            <th>Amount</th>
                            <th>Payment At</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{ $key['enrole']->unique_id ?? 'Unique Id'}}</td>
                            <td>{{ $key['course']->title ?? 'Course Name'}}</td>
                            <td>{{ $key['payment']->unique_id ?? 'Unique Id'}}</td>
                            <td>{{ $key['payment']->method ?? "Payment method"}}</td>
                            <td>{{ $key['payment']->amount ?? "Payment method"}}</td>
                            <td>{{ $key['payment']->created_at->format('d-m-y H:s a')}}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-6 mx-auto">
                <p class="p-2 border rounded">{{ $key['enrole']->facebook_group_code ?? "Facebook Group Access Code" }}</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <p>{!! get_setting('invoice_content_one') !!}</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12 text-center">
                <a href="{{$key['course']->courseDetails->fb_private_discussion_group ?? ''}}" class="btn btn-primary" target="_blank">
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
                <p>{!! get_setting('invoice_content_two') !!}</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <p>{!! get_setting('invoice_footer_content') !!}</p>
            </div>
        </div>
    </section>
</body>
</html>
