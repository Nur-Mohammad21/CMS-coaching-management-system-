

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="text-white mb-1 display-4"><?php echo e($title); ?></h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-7">
        <div class="container">
            <div class="row mb-6">
                <div class="col-md-12">
                    <div class="bg-light p-4 p-md-5 rounded shadow-sm">
                        <p class="mb-4">
                            Welcome to <strong>marinevoyagebd.com</strong>. By accessing or using our platform, you agree to abide by the following rules and guidelines. These are designed to ensure a safe, respectful, and productive learning environment for all users.
                        </p>

                        <h5 class="fw-bold mt-4">1. Account Creation and Usage:</h5>
                        <ul>
                            <li>Users must provide accurate and up-to-date information during registration.</li>
                            <li>Your account is for personal use only. Sharing login credentials with others is strictly prohibited.</li>
                            <li>You are responsible for maintaining the confidentiality of your account credentials and for any activities conducted under your account.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">2. Course Access and Usage:</h5>
                        <ul>
                            <li>Course materials are for your personal learning and may not be shared, distributed, or reproduced without prior permission from <strong>marinevoyagebd.com</strong>.</li>
                            <li>Attempting to download, copy, or misuse course content or platform resources for commercial purposes is strictly prohibited.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">3. Code of Conduct:</h5>
                        <ul>
                            <li>Users must engage respectfully with instructors, support staff, and other learners. Any form of abusive, offensive, or disruptive behavior will result in account suspension or termination.</li>
                            <li>Posting inappropriate content, spam, or promotional material on the platform is not allowed.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">4. Payments and Refunds:</h5>
                        <ul>
                            <li>All course purchases are final, and refunds are not available. Users are encouraged to review course details carefully before purchasing.</li>
                            <li>Unauthorized payment disputes or chargebacks may lead to account suspension.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">5. Intellectual Property:</h5>
                        <ul>
                            <li>All content, including videos, PDFs, and other materials, is the intellectual property of <strong>marinevoyagebd.com</strong> and is protected by copyright laws.</li>
                            <li>Unauthorized use will result in legal action.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">6. Technical Guidelines:</h5>
                        <ul>
                            <li>Users must ensure stable internet connectivity to access the courses. <strong>marinevoyagebd.com</strong> is not responsible for disruptions caused by user-end technical issues.</li>
                            <li>Any misuse of the platform, including hacking attempts, will result in immediate account termination and potential legal action.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">7. Policy Updates:</h5>
                        <ul>
                            <li><strong>marinevoyagebd.com</strong> reserves the right to modify these rules at any time. Users will be notified of significant changes.</li>
                            <li>Continued use of the platform implies acceptance of updated rules.</li>
                        </ul>

                        <p class="mt-4">
                            By following these rules, you help us maintain a supportive and efficient learning environment. Thank you for choosing <strong>marinevoyagebd.com</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/pages/footer/rules.blade.php ENDPATH**/ ?>