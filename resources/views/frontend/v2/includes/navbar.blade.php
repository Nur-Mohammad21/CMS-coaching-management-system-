<style>
    /* .dropdown:hover .dropdown-menu {
        display: block;
    }

  
    .dropdown-menu .dropdown {
        position: relative;
    }

    .dropdown-menu .dropdown-menu {
        display: none;
        position: absolute;
        top: 0;
  
        left: 100%;
      
        min-width: 200px;
        z-index: 1000;
      
    }

    .dropdown-menu .dropdown:hover>.dropdown-menu {
        display: block;
    }

 
    .dropdown-item {
        position: relative;
        padding-bottom: 1rem;
    }

    .dropdown-item::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 2px;
        background-color: #ddd;
    }

   
    .dropdown-item.dropdown-toggle::after {
        content: "\25B6";
    
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.8rem;
    } */
/* start */
.nav-item .dropdown-menu .dropdown-item:hover {
    background-color: red !important;
    color: white; /* Change text color to white to maintain readability */
}
/* end */

    .menu-title {
        font-weight: bold;
        font-size: 18px;
        margin-bottom: 10px;
    }

    .dropdown-menu {
        width: 300px;
    }

    .dropdown-submenu {
        position: relative;
    }

    .dropdown-submenu .dropdown-menu {
        top: 0;
        left: 100%;
        margin-left: 0.1rem;
    }

    /* General dropdown menu styling */
    .dropdown-menu {
        white-space: normal;
        /* Allow line breaks for long text */
        max-width: 300px;
        /* Limit the width */
        text-align: left;
        /* Align text to the left */
        overflow-wrap: break-word;
        /* Ensure long words break correctly */
    }

    /* Submenu positioning */
    .dropdown-submenu {
        position: relative;
        /* Required for child submenu positioning */
    }

    .dropdown-submenu>.dropdown-menu {
        position: absolute;
        /* Position submenu relative to parent */
        top: 0;
        left: 100%;
        /* Display submenu to the right */
        margin-left: 0.1rem;
        /* Slight gap for better spacing */
        border-radius: 0.25rem;
        /* Match Bootstrap's style */
    }

    /* Prevent submenu from overflowing the viewport */
    .dropdown-submenu>.dropdown-menu.show {
        max-width: calc(100vw - 20px);
        /* Avoid overflow on narrow screens */
    }



    .navbar .navbar-nav .nav-item .nav-link {
        font-size: large !important;
    }




    /* Mobile adjustments */
    @media (max-width: 768px) {
        .dropdown-menu {
            max-width: 100%;
            /* Full width on smaller screens */
            position: static;
            /* Allow dropdown to stack vertically */
        }

        .dropdown-submenu>.dropdown-menu {
            position: static;
            /* Disable side positioning on mobile */
            margin-left: 0;
            /* Remove extra space */
        }
    }

    li>div>a:hover {
        background-color: #002741 !important;
        color: white !important;
    }

    .dropdown-submenu>a:hover {
        background-color: #002741 !important;
        color: white !important;
    }

    .dropdown-toggle::after {
        display: none !important;
    }

    /* Style for the + icon (visible only on mobile) */
    .toggle-icon {
        float: right !important;
        font-weight: bold;
        font-size: 18px;
        transition: transform 0.3s ease-in-out;
    }

    /* Hide + icon on desktops */
    @media (min-width: 992px) {
        .toggle-icon {
            display: none;
        }
    }
