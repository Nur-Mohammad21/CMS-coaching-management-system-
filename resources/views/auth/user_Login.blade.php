@extends('frontend.v2.layout.app')
@section('title', $title)
@section('content')
<section>
    <div class="container">
        <div class="row my-5 py-5">
            <div class="col-md-7 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h1>Login Now</h1>
                        <hr />
                        <form id="loginForm" action="{{ route('login') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="Enter Your Email Address" 
                                       value="{{ old('email') }}" 
                                       autocomplete="email" 
                                       required>
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3 position-relative">
                                <input type="password" name="password" id="passwordInput" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Enter Your Password" 
                                       autocomplete="current-password" 
                                       required>
                                <span id="togglePassword" class="position-absolute" 
                                      style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                    <i class="fas fa-eye"></i>
                                </span>
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="remember" style="font-size: 17px;">
                                    <input type="checkbox" name="remember" id="remember"> Remember me
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" style="font-size: 17px;">Forget Password</a>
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
@endsection
@section('script')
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
@endsection
