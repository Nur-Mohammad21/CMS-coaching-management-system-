@extends('frontend.v2.layout.app')
@section('title',$title)
@section('content')
    <section>
        <div class="container">
            <div class="row my-5 py-5">
                <div class="col-md-7 mx-auto">
                    <div class="card">

                        <div class="card-body">
                            <h1>Forgot Password</h1>
                            <small>Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</small>
                            <hr/>

                            <form action="{{ route('password.email') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter Your Email Address">
                                    @error('email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary float-end">Email Password Reset Link</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
