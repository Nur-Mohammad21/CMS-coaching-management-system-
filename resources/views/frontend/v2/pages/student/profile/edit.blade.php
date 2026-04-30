@extends('frontend.v2.pages.student.layout.student_layout')
@section('student_content')
<style>
    #uploadProgress {
        width: 100%;
        height: 20px;
        margin-top: 10px;
     }
           /* Dropdown button */
    .dropdown-btn {
      background-color: #6c5ce7;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .dropdown-btn:hover {
      background-color: #5e4bc6;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #fff;
      min-width: 320px;
      max-height: 400px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
      z-index: 1;
      overflow-y: auto;
      border-radius: 8px;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ddd;
    }

    /* Category header styling */
    .category-header {
      font-size: 18px;
      font-weight: 600;
      color: #333;
      margin-bottom: 10px;
      padding: 8px;
      background-color: #f2f3f5;
      border-radius: 8px;
      box-shadow: inset 0px 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* Checkbox label styling */
    .dropdown-content label {
      display: block;
      font-size: 15px;
      color: #555;
      padding: 8px;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .dropdown-content input {
      margin-right: 10px;
      transform: scale(1.2);
    }

    /* Hover effect for labels */
    .dropdown-content label:hover {
      background-color: #f1f1f1;
      transform: translateX(10px);
    }

    .dropdown-content input:checked + label {
      color: #6c5ce7;
      font-weight: 600;
    }

    .dropdown-content label:active {
      background-color: #d1c7f9;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }
        .wcontainer {
            position: relative;
            width: 100%;
            height: 100vh;
            /* Example height, adjust as needed */
            background: #f0f0f0;
            /* Example background color */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wcontainer::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 9999;
            background-image: url('{{ asset('img/VAyR.gif') }}');
            /* Replace with your image path */
            opacity: 0.2;
            /* Adjust opacity as needed */
            width: 200px;
            /* Adjust width of watermark */
            height: auto;
            /* Maintain aspect ratio */
            background-size: contain;
            /* Scale image to fit container */
            background-repeat: no-repeat;
            /* Prevent repeating watermark */
        }

        .wcontent {
            max-width: 800px;
            padding: 20px;
            text-align: center;
            background: #fff;
            /* Example content background */
            border: 1px solid #ccc;
            /* Example border */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            /* Example box shadow */
        }
    

    #loading-on-reply {
        height: 40px;
        text-align: right;
        width: 40px;
        display: none;
        /* Hidden by default */
    }

</style>
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <!-- Card -->
        <div class="card">
            <!-- Card header -->
            <div class="card-header">
                <h3 class="mb-0">Edit Profile Details</h3>
                <p class="mb-0">
                    You have full control to manage your own account setting.
                </p>
               
            </div>
            <!-- Card body -->
            <form action="{{ route('student.profile.update', $user->id) }}" id="profileEdit" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="d-lg-flex align-items-center justify-content-between">
                        <div>
                            <label for="" class="d-block form-label">Select Profile Image (Pleae Upload a square
                                size Image)</label>
                            <input type="file" id="fileId" class="form-control uploadImage btn btn-outline-primary btn-sm" name="image">
                            <div id="imageContainerComplainReply" style="width: 100px; height: auto;"><img src="" style="max-width: 100%; height: auto;"></div>
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-0">Personal Details</h4>
                        <p class="mb-4">
                            <span class="text-danger fw-bold">*</span> Requred Field
                        </p>
                        <!-- Form -->
                        <div class="row gx-3">
                            <!-- First name -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="name">Full Name <span class="text-danger fw-bold">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Full Name" value="{{ $user->name ?? old('name') }}" required>
                                @error('name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                           
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="gender">Gender <span class="text-danger fw-bold">*</span></label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="others" {{ old('gender', $user->gender) == 'others' ? 'selected' : '' }}>Others</option>
                                </select>
                                @error('gender')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="blood_group">Blood Group</label>
                                <select class="form-control" name="blood_group" id="blood_group">
                                    <option value="" class="radio-option bg-white" selected="">Select Blood Group</option>
                                    <option value="A+" {{ old('blood_group', $user->blood_group) == 'A+' ? 'selected' : '' }} class="radio-option bg-white">A+</option>
                                    <option value="A-" {{ old('blood_group', $user->blood_group) == 'A-' ? 'selected' : '' }} class="radio-option bg-white">A-</option>
                                    <option value="B+" {{ old('blood_group', $user->blood_group) == 'B+' ? 'selected' : '' }} class="radio-option bg-white">B+</option>
                                    <option value="B-" {{ old('blood_group', $user->blood_group) == 'B-' ? 'selected' : '' }} class="radio-option bg-white">B-</option>
                                    <option value="O+" {{ old('blood_group', $user->blood_group) == 'O+' ? 'selected' : '' }} class="radio-option bg-white">O+</option>
                                    <option value="O-" {{ old('blood_group', $user->blood_group) == 'O-' ? 'selected' : '' }} class="radio-option bg-white">O-</option>
                                    <option value="AB+" {{ old('blood_group', $user->blood_group) == 'AB+' ? 'selected' : '' }} class="radio-option bg-white">AB+</option>
                                    <option value="AB-" {{ old('blood_group', $user->blood_group) == 'AB-' ? 'selected' : '' }} class="radio-option bg-white">AB-</option>
                                   </select>
                                @error('blood_group')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Last name -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="phone">Contact No (আপনার ফোন নাম্বার) <span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $user->phone ?? old('phone') }}" placeholder="01* ** *** ***" required>
                                @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Phone -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="others_phone">Others Contact No (অন্য ফোন নাম্বার)<span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="others_phone" name="others_phone" class="form-control @error('others_phone') is-invalid @enderror" placeholder="01* ** *** ***" value="{{ $user->others_phone ?? old('others_phone') }}" required>
                                @error('others_phone')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Birthday -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="father_name">Father’s Name (বাবার নাম) <span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="father_name" name="father_name" class="form-control @error('father_name') is-invalid @enderror" placeholder="Father Name" value="{{ $user->father_name ?? old('father_name') }}" required>
                                @error('father_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Address -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="mother_name">Mother’s Name (মায়ের নাম)<span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="mother_name" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror" placeholder="Mother Name" value="{{ $user->mother_name ?? old('mother_name') }}" required>
                                @error('mother_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="house">House No / Village (বাড়ির নাম্বার / গ্রামের নাম )<span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="house" name="house" class="form-control @error('house') is-invalid @enderror" placeholder="House No / Village" value="{{ $user->house ?? old('house') }}" required>
                                @error('house')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="post_office">Post Office ( পোস্ট অফিস  )<span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="post_office" name="post_office" class="form-control @error('post_office') is-invalid @enderror" placeholder="Post Office" value="{{ $user->post_office ?? old('post_office') }}" required>
                                @error('post_office')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="thana">Your Thana(আপনার থানা)<span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="thana" name="thana" class="form-control @error('thana') is-invalid @enderror" placeholder="Your Thana" value="{{ $user->thana ?? old('thana') }}" required>
                                @error('thana')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- State -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="district">Your District (আপনার জেলা) <span class="text-danger fw-bold">*</span></label>
                                <input type="text" id="district" name="district" class="form-control @error('district') is-invalid @enderror" placeholder="Your District" value="{{ $user->district ?? old('district') }}" required>
                                @error('district')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            

                            <!-- Country -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="institute">Name of School(আপনার স্কুলের নাম) </label>
                                <input type="text" id="institute" name="institute" class="form-control @error('institute') is-invalid @enderror" placeholder="Name of School" value="{{ $user->institute ?? old('institute') }}">
                                @error('institute')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="college">Name of College(আপনার কলেজের নাম) </label>
                                <input type="text" id="college" name="college" class="form-control @error('college') is-invalid @enderror" placeholder="Name of College" value="{{ $user->college ?? old('college') }}">
                                @error('college')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="university">Name Of Your University (আপনার বিশ্ববিদ্যালয়ের নাম) </label>
                                <input type="text" id="university" name="university" class="form-control @error('university') is-invalid @enderror" placeholder="Name Of Your University" value="{{ $user->university ?? old('university') }}">
                                @error('university')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="national_id">Your NID Number ( জাতীয় পরিচয়পত্রের নাম্বার)</label>
                                <input type="text" id="national_id" name="national_id" class="form-control @error('national_id') is-invalid @enderror" placeholder="National Id Number" value="{{ $user->national_id ?? old('national_id') }}">
                                @error('national_id')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="nationality">Your Nationality (আপনার জাতীয়তা) </label>
                                <input type="text" id="nationality" name="nationality" class="form-control @error('nationality') is-invalid @enderror" placeholder="Your Nationality" value="{{ $user->nationality ?? old('nationality') }}">
                                @error('nationality')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="dob">Date Of Birth <span class="text-danger fw-bold">*</span></label>
                                <input type="date" id="dob" name="dob" class="form-control @error('dob') is-invalid @enderror" placeholder="Date Of Birth" value="{{ isset($user->dob) ? \Illuminate\Support\Carbon::parse($user->dob)->format('Y-m-d') : old('dob') }}" required>
                                @error('dob')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label" for="ambition">Your Ambition in Life ( জীবনে কি হতে চাও) </label>
                                <input type="text" id="ambition" name="ambition" class="form-control @error('ambition') is-invalid @enderror" placeholder="Your Ambition in Life" value="{{ $user->ambition ?? old('ambition') }}">
                                @error('ambition')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                                
                            @foreach($userActivities as $key => $userActivitie)
                            <div class="dropdown mobile-device">
                                <a class="form-control">Select Extracurricular Activities</a>
                                <div class="dropdown-content">
                                <!-- Sports and Athletics -->
                                <div class="category-header">Sports and Athletics</div>
                                <label><input type="checkbox" class="activity" value="Cricket" {{ in_array('Cricket', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Cricket</label>
                                <label><input type="checkbox" class="activity" value="Football" {{ in_array('Football', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Football</label>
                                <label><input type="checkbox" class="activity" value="Badminton" {{ in_array('Badminton', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Badminton</label>
                                <label><input type="checkbox" class="activity" value="Volleyball" {{ in_array('Volleyball', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Volleyball</label>
                                <label><input type="checkbox" class="activity" value="Swimming" {{ in_array('Swimming', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Swimming</label>
                                <label><input type="checkbox" class="activity" value="Table Tennis" {{ in_array('Table Tennis', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Table Tennis</label>
                                <label><input type="checkbox" class="activity" value="Tennis" {{ in_array('Tennis', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Tennis</label>
                                <label><input type="checkbox" class="activity" value="Basketball" {{ in_array('Basketball', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Basketball</label>
                                <label><input type="checkbox" class="activity" value="Rugby" {{ in_array('Rugby', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Rugby</label>
                                <label><input type="checkbox" class="activity" value="Chess (Competitive)" {{ in_array('Chess (Competitive)', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Chess (Competitive)</label>
                                
                                <!-- Cultural Activities -->
                                <div class="category-header">Cultural Activities</div>
                                <label><input type="checkbox" class="activity" value="Music and Dance" {{ in_array('Music and Dance', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Music and Dance (Traditional and Modern)</label>
                                <label><input type="checkbox" class="activity" value="Drama and Theatre" {{ in_array('Drama and Theatre', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Drama and Theatre</label>
                                <label><input type="checkbox" class="activity" value="Art and Craft" {{ in_array('Art and Craft', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Art and Craft Competitions</label>
                                <label><input type="checkbox" class="activity" value="Folk Music and Dance" {{ in_array('Folk Music and Dance', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Folk Music and Dance</label>
                                <label><input type="checkbox" class="activity" value="Film and Video Production" {{ in_array('Film and Video Production', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Film and Video Production</label>
                                <label><input type="checkbox" class="activity" value="Cultural Exchange" {{ in_array('Cultural Exchange', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Cultural Exchange Programs</label>
                                <label><input type="checkbox" class="activity" value="Fashion Design" {{ in_array('Fashion Design', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Fashion Design and Textile Arts</label>
                                
                                <!-- Debating and Public Speaking -->
                                <div class="category-header">Debating and Public Speaking</div>
                                <label><input type="checkbox" class="activity" value="Debating (Bengali &amp; English)" {{ in_array('Debating (Bengali &amp; English)', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Debating (Bengali &amp; English)</label>
                                <label><input type="checkbox" class="activity" value="Public Speaking" {{ in_array('Public Speaking', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Public Speaking and Elocution</label>
                                <label><input type="checkbox" class="activity" value="Mock Trial" {{ in_array('Mock Trial', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Mock Trial Competitions</label>
                                <label><input type="checkbox" class="activity" value="Poetry Slams" {{ in_array('Poetry Slams', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Poetry Slams</label>
                                
                                <!-- Science and Technology -->
                                <div class="category-header">Science and Technology</div>
                                <label><input type="checkbox" class="activity" value="Science Fairs" {{ in_array('Science Fairs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Science Fairs</label>
                                <label><input type="checkbox" class="activity" value="Robotics and Programming" {{ in_array('Robotics and Programming', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Robotics and Programming Clubs</label>
                                <label><input type="checkbox" class="activity" value="Math Olympiads" {{ in_array('Math Olympiads', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Math Olympiads</label>
                                <label><input type="checkbox" class="activity" value="Physics Olympiads" {{ in_array('Physics Olympiads', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Physics Olympiads</label>
                                <label><input type="checkbox" class="activity" value="Biology Olympiads" {{ in_array('Biology Olympiads', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Biology Olympiads</label>
                                <label><input type="checkbox" class="activity" value="General Olympiads" {{ in_array('General Olympiads', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> General Olympiads</label>
                                <label><input type="checkbox" class="activity" value="Astronomy Clubs" {{ in_array('Astronomy Clubs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Astronomy Clubs</label>
                                <label><input type="checkbox" class="activity" value="Environmental Science" {{ in_array('Environmental Science', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Environmental Science Clubs</label>
                                <label><input type="checkbox" class="activity" value="3D Printing and Design" {{ in_array('3D Printing and Design', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> 3D Printing and Design</label>
                                
                                <!-- Social and Volunteer Activities -->
                                <div class="category-header">Social and Volunteer Activities</div>
                                <label><input type="checkbox" class="activity" value="Community Service" {{ in_array('Community Service', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Community Service (Scouts, Red Crescent, NGOs)</label>
                                <label><input type="checkbox" class="activity" value="Environmental Initiatives" {{ in_array('Environmental Initiatives', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Environmental Initiatives (Tree Planting, Clean-Up Drives)</label>
                                <label><input type="checkbox" class="activity" value="Blood Donation" {{ in_array('Blood Donation', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Blood Donation Drives</label>
                                <label><input type="checkbox" class="activity" value="Social Entrepreneurship" {{ in_array('Social Entrepreneurship', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Social Entrepreneurship</label>
                                <label><input type="checkbox" class="activity" value="Senior Citizen Assistance" {{ in_array('Senior Citizen Assistance', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Senior Citizen Assistance Programs</label>
                                
                                <!-- Writing and Literature -->
                                <div class="category-header">Writing and Literature</div>
                                <label><input type="checkbox" class="activity" value="Essay Writing and Poetry" {{ in_array('Essay Writing and Poetry', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Essay Writing and Poetry Competitions</label>
                                <label><input type="checkbox" class="activity" value="Reading and Book Clubs" {{ in_array('Reading and Book Clubs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Reading and Book Clubs</label>
                                <label><input type="checkbox" class="activity" value="Creative Writing Workshops" {{ in_array('Creative Writing Workshops', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Creative Writing Workshops</label>
                                <label><input type="checkbox" class="activity" value="Blogging and Digital Content" {{ in_array('Blogging and Digital Content', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Blogging and Digital Content Creation</label>
                                <label><input type="checkbox" class="activity" value="Literary Magazine Publications" {{ in_array('Literary Magazine Publications', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Literary Magazine Publications</label>
                                
                                <!-- Religious and Moral Activities -->
                                <div class="category-header">Religious and Moral Activities</div>
                                <label><input type="checkbox" class="activity" value="Quran Recitation" {{ in_array('Quran Recitation', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Quran Recitation</label>
                                <label><input type="checkbox" class="activity" value="Gita Study" {{ in_array('Gita Study', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Gita Study Sessions</label>
                                <label><input type="checkbox" class="activity" value="Bible Study" {{ in_array('Bible Study', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Bible Study Groups</label>
                                <label><input type="checkbox" class="activity" value="Tripitaka Study" {{ in_array('Tripitaka Study', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Tripitaka Study and Discussions</label>
                                <label><input type="checkbox" class="activity" value="Moral Education" {{ in_array('Moral Education', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Moral Education Programs</label>
                                <label><input type="checkbox" class="activity" value="Interfaith Dialogue" {{ in_array('Interfaith Dialogue', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Interfaith Dialogue Groups</label>
                                <label><input type="checkbox" class="activity" value="Charity and Humanitarian Work" {{ in_array('Charity and Humanitarian Work', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Charity and Humanitarian Work</label>
                                
                                <!-- Photography and Media -->
                                <div class="category-header">Photography and Media</div>
                                <label><input type="checkbox" class="activity" value="Photography Clubs" {{ in_array('Photography Clubs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Photography Clubs</label>
                                <label><input type="checkbox" class="activity" value="Media and Journalism" {{ in_array('Media and Journalism', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Media and Journalism (School/University Publications)</label>
                                <label><input type="checkbox" class="activity" value="Film Clubs" {{ in_array('Film Clubs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Film Clubs</label>
                                <label><input type="checkbox" class="activity" value="Digital Arts and Graphic Design" {{ in_array('Digital Arts and Graphic Design', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Digital Arts and Graphic Design</label>
                                <label><input type="checkbox" class="activity" value="Journalism and News Reporting" {{ in_array('Journalism and News Reporting', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Journalism and News Reporting</label>
                                
                                <!-- Student Leadership -->
                                <div class="category-header">Student Leadership</div>
                                <label><input type="checkbox" class="activity" value="Student Councils" {{ in_array('Student Councils', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Student Councils</label>
                                <label><input type="checkbox" class="activity" value="Model United Nations" {{ in_array('Model United Nations', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Model United Nations (MUN) Conferences</label>
                                <label><input type="checkbox" class="activity" value="Peer Mentoring" {{ in_array('Peer Mentoring', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Peer Mentoring and Tutoring</label>
                                <label><input type="checkbox" class="activity" value="Organizing School Events" {{ in_array('Organizing School Events', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Organizing School/University Events</label>
                                <label><input type="checkbox" class="activity" value="Leadership Training" {{ in_array('Leadership Training', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Leadership Training Programs</label>
                                
                                <!-- Miscellaneous Hobbies -->
                                <div class="category-header">Miscellaneous Hobbies</div>
                                <label><input type="checkbox" class="activity" value="Video Gaming and Esports" {{ in_array('Video Gaming and Esports', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Video Gaming and Esports</label>
                                <label><input type="checkbox" class="activity" value="Cycling and Adventure Clubs" {{ in_array('Cycling and Adventure Clubs', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Cycling and Adventure Clubs</label>
                                <label><input type="checkbox" class="activity" value="Gardening and Horticulture" {{ in_array('Gardening and Horticulture', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Gardening and Horticulture Clubs</label>
                                <label><input type="checkbox" class="activity" value="DIY and Crafting" {{ in_array('DIY and Crafting', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> DIY and Crafting Clubs</label>
                                <label><input type="checkbox" class="activity" value="Martial Arts" {{ in_array('Martial Arts', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Martial Arts (Karate, Taekwondo)</label>
                                <label><input type="checkbox" class="activity" value="Chess" {{ in_array('Chess', $userActivitie->extracurricularActivities->pluck('extracurricular_activities')->toArray()) ? 'checked' : '' }}> Chess</label>
                                
                                </div>
                                <div class="selected-items mb-3"></div>
                            </div>
                            @endforeach

                            <div class="col-3">
                                <div style="text-align: right !important;">
                                    <img id="loading-on-reply" src="{{ asset('img/VAyR.gif') }}" alt="">
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <!-- Button -->
                                <button class="btn btn-success" id="disableEnableBtn" type="submit">
                                    Update Profile
                                </button>
                            </div>

                            {{-- <div style="text-align: right !important;">
                                    <img id="loading-spinner" src="{{ asset('img/VAyR.gif') }}" alt="" style="height: 40px; width: 40px;">
                        </div> --}}
                    </div>
                </div>
        </div>
        </form>

    </div>
</div>
</div>
@endsection

@section('script')
<script>
    $('#fileId').on('change', function(event) {
        event.preventDefault();

        const file = event.target.files[0]; // Use 'event' consistently

        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                event.preventDefault();
                // Create an image element and set its source
                const img = document.createElement('img');
                img.src = event.target.result;
                img.style.maxWidth = '100%'; // Adjust styling as needed
                img.style.height = 'auto';
                // Append the image to the container
                $('#imageContainerComplainReply').empty();
                $('#imageContainerComplainReply').append(img);
            };
            reader.readAsDataURL(file);
        }
    })



    $(document).on('focusout', '#email', function() {
        const checkEmail = $(this).val();
        $.ajax({
            url: '{{ route('student.check.enrole.mail') }}'
            , type: 'get'
            , data: {
                checkEmail: checkEmail
            , }
            , success: function(data) {

                if (data.disable == 1) {
                    $('.emailValidation').html(data.message);
                    $("#disableEnableBtn").prop("disabled", true);

                } else {
                    $('.emailValidation').html(data.message);
                    $("#disableEnableBtn").prop("disabled", false);
                }

            }
        , });

    });

    // function onFileUpload(fromData, fileUploadPercentage, ) {

    //     let url = 'file/up';


    //     let config = {
    //         headers: {
    //             'content-type': 'multipart-form/data'
    //         },
    //         onUploadProgress: function(progressEvent) {

    //             let upMB = (progressEvent.loaded / (1024 * 1024)).toFixed(2);

    //             let upPercn = (progressEvent.loaded * 100) / progressEvent.total.toFixed(2);
    //             fileUploadPercentage.html(upPercn + '%');
    //         }
    //     }

    // }

    $(document).on('submit', '#profileEdit', function() {
        document.getElementById('loading-on-reply').style.display = 'inline';
    });

    const checkboxes = document.querySelectorAll('.activity');
        const selectedItems = document.querySelector('.selected-items');

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
            const selected = Array.from(checkboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.value);
            
            selectedItems.innerHTML = selected.map(item => `<span class="btn btn-sm btn-primary my-2 mx-2">${item} <input type="hidden" name="extracurricular_activities[]" value="${item}"> </span>`).join('');
            });
        });



</script>
@endsection
