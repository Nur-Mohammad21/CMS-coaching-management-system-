@extends('frontend.v2.layout.app')
@section('content')
<style>
    .card-body-payment {
        padding: 10px;
    }
</style>
<!-- Page header -->
<section class="py-lg-6 py-4 bg-primary">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div>
                    <h1 class="text-white display-4 mb-0 text-center">কোর্সটিতে এনরোল করো </h1>
                    <p class="text-center text-white ml-2">{{ $course->title ?? 'Course Title' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Content -->
<section class="py-1">
    <div class="container">
        <div class="row">
            <form action="{{ route('frontend.v2.payment-proceed') }}" method="post" enctype="multipart/form-data" class="col-xl-9 col-lg-9 col-md-12 col-12 order-2 order-lg-1">
                @csrf
                <input type="hidden" name="course_id" value="{{ $course->id }}">

                <div id="payblePrice">

                </div>
                <div class="card rounded-3">
                    <!-- Card header -->
                    <div class="card-header border-bottom-0 p-0">
                        <div>
                            <!-- Nav -->
                            <ul class="nav nav-lb-tab" id="tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="table-tab" data-bs-toggle="pill" href="#table" role="tab" aria-controls="table" aria-selected="true">Manual Payment</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="description-tab" data-bs-toggle="pill" href="#description" role="tab" aria-controls="description" aria-selected="false">Pay With SSLcommerz</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body" style="padding: 5px !important; text-align: justify !important;">
                        <div class="tab-content" id="tabContent">
                            <div class="tab-pane fade show active" id="table" role="tabpanel" aria-labelledby="table-tab">
                                <!-- Card -->
                                <div class="accordion" id="courseAccordion">
                                    <div class="card">
                                        <!-- Card header -->
                                        <div class="card-header p-0">
                                            <h4 class="mb-0" style="margin-left: 10px !important;">Payment Details</h4>
                                            <div class="fw-bold" style="font-size: 15px; padding: 7px;">{!! get_setting('manual_payment') !!}</div>
                                        </div>
                                        <!-- Card body -->
                                        <div class="card-body" style="padding: 1.5px !important;">
                                            <!-- Form -->
                                            <div class="row gx-3">
                                                <!-- First name  -->
                                                <div class="mb-3 col-12 col-md-6 mt-2">
                                                    <label class="form-label" for="">Payment Method bKash/Nagad/Rocket (কিভাবে পেমেন্ট করেছেন বিকাশ/নগদ/রকেট)<span class="text-danger fw-bold">*</span></label>
                                                    <select name="method" class="form-control" id="" required>
                                                        <option value="bKash" class="text-dark">bKash</option>
                                                        <option value="Nagad" class="text-dark">Nagad</option>
                                                        <option value="Rocket" class="text-dark">Rocket</option>
                                                    </select>
                                                </div>
                                                <!-- Payment Sended Number  -->
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="number">From which number you paid (কোন নাম্বার হতে কোর্স ফি দিয়েছেন লিখবেন) <span class="text-danger fw-bold">*</span></label>
                                                    <input type="text" id="number" name="number" value="{{ old('number') }}" class="text-dark form-control @error('number') is-invalid @enderror" placeholder="017 ** *** ***" required>
                                                    {{-- <input type="hidden" name="course_id" value="{{ $course->id }}">--}}
                                                    @error('number')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <!-- Payment Transition Id  -->
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="transition_id">Payment Transition ID (পেমেন্ট এর ট্রানজেকশন আইডি লিখবেন) <span class="text-danger fw-bold">*</span></label>
                                                    <input type="text" id="transition_id" name="transition_id" value="{{ old('transition_id') }}" class="text-dark form-control @error('transition_id') is-invalid @enderror" placeholder="Ru5V********" required>
                                                    @error('transition_id')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <!-- Payment Date And time  -->
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="date">Date and Time of Payment (পেমেন্ট এর তারিখ ও সময় লিখবেন)</label>
                                                    <input type="datetime-local" id="date" name="date" value="{{ old('date') }}" class="form-control @error('date') is-invalid @enderror">
                                                    @error('date')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="name">Your Name (আপনার নাম)<span class="text-danger fw-bold">*</span></label>
                                                    <input type="text" id="name" name="name" value="" class="form-control " placeholder="Your Full Name" required="">
                                                </div>
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="phone">Contact No (আপনার ফোন নাম্বার)</label>
                                                    <input type="text" id="phone" name="phone" value="" class="form-control" placeholder="01* ** *** ***" required>
                                                 </div>
                                                <div class="mb-3 col-12 col-md-6">
                                                    <label class="form-label" for="email">Email Address (Please Input A Valid Email
                                                        ID)<span class="text-danger fw-bold">*</span></label>
                                                    <input type="email" id="email" name="email" value="" class="form-control " placeholder="example@gmail.com" required="" data-gtm-form-interact-field-id="0">
                                                    <div class="emailValidation">
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-12 col-md-6" id="passwordHide">
                                                    <label class="form-label" for="password">Create Password<span class="text-danger fw-bold">*</span></label>
                                                    <input type="text" id="password" name="password" value="" class="form-control " placeholder="Create Your User Password" data-gtm-form-interact-field-id="1">
                                                </div>
                                                <div id="payblePrice">
                                                    <input type="hidden" name="payableAmount" value="{{ $course->full_course_fee }}">

                                                </div>
                                                <button id="disableEnableBtn" class="btn btn-lg btn-success">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
                                <!-- Description -->
                                <div class="mb-4">
                                    <h3 class="mb-2 text-dark">Coming Soon.........</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form method="post" class="col-md-3 col-12 order-1 order-lg-2">
                @csrf
                <div class="card  mb-4 card-hover">

                    <!-- Card Body -->
                    <div class="card-body-payment">

                        <!-- List -->
                        {{-- <ul class="mb-3 list-inline">--}}
                        {{-- <li class="list-inline-item"><i--}}
                        {{-- class="mdi mdi-clock-time-four-outline text-muted me-1"></i>{{ $course?->courseDetails?->total_class_hours ?? '' }} Hours </li>--}}
                        {{-- <li class="list-inline-item text-sVOYAGEess">--}}
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="" style="width: 16px;">--}}
                        {{-- <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />--}}
                        {{-- </svg> Running--}}
                        {{-- </li>--}}
                        {{-- </ul>--}}
                        <!-- Price -->

                        <div class="">
                            <div class="input-group mb-3">
                                <input type="text" id="couponCode" required name="coupon" class="form-control" placeholder="Coupon Code ?">
                                <input type="hidden" name="course_id" value="{{ $course->id }}" class="form-control">
                                <a type="submit" class="input-group-text" id="basic-addon2">Apply</a>
                            </div>
                        </div>
                        <div id="showCouponInfo">
                        </div>

                        <div class="lh-1 mt-3">
                            <div id="showCouponData" style="padding-left: 15px; ">
                                <h4>Course Fee : {{$course->full_course_fee}}</h4>
                                @if(isset($payablePrice))
                                <h4>Payable Amount : {{$payablePrice}}</h4>
                                @endif
                            </div>


                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>


