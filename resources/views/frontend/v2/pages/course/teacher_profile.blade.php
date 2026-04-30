<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Profile - {{ $teacher->name }} </title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('frontend/teachercv/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/teachercv/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/teachercv/lib/animate/animate.min.css') }}" rel="stylesheet">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('frontend/teachercv/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Template Stylesheet -->
    <link href="{{ asset('frontend/teachercv/css/style.css') }}" rel="stylesheet">


    <style>
        .navbar {
            background-color: #4d5157;
        }
        .navbar .nav-link {
            color: white;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #f8c40d;
        }
        .dropdown-menu {
            background-color: #343a40;
        }
        .dropdown-item {
            color: white;
        }
        .dropdown-item:hover {
            background-color: #f8c40d;
            color: black;
        }
    </style>


</head>
<body>


    

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('frontend.v2.home') }}">
            <img src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="" class="navbar-image img-fluid" style="height: 50px; width: auto !important;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.all-course', 'all') }}">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.tutorial') }}">Tutorial</a>
                </li>
               
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.instructors') }}">Instructors</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.blog') }}">News</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.contact') }}">Contact Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('frontend.v2.faq') }}">FAQ</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
    <!-- Navbar End -->


    <section class="py-7 mt-5" style="color: white !important;">
        <div class="container">
            <div class="row mb-6">
                <div class="container">
                    <div class="row g-5">
                        <div class="col-lg-4 sticky-lg-top vh-100">
                            <div class="d-flex flex-column h-60 text-center overflow-auto shadow">
                                <img class="w-100 img-fluid rounded mb-4" src="{{ asset($teacher->image) }}" alt="Image" style="border-radius: 5% !important;">
                                <h1 class="text-primary mt-2">{{ $teacher->name }}</h1>
                                <div class="mb-4" style="height: 22px;">
                                    <h4 class="typed-text-output d-inline-block text-light"></h4>
                                    <div class="typed-text d-none">{{ $teacher->line2 }}</div>
                                </div>
                                <div class="d-flex justify-content-center mt-auto mb-3">
                                    <a class="btn btn-secondary btn-square mx-1" href="{{ $teacher->fb_page }}"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-secondary btn-square mx-1" href="{{ $teacher->youtube_channel }}"><i class="fab fa-youtube"></i></a>
                                    {{-- <a class="btn btn-secondary btn-square mx-1" href="#"><i class="fab fa-instagram"></i></a> --}}
                                </div>
                                {{-- <div class="d-flex align-items-end justify-content-between border-top">
                                    <a href="" class="btn w-50 border-end">Download CV</a>
                                    <a href="#contact" class="btn w-50 btn-scroll">Contact Me</a>
                                </div> --}}
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <!-- About Start -->
                            <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">About Me</h1>
                                <p style="text-align: justify !important;">{!! $teacher->description !!}</p>
                                <div class="row mb-4">
                                    <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Name:</span> {{ $teacher->name }}
                                    </div>
                                    <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Joining Date:</span> {{ $teacher->created_at->format('d M Y') }} 
                                    </div>
                                    <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Education :</span> {{ $teacher->line2 }}
                                    </div>
                                    <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Experience:</span> {{ $teacher->experience_year }} Years
                                    </div>
                                    {{-- <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Phone:</span> +012 345 6789
                                    </div> --}}
                                    {{-- <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Email:</span> {{ $teacher->email }}
                                    </div> --}}
                                    {{-- <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Address:</span> 123 Street, New York, USA
                                    </div> --}}
                                    {{-- <div class="col-sm-6 py-1">
                                        <span class="fw-medium text-primary">Freelance:</span> Available
                                    </div> --}}
                                </div>
                                <div class="row g-4">
                                    
                                    <div class="col-md-2 col-lg-2 col-xl-3">
                                        <div class="d-flex bg-secondary p-4">
                                            <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">{{ $teacher->experience_year }}</h1>
                                            <div class="ps-3">
                                                <p class="mb-0">Years of</p>
                                                <h5 class="mb-0" style="font-size: 17px;">Experience</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xl-5">
                                        <div class="d-flex bg-secondary p-4">
                                            <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">{{ $teacher->students_taught }}  </h1>
                                            <span style="margin-top: 10px; margin-left: 5px; display: inline-block;">+</span>  
                                            <div class="ps-3">
                                                <p class="mb-0">Happy</p>
                                                <h5 class="mb-0">Students</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-6 col-xl-4">
                                        <div class="d-flex bg-secondary p-4">
                                            <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">{{ $teacher->full_complete_courses }}</h1>
                                            <div class="ps-3">
                                                <p class="mb-0">Complete</p>
                                                <h5 class="mb-0"> Courses</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- About End -->

                            @if($teacher->educations)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Education Background</h1>
                                <p>{!! $teacher->educations !!}</p>
                            </section>
                            <!-- About End -->
                            @endif
                            @if($teacher->teaching)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Teaching Experience</h1>
                                <p>{!! $teacher->teaching !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            @if($teacher->professional)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Professional Background</h1>
                                <p>{!! $teacher->professional !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            @if($teacher->research)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Research Area</h1>
                                <p>{!! $teacher->research !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            @if($teacher->skills)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Skills</h1>
                                <p>{!! $teacher->skills !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            @if($teacher->extracurricular)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Extracurricular Activities</h1>
                                <p>{!! $teacher->extracurricular !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            @if($teacher->awards)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Awards & Recognitions</h1>
                                <p>{!! $teacher->awards !!}</p>
                            </section>
                            @endif

                            <!-- About End -->
                            @if($teacher->experience)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Global & Cross-Cultural Experience</h1>
                                <p>{!! $teacher->experience !!}</p>
                            </section>
                            <!-- About End -->

                            @endif

                            @if($teacher->books)
                             <!-- About Start -->
                             <section class="py-5 border-bottom wow fadeInUp" data-wow-delay="0.1s">
                                <h1 class="title pb-3 mb-2">Books and Author</h1>
                                <p>{!! $teacher->books !!}</p>
                            </section>
                            <!-- About End -->
                            @endif

                            
                            <!-- Footer Start -->
                            <section class="wow fadeIn" data-wow-delay="0.1s">
                                <div class="bg-secondary text-light text-center p-5">
                                    <div class="d-flex justify-content-center mb-4">
                                        <a class="btn btn-dark btn-square mx-1" href="{{ get_setting('youtube_url') }}"><i class="fab fa-youtube"></i></a>
                                        <a class="btn btn-dark btn-square mx-1" href="{{ get_setting('fb_url') }}"><i class="fab fa-facebook-f"></i></a>
                                        {{-- <a class="btn btn-dark btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a> --}}
                                        <a class="btn btn-dark btn-square mx-1" href="{{ get_setting('insta_url') }}"><i class="fab fa-instagram"></i></a>
                                    </div>
                                    <div class="d-flex justify-content-center mb-3">
                                        <a class="text-light px-3 border-end" href="{{ route('frontend.v2.privacy-policy') }}">Privacy</a>
                                        <a class="text-light px-3 border-end" href="{{ route('frontend.v2.all-course','all') }}">Courses</a>
                                        <a class="text-light px-3 border-end" href="{{ route('frontend.v2.our-services') }}">Our Services</a>
                                        <a class="text-light px-3" href="{{ route('frontend.v2.privacy-policy') }}">Rules</a>
                                    </div>

                                    <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                                    {{-- <p class="m-0">&copy; All Rights Reserved.  <a href="https://ensiner.com">Ensiner Educare</a></p> --}}
                                    <p class="m-0">Copyright © <?php echo date("Y"); ?> Ensiner Educare LTD. All Rights Reserved. <br />

                                        Developed by  <a href="https://oraska.com/" target="_blank"> ORASKA Industries (Pvt) LTD </a></p>
                                </div>
                            </section>
                            <!-- Footer End -->
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>


    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/teachercv/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/typed/typed.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('frontend/teachercv/lib/lightbox/js/lightbox.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('frontend/teachercv/js/main.js') }}"></script>


    <script>

        $(document).ready(function() {
            $('.navbar-toggler').click(function() {
                $('#navbarNav').toggleClass('show');
            });
        });

    </script>

</body>
</html>
