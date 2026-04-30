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

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-0">
        <a class="" href="<?php echo e(route('frontend.v2.home')); ?>">
            <img src="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?>" alt="" class="navbar-image">
        </a>
        <div class="ms-auto d-flex align-items-center order-lg-3">
            <div>
                <a href="#" class="form-check form-switch theme-switch btn btn-light btn-icon rounded-circle">
                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                    <label class="form-check-label" for="flexSwitchCheckDefault"></label>
                </a>
            </div>

            <ul class="navbar-nav navbar-right-wrap mx-2 flex-row">
                <?php if(auth()->check()): ?>
                <?php if(auth()->user()->type == 'student'): ?>
                <?php echo $__env->make('frontend.v2.components.nav.aleertnotifications', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php echo $__env->make('frontend.v2.components.nav.notifications', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php endif; ?>
                <?php endif; ?>
                <?php echo $__env->make('frontend.v2.components.nav.account', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </ul>
        </div>
        <div>
            <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-default" aria-controls="navbar-default" aria-expanded="false" aria-label="Toggle navigation">
                <span class="icon-bar top-bar mt-0"></span>
                <span class="icon-bar middle-bar"></span>
                <span class="icon-bar bottom-bar"></span>
            </button>
        </div>
        <?php
        $freeClasses = \App\Models\FreeClass::with('video')->orderBy('serial', 'ASC')->get();
        ?>
        <div class="collapse navbar-collapse" id="navbar-default">
            <ul class="navbar-nav">
                <li class="nav-item"> 
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.home') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.home')); ?>">
                        Home
                    </a>
                </li>

                <!--<li class="nav-item dropdown">
                    <a class="nav-link" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Free Class
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink" style="width: 100% !important;">
                        <?php $__currentLoopData = $freeClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $freeClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="dropdown dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle custom-toggle" href="<?php echo e(route('frontend.v2.freeclass.show', $freeClass->slug)); ?>?id=<?php echo e($freeClass->id); ?>" role="button" aria-expanded="false">
                                <?php echo e($freeClass->name); ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                <span class="toggle-icon" onclick="toggleDropdown(event, this)">+</span>
                            </a>
                            <?php if($freeClass->video->count() > 0): ?>
                            <ul class="dropdown-menu">
                                <?php $__currentLoopData = $freeClass->video; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <div style="text-align: justify;">
                                        <a class="dropdown-item" href="<?php echo e(route('frontend.v2.single.freeclass.show', $video->slug)); ?>?id=<?php echo e($video->id); ?>" style="white-space: normal !important;">
                                            <?php echo e($video->title); ?>

                                        </a>
                                    </div>
                                </li>
                                <hr style="margin: 2px !important; height: 1px !important; font-weight: bold;">
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <?php endif; ?>
                        </li>
                        <hr style="margin: 2px !important; height: 1px !important; font-weight: bold;">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </li>-->
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.all-course') ? 'active' : ''); ?>" href="#">
                        About Us
                    </a>
                </li>
				
				
				<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.all-course') ? 'active' : ''); ?>" href="#">
                        Faculty
                    </a>
                </li>
				
				<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.all-course') ? 'active' : ''); ?>" href="#">
                        Courses
                    </a>
                </li>

				<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('show.admission') ? 'active' : ''); ?>" href="<?php echo e(route('show.admission')); ?>">
                        Admission
                    </a>
                </li>
				
				
				<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.all-course') ? 'active' : ''); ?>" href="#">
                        Gallery
                    </a>
                </li>
				
				
				<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.all-course') ? 'active' : ''); ?>" href="#">
                        FAQ
                    </a>
                </li>
				
				
				
				
				<!--
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.tutorial') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.tutorial')); ?>">
                        Tutorial
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.instructors') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.instructors')); ?>">
                        Instructors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.blog') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.blog')); ?>">
                        News
                    </a>
                </li>
                <li class="nav-item">
                    <a id="addToHomeScreen" class="nav-link" href="#">
                        Install WebApp
                    </a>
                </li>-->
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.contact') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.contact')); ?>">
                        Contact Us
                    </a>
                </li>
                
                <!--<li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('frontend.v2.faq') ? 'active' : ''); ?>" href="<?php echo e(route('frontend.v2.faq')); ?>">
                        FAQ
                    </a>
                </li>-->
            </ul>
            <form action="<?php echo e(route('frontend.v2.course-search')); ?>" method="post" class="d-flex" role="search">
                <?php echo csrf_field(); ?>
                <div class="input-group">
                    <input type="text" name="query" class="form-control input-group-sm" placeholder="Search Here ........">
                    <button class="input-group-text btn-success btn-group-sm" type="submit">Search</button>
                </div>
            </form>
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
<?php /**PATH C:\laragon\www\aaaaa\resources\views/frontend/v2/includes/navbar.blade.php ENDPATH**/ ?>