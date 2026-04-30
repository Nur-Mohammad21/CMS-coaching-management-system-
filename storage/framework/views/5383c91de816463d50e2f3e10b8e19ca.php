<style>
    /* Style for Contact Button */

    /* Modal Styles */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* Black background with opacity */
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 600px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .modal-content h2 {
        margin-top: 0;
    }

    /* Close Button */
    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        cursor: pointer;
    }

    /* Form Styles */
    #contactForm>input,
    textarea {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    #contactFormTwo>input,
    textarea {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    #contactButton {
        position: fixed;
        right: 15px;
        bottom: 50px;
        height: 60px;
        width: 60px;
        z-index: 999 !important;
    }

    @media (max-width: 767px) {}

</style>

<?php if(Auth::check()): ?>
<?php else: ?>
<div>
    <img id="contactButton" class="ing img-fluid" src="<?php echo e(asset('frontend/images/contact_us_logo.png')); ?>" alt="">
</div>
<!-- Popup Modal -->
<div id="contactModal" class="modal">
    <div class="modal-content text-right">
        <span class="close">&times;</span>
        <div class="logo">
            <img src="<?php echo e(asset('frontend/img/logo.png')); ?>" alt="" style="height: 150ps; width: 150px;">
        </div>
        <h2>Contact Us</h2>
        <form id="contactForm" action="<?php echo e(route('frontend.v2.contact-message')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <input type="text" id="first_name" name="first_name" placeholder="Enter Your Full Name" required>
            <input type="number" id="phone" name="phone" placeholder="Give us your contact no so we can reach you out." required>
            
            <input type="email" id="email" name="email" placeholder="Email: (Reply will go to this email)" required />
            <input type="text" id="topic" name="topic" placeholder="Topic" required>
            <textarea id="message" name="message" rows="4" placeholder="Enter Your Message" required></textarea>
            <button type="submit" class="btn btn-primary">Submit</button>
            <p id="error-message" style="color: red; display: none;">Please enter an email with @gmail.com,  @yahoo.com, @hotmail.com, or @outlook.com.</p>

        </form>
    </div>
</div>
<?php endif; ?>



<footer class="pt-lg-10 footer bg-white">
    <div class="container mobilfooter">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
                <!-- about company -->
                <div class="mb-4 mt-2">
                    <img src="<?php echo e(asset('frontend/images/ensiner_logo.png')); ?>" alt="" style="width:150px;" class="img-fluid">
                    <div class="mt-4">
                        <p style=" width: 100% !important; text-align: justify !important;"><?php echo get_setting('footer_about'); ?></p>
                        <!-- social media -->
                        <div class="fs-4 mt-4">
                            <a href="<?php echo e(get_setting('fb_url')); ?>" class="mdi mdi-facebook text-muted me-2" style="font-size: 30px;"></a>
                            <a href="<?php echo e(get_setting('youtube_url')); ?>" class="mdi mdi-youtube text-muted me-2" style="font-size: 30px;"></a>
                            <a href="<?php echo e(get_setting('insta_url')); ?>" class="mdi mdi-instagram text-muted me-2" style="font-size: 30px;"></a>
                            <a href="tel:<?php echo e(get_setting('footer_phone')); ?>" class="mdi mdi-phone text-muted me-2" style="font-size: 30px;"></a>
                            <a href="mailto:<?php echo e(get_setting('footer_email')); ?>" class="mdi mdi-email text-muted me-2" style="font-size: 30px;"></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offset-lg-1 col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3">About Us</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="<?php echo e(route('frontend.v2.all-course','all')); ?>" class="nav-link">Faculty</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.our-services')); ?>" class="nav-link">Courses</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.refund-policy')); ?>" class="nav-link">Gallery</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.privacy-policy')); ?>" class="nav-link">FAQ</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.rules')); ?>" class="nav-link">Contact</a></li>
							
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3">Announcement</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="#" class="nav-link">Disclaimer</a></li>
                        <li><a href="#" class="nav-link">Notice Board</a></li>
                        <li><a href="#" class="nav-link">Join as a Teacher</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.carrier')); ?>" class="nav-link">Career</a></li>
                        <li><a href="<?php echo e(route('frontend.v2.drop-cv')); ?>" class="nav-link">Drop CV</a></li>
                    </ul>

                </div>
            </div>
            <div class="col-lg-3 col-md-12">
                <!-- contact info -->
                <div class="mb-4">
                    <h3 class="fw-bold mb-3">Contact With Us</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="tel:01714243042" class="nav-link"> (+88) 00000000000 </a></li>
                        <li><a href="tel:01714243042" class="nav-link"> (+88) 00000000000 </a></li>
                        <li><a href="tel:01714243042" class="nav-link"> (+88) 00000000000 </a></li>
                    </ul>

                </div>
            </div>
        </div>
        <div class="row align-items-center g-0 border-top">
            <!-- Desc -->
            <div class="col-lg-12 col-md-12 col-12 col-sm-6 mt-3 mb-5">
                <p class="m-0">Copyright &copy; <?php echo e(date('Y')); ?> Marine Voyage. All Rights Reserved.</p>
                <p class="m-0">Developed by <a target="blink" href="marinevoyagebd.com"> Marine Voyage</a> </p>
            </div>

            <!-- Links -->
            
            
            
            
            
            
            
        </div>
    </div>
</footer>






<script>
   

</script><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/includes/footer.blade.php ENDPATH**/ ?>