</style>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid px-0">
        <a class="" href="{{ route('frontend.v2.home') }}">
            <img src="{{ asset('frontend/images/voyage_logo.png') }}" alt="" width="180px">
        </a>
        <div class="ms-auto d-flex align-items-center order-lg-3">
            <div>
                <a href="#" class="form-check form-switch theme-switch btn btn-light btn-icon rounded-circle">
                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                    <label class="form-check-label" for="flexSwitchCheckDefault"></label>
                </a>
            </div>

            <div class="d-flex gap-2 align-items-center">
                <!-- Facebook -->
                <a href="https://www.facebook.com/VoyageMarineAdmissionCare" target="_blank"
                    class="btn btn-light btn-icon rounded-circle">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <!-- WhatsApp -->
                <a href="https://wa.me/8801777881355" target="_blank" class="btn btn-light btn-icon rounded-circle">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>


            {{-- <ul class="navbar-nav navbar-right-wrap mx-2 flex-row">
                @if (auth()->check())
                @if (auth()->user()->type == 'student')
                @include('frontend.v2.components.nav.aleertnotifications')

                @include('frontend.v2.components.nav.notifications')

                @endif
                @endif
                @include('frontend.v2.components.nav.account')
            </ul> --}}
        </div>
        <div>
            <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbar-default" aria-controls="navbar-default" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="icon-bar top-bar mt-0"></span>
                <span class="icon-bar middle-bar"></span>
                <span class="icon-bar bottom-bar"></span>
            </button>
        </div>
        @php
            $freeClasses = \App\Models\FreeClass::with('video')->orderBy('serial', 'ASC')->get();
        @endphp
        <div class="collapse navbar-collapse" style="justify-content: center;" id="navbar-default">
            <ul class="navbar-nav" style="gap: 50px;">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('frontend.v2.home') ? 'active' : '' }}"
                        style="font-size: large !important;" href="{{ route('frontend.v2.home') }}">
                        Home
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link " href="{{ route('about.index') }}">
                        About Us
                    </a>
                </li>
                {{-- start --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Our Services
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                        <li><a class="dropdown-item" href="{{ route('services') }}">Services</a></li>
                        <li><a class="dropdown-item" href="{{ route('prospectus') }}">Prospectus</a></li>
                        <li><a class="dropdown-item" href="{{ route('publications') }}">Publications</a></li>
                    </ul>
                </li>
                {{-- end --}}
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" id="navbarDropdownMenuLink" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Our Team
                    </a>
                    <ul class="dropdown-menu">

                        <li class="nav-item">
                            <a class="nav-link " href="{{ route('teacher.index') }}">
                                Teacher's Panel
                            </a>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="navbarDropdownMenuLink" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Our Team
                            </a>
                            <ul class="dropdown-menu">

                                <li class="nav-item">
                                    <a class="nav-link " href="{{ route('teacher.index') }}">
                                        Teacher's Panel
                                    </a>
                                </li>

                                <hr style="margin: 2px !important; height: 1px !important; font-weight: bold;">
                                <li class="nav-item">
                                    <a class="nav-link " href="{{ route('teacher.staff') }}">
                                        Staff
                                    </a>
                                </li>

                            </ul>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link " href="{{ route('course.index') }}">
                                Courses
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('show.admission') ? 'active' : '' }}"
                                href="{{ route('show.admission') }}">
                                Admission
                            </a>
                        </li>




                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="navbarDropdownMenuLink" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Gallery
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('frontend.v2.all-course') ? 'active' : '' }}"
                                        href="{{ route('gallery.front') }}">
                                        Photo Gallery
                                    </a>
                                </li>
                                <hr style="margin: 2px !important; height: 1px !important; font-weight: bold;">
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('frontend.v2.all-course') ? 'active' : '' }}"
                                        href="{{ route('gallery.frontvideo') }}">
                                        Video Gallery
                                    </a>
                                </li>

                            </ul>
                        </li>






                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('frontend.v2.contact') ? 'active' : '' }}"
                                href="{{ route('frontend.v2.contact') }}">
                                Contact Us
                            </a>
                        </li>

                    </ul>
                    {{-- <form action="{{ route('frontend.v2.course-search') }}" method="post" class="d-flex" role="search">
                @csrf
                <div class="input-group">
                    <input type="text" name="query" class="form-control input-group-sm" placeholder="Search Here ........">
                    <button class="input-group-text btn-success btn-group-sm" type="submit">Search</button>
                </div>
            </form> --}}
        </div>
</nav>


<style>
    @media screen and (min-width: 780px) {
        #addToHomeScreen {
            display: none;
        }
    }
</style>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dropdowns = document.querySelectorAll('.dropdown-submenu > a');
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', function() {

                const submenu = this.nextElementSibling;
                if (submenu && submenu.classList.contains('dropdown-menu')) {
                    submenu.classList.toggle('show');
                }
            });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                const openMenus = document.querySelectorAll('.dropdown-menu.show');
                openMenus.forEach(menu => menu.classList.remove('show'));
            }
        });
    });


    function toggleDropdown(event, iconElement) {
        event.stopPropagation(); // Prevent link navigation when clicking the icon
        event.preventDefault();
        const submenu = iconElement.closest('.dropdown-submenu').querySelector('.dropdown-menu');
        if (submenu) {
            submenu.classList.toggle('show');
            // Toggle "+" and "-" icon
            iconElement.textContent = submenu.classList.contains('show') ? "-" : "+";

        }
    }
</script>
