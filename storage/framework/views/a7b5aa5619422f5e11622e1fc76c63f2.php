<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
<section>
    <div class="container">
        <div class="row my-5 py-5">
            <div class="col-md-7 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h1>Login Now</h1>
                        <hr />
                        <form id="loginForm" action="<?php echo e(route('login')); ?>" method="post">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <input type="email" name="email" 
                                       class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       placeholder="Enter Your Email Address" 
                                       value="<?php echo e(old('email')); ?>" 
                                       autocomplete="email" 
                                       required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-3 position-relative">
                                <input type="password" name="password" id="passwordInput" 
                                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       placeholder="Enter Your Password" 
                                       autocomplete="current-password" 
                                       required>
                                <span id="togglePassword" class="position-absolute" 
                                      style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                    <i class="fas fa-eye"></i>
                                </span>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-3">
                                <label for="remember" style="font-size: 17px;">
                                    <input type="checkbox" name="remember" id="remember"> Remember me
                                </label>
                            </div>
                            <a href="<?php echo e(route('password.request')); ?>" style="font-size: 17px;">Forget Password</a>
                            <div class="mb-3">
                                <input type="submit" id="loginButton" class="btn btn-primary float-end" value="Login Now...">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loginForm = document.getElementById('loginForm');
        const emailInput = document.querySelector('input[name="email"]');
        const passwordInput = document.querySelector('input[name="password"]');
        const loginButton = document.getElementById('loginButton');
        let userInteracted = false;

        // Detect manual input and clicks
        emailInput.addEventListener('input', () => userInteracted = true);
        passwordInput.addEventListener('input', () => userInteracted = true);
        loginButton.addEventListener('click', () => userInteracted = true);

        // Detect autofill completion
        window.addEventListener('load', () => {
            if (emailInput.value && passwordInput.value) {
                userInteracted = false; // Reset for autofilled credentials
            }
        });

        // Prevent form submission unless user interacts
        loginForm.addEventListener('submit', function (e) {
            if (!userInteracted) {
                e.preventDefault();
                alert('Please review your credentials before submitting.');
            }
        });

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle eye icon
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/auth/user_Login.blade.php ENDPATH**/ ?>