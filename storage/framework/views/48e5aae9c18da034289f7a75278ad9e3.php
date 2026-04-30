
<?php
   $categories = App\Models\NewsCategory::orderBy('serial', 'ASC')->get(); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>Ensiner  | News Feed </title>

  <meta charset="utf-8">
  <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="">
  <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('frontend/images/Ensiner_Admin_logo.png')); ?>">
  <!-- Google Fonts -->
  <link href='https://fonts.googleapis.com/css?family=Montserrat:400,600,700%7CSource+Sans+Pro:400,600,700' rel='stylesheet'>

  
  <!-- Css -->
  <link rel="stylesheet" href="<?php echo e(asset('frontend/blog/css/bootstrap.min.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('frontend/blog/css/font-icons.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('frontend/blog/css/style.css')); ?>" />

  <!-- Favicons -->
  <link rel="shortcut icon" href="img/favicon.ico">
  <link rel="apple-touch-icon" href="img/apple-touch-icon.png">
  <link rel="apple-touch-icon" sizes="72x72" href="img/apple-touch-icon-72x72.png">
  <link rel="apple-touch-icon" sizes="114x114" href="img/apple-touch-icon-114x114.png">

  <!-- Lazyload (must be placed in head in order to work) -->
  <script src="<?php echo e(asset('frontend/blog/js/lazysizes.min.js')); ?>"></script>

</head>

