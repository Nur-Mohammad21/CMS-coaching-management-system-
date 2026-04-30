@extends('frontend.v2.pages.student.layout.student_layout')
@section('student_content')
    @include('frontend.v2.components.student.profile.profile_header')
    <div class="row">
        @if(Auth::user()->email_verified_at == null)
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Change Email Address</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.change-email') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <input type="email" name="old_email" class="form-control @error('old_email') is-invalid @enderror" required placeholder="Enter Old Email Address">
                        </div>
                        <div class="mb-2">
                            <input type="email" name="new_email" class="form-control @error('new_email') is-invalid @enderror" required placeholder="Enter New Email Address">
                        </div>
                        <div class="mb-2">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Enter Password">
                        </div>
                        <div class="mb-2">
                            <button class="btn btn-primary float-end">Submit Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-danger">Your email has been verified. You cannot change your email. If you want to update it, please contact the Support Team </h3>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection

