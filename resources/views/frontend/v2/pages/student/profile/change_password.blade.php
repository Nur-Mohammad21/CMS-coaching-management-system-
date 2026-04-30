@extends('frontend.v2.pages.student.layout.student_layout')
@section('title',$title)
@section('student_content')
    @include('frontend.v2.components.student.profile.profile_header')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Change Password</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.change-password') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <input type="password" name="old_password" class="form-control @error('old_password') is-invalid @enderror" placeholder="Enter Old Password" required>
                        </div>
                        <div class="mb-2">
                            <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="Enter New Password" required>
                        </div>
                        <div class="mb-2">
                            <button class="btn btn-primary float-end" type="submit">Submit Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

