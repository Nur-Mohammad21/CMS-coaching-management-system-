@extends('frontend.v2.layout.app')
@section('title',$title)

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-5">Contact Us</h2>

    <div class="row">
        {{-- Left Side: Image --}}
        <div class="col-md-6 mb-4 mb-md-0 text-center">
            <img src="https://canesreferenceguide.com/wp-content/uploads/2024/08/ContactUs.jpg" alt="Contact Us" class="img-fluid rounded shadow">
        </div>

        {{-- Right Side: Contact Info --}}
        <div class="col-md-6">
            <h4 class="mb-3">Get in Touch</h4>
            <p><strong>Address:</strong><br>
                অফিস : ১০৪, ক্যাপিটাল সুপার মার্কেট, গ্রীন রোড (আনন্দ সিনেমা হলের বিপরীতে), ফার্মগেট ঢাকা-১২০৫।
            </p>
            <p><strong>Phone:</strong><br>
                <a href="tel:+8801924534532">+8801924534532</a><br>
                <a href="tel:+8801947331412">+8801947331412</a>
            </p>
            <p><strong>Email:</strong><br>
                <a href="mailto:voyagemarineacc@gmail.com">voyagemarineacc@gmail.com</a>
            </p>
        </div>
    </div>

    {{-- Bottom: Google Map --}}
    <div class="mt-5">
        <h4 class="mb-3 text-center">Find Us on the Map</h4>
        <div class=" ">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d887.9730059828521!2d90.38895336955342!3d23.756492126134358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b9632f703b4d%3A0x272d6cd1b9c79eb9!2sVoyage%20Marine%20Admission%20Care!5e1!3m2!1sen!2sbd!4v1747825989837!5m2!1sen!2sbd" width="1200" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
@endsection

{{-- @section('content')
    <section class="container-fluid">
        <div class="row align-items-center min-vh-100">
            <!-- col -->
            <div class="col-lg-6 d-lg-flex align-items-center w-lg-50 min-vh-lg-100 position-fixed-lg bg-cover bg-light top-0 right-0">
                <div class="px-4 px-xxl-20 px-xl-14 py-8 py-lg-0">
                    <!-- form section -->
                    <div id="form">
                        <!-- form row -->
                        <form action="{{ route('frontend.v2.contact-message') }}" method="post" class="row">
                            @csrf
                            <!-- form group -->
                            <div class="mb-3 col-12 col-md-12">
                                <label class="form-label" for="fname">Name:<span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="first_name" id="fname" placeholder="Name" required />
                            </div>
                             <!-- form group -->
                             <div class="mb-3 col-12 col-md-12">
                                <label class="form-label" for="phone">Phone Number::<span class="text-danger">*</span></label>
                                <input class="form-control" type="number" name="phone" id="phone" placeholder="Phone" required />
                            </div>
                            <!-- form group -->
                            <div class="mb-3 col-12 col-md-12">
                                <label class="form-label" for="email">Email:  <span class="text-danger">*</span> <span class="text-sm-center text-primary">(Reply will go to this email)</span> </label>
                                <input class="form-control" type="email" name="email" id="email" placeholder="Email" required />
                            </div>
                            <div class="mb-3 col-12 col-md-12">
                                <label class="form-label" for="topic">Topic:  <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="topic" id="topic" placeholder="Topic" required />
                            </div>
                          
                            <!-- form group -->
                            <div class="mb-3 col-12">
                                <label class="text-dark form-label" for="messages">Message:</label>
                                <textarea class="form-control" id="messages" name="message" rows="3" placeholder="Messages"></textarea>
                            </div>
                            <!-- button -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block">
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12">
                <div class="px-xl-20 py-7 py-lg-0">
                    <div class="">
                        <h1 class="display-4 fw-bold">Get In Touch.</h1>
                        <p class="lead text-dark">
                            Fill in the form to the right to get in touch with someone on
                            our team, and we will reach out shortly.
                        </p>
                        <div class="mt-8 fs-4">
                            <p class="mb-4">
                                If you are seeking support please visit our
                                <a href="{{ route('frontend.v2.our-services') }}">support portal</a> before reaching out directly.
                            </p>

                            <p>
                                <i class="bi bi-telephone text-primary me-2"></i>
                                <a href="tel:{{get_setting('footer_phone')}}"> (+88) {{ get_setting('footer_phone') }}</a>
                            </p>

                            <p>
                                <i class="bi bi-telephone text-primary me-2"></i>
                                <a href="tel:00000000"> (+88) 000000</a>
                            </p>
                            <p>
                                <i class="bi bi-envelope-open text-primary me-2"></i>
                                <a href="mailto:{{get_setting('footer_email')}}">{{get_setting('footer_email')}}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- background color -->
           
        </div>
    </section>
@endsection --}}


