@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', 'Profile')
@section('student_content')
@php
$user = auth()->user();
@endphp
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Profile Details</h3>
                <p class="mb-0">
                    You have full control to manage your own account setting.
                </p>
                <div class="d-flex gap-3 float-end">
                    <a href="{{ route('student.profile.edit',$user->id) }}" class="btn btn-outline-secondary btn-sm float-end">Edit Profile</a>
                    <a href="{{ route('student.manage-account') }}" class="btn btn-outline-secondary btn-sm float-end">Manage Account</a>
                </div>
            </div>
            <div class="card-body">
                <div>
                    <h4 class="mb-0">Personal Details</h4>
                    <p class="mb-4">
                        Here your personal information and address.
                    </p>
                    <form class="row gx-3">
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Email</h4>
                            <p>{{ $user->email ?? 'example@mail.com' }}</p>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Full Name</h4>
                            <p>{{ $user->name ?? 'User Name' }}</p>
                        </div>
                        @if(!empty($user->gender))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Gender</h4>
                            <p>{{ $user->gender == 'male' ? 'Male' : '' }}</p>
                            <p>{{ $user->gender == 'female' ? 'Female' : '' }}</p>
                            <p>{{ $user->gender == 'others' ? 'Others' : '' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->blood_group))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Blood Group</h4>
                            <p>{{ $user->blood_group ?? 'Blood Group' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->phone))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Contact No (আপনার ফোন নাম্বার)</h4>
                            <p>{{ $user->phone ?? '01* *** ** ***' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->others_phone))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Others Contact No (অন্য ফোন নাম্বার)</h4>
                            <p>{{ $user->others_phone ?? '01* *** ** ***' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->father_name))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Father’s Name (বাবার নাম)</h4>
                            <p>{{ $user->father_name ?? '01* *** ** ***' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->mother_name))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Mother’s Name (মায়ের নাম)</h4>
                            <p>{{ $user->mother_name ?? '01* *** ** ***' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->house))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">House No / Village (বাড়ির নাম্বার / গ্রামের নাম )</h4>
                            <p>{{ $user->house ?? 'House No / Village (বাড়ির নাম্বার / গ্রামের নাম )' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->post_office))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Post Office ( পোস্ট অফিস )</h4>
                            <p>{{ $user->post_office ?? 'Post Office ( পোস্ট অফিস )' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->thana))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Thana(আপনার থানা)</h4>
                            <p>{{ $user->thana ?? 'Your thana name' }}</p>
                        </div>
                        @endif
                        @if(!empty($user->district))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your District (আপনার জেলা)</h4>
                            <p>{{ $user->district ?? 'Your district name' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->institute))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name of School(আপনার স্কুলের নাম)</h4>
                            <p>{{ $user->institute ?? 'Name of School' }}</p>
                        </div>
                        @endif


                        @if(!empty($user->college))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name of College(আপনার কলেজের নাম)</h4>
                            <p>{{ $user->college ?? 'Name of College' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->university))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name Of Your University (আপনার বিশ্ববিদ্যালয়ের নাম)</h4>
                            <p>{{ $user->university ?? 'Name Of Your University' }}</p>
                        </div>
                        @endif

                       @if(!empty($user->national_id))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your NID Number ( জাতীয় পরিচয়পত্রের নাম্বার)</h4>
                            <p>{{ $user->national_id ?? '' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->nationality))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Nationality (আপনার জাতীয়তা)</h4>
                            <p>{{ $user->nationality ?? '' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->dob))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Date Of Birth</h4>
                            <p>{{ $user->dob->format('d-M-Y') ?? 'Date Of Birth' }}</p>
                        </div>
                        @endif

                        @if(!empty($user->ambition))
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Ambition in Life ( জীবনে কি হতে চাও)</h4>
                            <p>{{ $user->ambition ?? 'ambition' }}</p>
                        </div>
                        @endif

                        @php
                        $extracurricularActivities = App\Models\ExtracurricularActivities::where('user_id', auth()->id())->get();
                        @endphp
                        @if(isset($extracurricularActivities))
                        @if($extracurricularActivities->count() > 0)
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Extracurricular Activities</h4>
                            @foreach($extracurricularActivities as $key => $extracurricularActivitie)
                            <a href="#" class="btn btn-sm btn-primary mt-3">{{ $extracurricularActivitie->extracurricular_activities }}</a>
                            @endforeach
                        </div>
                        @endif
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
