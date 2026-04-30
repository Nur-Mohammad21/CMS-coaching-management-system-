<?php $__env->startSection('title',$title); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h2 class="text-center mb-5">Contact Us</h2>

    <div class="row">
        
        <div class="col-md-6 mb-4 mb-md-0 text-center">
            <img src="https://canesreferenceguide.com/wp-content/uploads/2024/08/ContactUs.jpg" alt="Contact Us" class="img-fluid rounded shadow">
        </div>

        
        <div class="col-md-6">
            <h4 class="mb-3">Get in Touch</h4>
            <p><strong>Address:</strong><br>
                123 Example Street,<br>
                Dhaka 1212, Bangladesh
            </p>
            <p><strong>Phone:</strong><br>
                <a href="tel:+8801234567890">+880 1234 567 890</a><br>
                <a href="tel:+8809876543210">+880 9876 543 210</a>
            </p>
            <p><strong>Email:</strong><br>
                <a href="mailto:info@example.com">info@example.com</a>
            </p>
        </div>
    </div>

    
    <div class="mt-5">
        <h4 class="mb-3 text-center">Find Us on the Map</h4>
        <div class=" ">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9027704530355!2d90.39123571498185!3d23.750885184589073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b85f362019ab%3A0x86a1b88e26aaf22!2sDhaka!5e0!3m2!1sen!2sbd!4v1682333333333"
                width="1200" height="500" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/pages/contract/contract.blade.php ENDPATH**/ ?>