@endsection

@section('script')
<script>

    $(document).on('blur', '#couponCode', function(e) {
    
        e.preventDefault();
        const coupon = $(this).val(); // Get the value of the input field

        const courseId = {{ $course->id }};

        const url = "{{ url('check/coupon') }}"; // Clean URL without query parameters
        $.ajax({
            url: url, // The URL remains clean
            type: "get"
            , data: {
                'coupon': coupon
                , 'courseId': courseId
            , }
            , success: function(data) {
                // $("#videoComments").html(''); // Clear existing comments
                $("#payblePrice").html(data.discount); // Add new comments

                $("#showCouponData").html(data.info); // Add new comments
                $("#showCouponInfo").html(data.message); // Add new comments
                // $('#collapseFive').collapse('show');
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $(".submit_button").prop("type", "submit");
                    $(".error_" + key + "").html(error[0]);
                });
            }
        });
    });


    $(document).on('focusout', '#email', function() {

        const checkEmail = $(this).val();
        const courseId = {{ $course->id }};
              
        $.ajax({
            url: 'check/enrole/mail'
            , type: 'get'
            , data: {
                checkEmail: checkEmail,
                courseId: courseId
            , }
            , success: function(data) {
                if (data.disable == 1) {
                    $('.emailValidation').html(data.message);
                    $("#disableEnableBtn").prop("disabled", true);
                    $("#passwordHide").css("display", "block");
                    $("#password").prop("required", true);

                }else if(data.disable == 2){
                    $('.emailValidation').html(data.message);
                    $("#passwordHide").css("display", "none");
                    $("#password").prop("required", false);
                } else {
                    $('.emailValidation').html(data.message);
                    $("#disableEnableBtn").prop("disabled", false);
                    $("#passwordHide").css("display", "block");
                    $("#password").prop("required", true);
                }

            }
        , });

    });

</script>
@endsection
