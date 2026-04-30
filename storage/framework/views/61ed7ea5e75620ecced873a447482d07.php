  <!-- Footer -->
  <footer class="footer footer--dark">
    <div class="container">
      <div class="footer__widgets">
        <div class="row">

          <div class="col-lg-4 col-md-6">
            <aside class="widget widget-logo">
              <a href="index.html">
                <img src="img/logo_default_white.png" srcset="img/logo_default_white.png 1x, img/logo_default_white@2x.png 2x" class="logo__img" alt="">
              </a>
              <p class="copyright">
                &copy; <script>document.querySelector(".copyright").innerHTML += new Date().getFullYear();</script> Ensiner  |  Made by <a href="https://oraska.com">Orasks</a>
              </p>
              <div class="socials socials--large socials--rounded mb-24">
                <a href="<?php echo e(get_setting('fb_url')); ?>" class="social social-facebook" aria-label="facebook"><i class="ui-facebook"></i></a>
                <a href="<?php echo e(get_setting('youtube_url')); ?>" class="social social-youtube" aria-label="youtube"><i class="ui-youtube"></i></a>
                <a href="<?php echo e(get_setting('insta_url')); ?>" class="social social-instagram" aria-label="instagram"><i class="ui-instagram"></i></a>
                <a href="mailto:<?php echo e(get_setting('footer_email')); ?>" class="social social-google-plus" aria-label="google+"><i class="ui-email"> </i></a>
              </div>
            </aside>
          </div>

          <div class="col-lg-4 col-md-6">
            <aside class="widget widget_nav_menu">
              <h4 class="widget-title">Useful Links</h4>
              <ul>
                <li><a href="<?php echo e(route('frontend.v2.all-course', 'all')); ?>">Course</a></li>
                <li><a href="<?php echo e(route('frontend.v2.tutorial')); ?>">Tutorial</a></li>
                <li><a href="<?php echo e(route('frontend.v2.instructors')); ?>">Instructors</a></li>
                <li><a href="<?php echo e(route('frontend.v2.blog')); ?>">News</a></li>
                <li><a href="<?php echo e(route('frontend.v2.contact')); ?>">Contact Us</a></li>
                <li><a href="<?php echo e(route('frontend.v2.faq')); ?>">FAQ</a></li>
              </ul>
            </aside>
          </div>  

       
          <div class="col-lg-4 col-md-6">
            <aside class="widget widget_mc4wp_form_widget">
              <h4 class="widget-title">Newsletter</h4>
              <p class="newsletter__text">
                <i class="ui-email newsletter__icon"></i>
                Subscribe for our daily news
              </p>
              <form class="mc4wp-form" method="post">
                <div class="mc4wp-form-fields">
                  <div class="form-group">
                    <input type="email" name="EMAIL" placeholder="Your email" required="">
                  </div>
                  <div class="form-group">
                    <input type="submit" class="btn btn-lg btn-color" value="Sign Up">
                  </div>
                </div>
              </form>                
            </aside>
          </div>

        </div>
      </div>    
    </div> <!-- end container -->
  </footer> <!-- end footer -->

  <div id="back-to-top">
    <a href="#top" aria-label="Go to top"><i class="ui-arrow-up"></i></a>
  </div>

</main> <!-- end main-wrapper -->


<!-- jQuery Scripts -->
<script src="<?php echo e(asset('frontend/blog/js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/easing.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/owl-carousel.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/flickity.pkgd.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/twitterFetcher_min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/jquery.newsTicker.min.js')); ?>"></script>  
<script src="<?php echo e(asset('frontend/blog/js/modernizr.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/blog/js/scripts.js')); ?>"></script>

</body>
</html><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/bloginc/footer.blade.php ENDPATH**/ ?>