<body class="bg-light style-default style-rounded">

  <!-- Preloader -->
  <div class="loader-mask">
    <div class="loader">
      <div></div>
    </div>
  </div>

  <!-- Bg Overlay -->
  <div class="content-overlay"></div>
  <!-- Sidenav -->    
  <header class="sidenav" id="sidenav">
    <!-- close -->
    <div class="sidenav__close">
      <button class="sidenav__close-button" id="sidenav__close-button" aria-label="close sidenav">
        <i class="ui-close sidenav__close-icon"></i>
      </button>
    </div>
    
    <!-- Nav -->
    <nav class="sidenav__menu-container">
      <ul class="sidenav__menu" role="menubar">
              

        <!-- Categories -->
        <li>
          <a href="<?php echo e(route('frontend.v2.home')); ?>" class="sidenav__menu-url">Home</a>
        </li>


        <li>
          <a href="<?php echo e(route('frontend.v2.all-course', 'all')); ?>" class="sidenav__menu-url active">Course</a>
        </li>

        <li>
          <a href="<?php echo e(route('frontend.v2.tutorial')); ?>" class="sidenav__menu-url">Tutorial</a>
        </li>

        <li>
          <a href="<?php echo e(route('frontend.v2.instructors')); ?>" class="sidenav__menu-url">Instructors</a>
        </li>

        <li>
          <a href="<?php echo e(route('frontend.v2.contact')); ?>" class="sidenav__menu-url">Contact Us</a>
        </li>
        <li>
          <a href="<?php echo e(route('frontend.v2.blog')); ?>" class="sidenav__menu-url">News</a>
        </li>
        <li>
          <a href="<?php echo e(route('frontend.v2.faq')); ?>" class="sidenav__menu-url">FAQ</a>
        </li>
      </ul>
    </nav>

    <div class="socials sidenav__socials"> 
      <a class="social social-facebook" href="#" target="_blank" aria-label="facebook">
        <i class="ui-facebook"></i>
      </a>
      <a class="social social-twitter" href="#" target="_blank" aria-label="twitter">
        <i class="ui-twitter"></i>
      </a>
      <a class="social social-google-plus" href="#" target="_blank" aria-label="google">
        <i class="ui-google"></i>
      </a>
      <a class="social social-youtube" href="#" target="_blank" aria-label="youtube">
        <i class="ui-youtube"></i>
      </a>
      <a class="social social-instagram" href="#" target="_blank" aria-label="instagram">
        <i class="ui-instagram"></i>
      </a>
    </div>
  </header> <!-- end sidenav -->

  <main class="main oh" id="main">

    <!-- Top Bar -->
    <div class="top-bar d-none d-lg-block">
      <div class="container">
        <div class="row">

          <!-- Top menu -->
          <div class="col-lg-6">
            <ul class="top-menu">
              <li><a href="<?php echo e(route('frontend.v2.home')); ?>">Home</a></li>
              <li><a href="#">Free Class</a></li>
              <li><a href="<?php echo e(route('frontend.v2.all-course', 'all')); ?>">Course</a></li>
              <li><a href="<?php echo e(route('frontend.v2.tutorial')); ?>">Tutorial</a></li>
              <li><a href="<?php echo e(route('frontend.v2.instructors')); ?>">Instructors</a></li>
              <li><a href="<?php echo e(route('frontend.v2.contact')); ?>">Contact Us</a></li>
              <li><a href="<?php echo e(route('frontend.v2.blog')); ?>">News</a></li>
              <li><a href="<?php echo e(route('frontend.v2.faq')); ?>">FAQ</a></li>
            </ul>
          </div>
          
          <!-- Socials -->
          <div class="col-lg-6">
            <div class="socials nav__socials socials--nobase socials--white justify-content-end"> 
              <a class="social social-facebook" href="#" target="_blank" aria-label="facebook">
                <i class="ui-facebook"></i>
              </a>
              <a class="social social-twitter" href="#" target="_blank" aria-label="twitter">
                <i class="ui-twitter"></i>
              </a>
              <a class="social social-google-plus" href="#" target="_blank" aria-label="google">
                <i class="ui-google"></i>
              </a>
              <a class="social social-youtube" href="#" target="_blank" aria-label="youtube">
                <i class="ui-youtube"></i>
              </a>
              <a class="social social-instagram" href="#" target="_blank" aria-label="instagram">
                <i class="ui-instagram"></i>
              </a>
            </div>
          </div>

        </div>
      </div>
    </div> <!-- end top bar -->        

    <!-- Navigation -->
    <header class="nav">

      <div class="nav__holder nav--sticky">
        <div class="container relative">
          <div class="flex-parent">

            <!-- Side Menu Button -->
            <button class="nav-icon-toggle" id="nav-icon-toggle" aria-label="Open side menu">
              <span class="nav-icon-toggle__box">
                <span class="nav-icon-toggle__inner"></span>
              </span>
            </button> 

            <a href="<?php echo e(route('frontend.v2.home')); ?>" class="logo">
                <img 
                    class="logo__img" 
                    src="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?>" 
                    srcset="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?> 1x, <?php echo e(asset('frontend/images/ensiner_logo@2x.png')); ?> 2x"
                    alt="logo" style="height: 25px; width: 75px;">
                
            </a>

            <!-- Nav-wrap -->
            <nav class="flex-child nav__wrap d-none d-lg-block">              
              <ul class="nav__menu">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                      <a href="<?php echo e(route('frontend.v2.category.details',$category->slug)); ?>"><?php echo e($category->name); ?></a>
                    </li>
                    
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
              </ul> <!-- end menu -->
            </nav> <!-- end nav-wrap -->

            <!-- Nav Right -->
            <div class="nav__right">

              <!-- Search -->
              <div class="nav__right-item nav__search">
                <a href="#" class="nav__search-trigger" id="nav__search-trigger">
                  <i class="ui-search nav__search-trigger-icon"></i>
                </a>
                <div class="nav__search-box" id="nav__search-box">
                  <form class="nav__search-form">
                    <input type="text" placeholder="Search an article" class="nav__search-input">
                    <button type="submit" class="search-button btn btn-lg btn-color btn-button">
                      <i class="ui-search nav__search-icon"></i>
                    </button>
                  </form>
                </div>                
              </div>             

            </div> <!-- end nav right -->            
        
          </div> <!-- end flex-parent -->
        </div> <!-- end container -->

      </div>
    </header> <!-- end navigation --><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/bloginc/header.blade.php ENDPATH**/ ?>