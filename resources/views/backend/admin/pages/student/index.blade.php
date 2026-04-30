@extends('backend.admin.layouts.app')
@section('title', $title)
@section('content')



<div id="popup" class="popup">
    <span class="close-btn" id="close-btn">&times;</span>
    <img class="popup-content" id="popup-img" src="">
</div>
{{-- popup Image End --}}
<style>
    /* Styles for the popup container */
    .popup {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0 !important;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }


    .popup-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;

    }

    .close-btn {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }


    /* Styles for the popup container */


    /* Styles for the popup container */
    .popup {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }

    /* Center the popup image */
    .popup-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        /* Center the image */
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        max-height: 80%;
        object-fit: contain;
        /* Maintain aspect ratio */
    }

    /* Close button */
    .close-btn {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .popup-content {
            width: 90%;
            /* Slightly smaller width for mobile */
            max-width: 90%;
            max-height: 70%;
        }
    }

</style>



<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-white border shadow text-center">
                <div class="card-body">
                    <h1>{{ $title }}</h1>
                    <h5>Course Name : {{ $course->title }}</h5>
                </div>
            </div>
        </div>
    </div>


    <div style="text-align: center; width: 80%; margin: 0 auto;">
        <div class="row">
            <div class="col my-2">
                <h1>Select Course</h1>
                <select class="form-select" aria-label="Default select example" id="courseSelect">
                    <option selected disabled>Select Course</option>
                    @foreach ($courses as $data)
                    <option value="{{ route('admin.course.courseselect', $data->id) }}" {{ isset($course) && $course->id == $data->id ? 'selected' : '' }}>
                        {{ $data->title }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

   
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }} <span class="badge badge-success-lighten">{{ $course->count() }}</span></h3>
                        <a href="{{ url()->previous() }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a> &nbsp; &nbsp;
                        <a href="{{ route('admin.courier.index') }}" class="btn btn-primary btn-sm float-end"> Download Courier Address</a> &nbsp; &nbsp;

                        <a href="{{ route('admin.download.courier.excel') }}" class="btn btn-info btn-sm"> Download Exel for  Courier </a>

                        @can('Student.Dashboard_Download')
                        <a href="{{ route('admin.student.database-download') }}" style="margin-right: 10px;" class="btn btn-success btn-sm float-end"><i class="mdi mdi-download"></i>Download Database</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                                <tr>
                                    <th>SL No</th>
                                    <th class="text-center">Student Name</th>
                                    <th class="text-center">Photo</th>
                                    <th class="text-center">Student Id</th>
                                    <th>Email ID</th>
                                    @if(Auth::user()->type == 'super_admin')
                                    <th>Password</th>
                                    @endif
                                    <th>Father’s Name</th>
                                    <th>Mother’s Name</th>
                                    <th>Contact No</th>
                                    <th>Other's Contact No</th>
                                    <th>Blood Group</th>
                                    <th>School Name</th>
                                    <th>College Name</th>
                                    <th>University Name</th>
                                    <th>Payment Method</th>
                                    <th>Payment Number</th>
                                    <th>Payment Date</th>
                                    <th>Joining Date</th>
                                    <th>Offer Name</th>
                                    <th>Coupon</th>
                                    <th>Discount</th>
                                    <th>Paid Amount</th>
                                    <th>Transition Id</th>
                                    <th>Address(Thana)</th>
                                    <th>Address (District)</th>
                                    <th>Gender</th>
                                    <th>Date of Birth</th>
                                    <th>NID No:</th>
                                    <th>Passport No:</th>
                                    <th>Extracurricular Activities:</th>
                                    <th>Device Limitation</th>
                                    <th>Login Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($course->users as $student)
                                <p style="display: none;">
                                    {{ $paymentMethod = App\Models\Payment::where('user_id', $student->id)->where('course_id',$course->id)->first() }}

                                    {{ $userIpInfos = App\Models\UserIp::where('user_id', $student->id)->get() }}
                                </p>
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->name ?? '' }}</td>
                                    <td> <img id="profileImage{{ $student->id }}" class="img-fluid" src="{{ asset($student->image) }}" alt=""></td>
                                    <td>{{ $student->unique_id }}</td>
                                    <td>{{ $student->email ?? '' }}</td>
                                    @if(Auth::user()->type == 'super_admin')
                                    <td>{{ $student->password_text ?? '' }}</td>
                                    @endif
                                    <td>{{ $student->father_name ?? '' }}</td>
                                    <td>{{ $student->mother_name ?? '' }}</td>
                                    <td>{{ $student->phone ?? '' }}</td>
                                    <td>{{ $student->others_phone ?? '' }}</td>
                                    <td>{{ $student->blood_group ?? '' }}</td>
                                    <td>{{ $student->institute ?? '' }}</td>
                                    <td>{{ $student->college ?? '' }}</td>
                                    <td>{{ $student->university ?? '' }}</td>
                                    <th>{{ $paymentMethod->method }}</th>
                                    <th>{{ $paymentMethod->number }}</th>
                                    <th>{{ $paymentMethod->created_at->format('d-m-Y / h:s i A') }}</th>
                                    <th>{{ $student->created_at->format('d-m-Y / h:s i A') }}</th>
                                    <th>{{ $paymentMethod->offer }}</th>
                                    <th>{{ $paymentMethod->coupon }}</th>
                                    <th>{{ $paymentMethod->discount }}</th>
                                    <th>{{ $paymentMethod->amount }}</th>
                                    <th>{{ $paymentMethod->transition_id }}</th>
                                    <td>{{ $student->thana ?? '' }}</td>
                                    <td>{{ $student->district ?? '' }}</td>
                                    <td>{{ $student->gender ?? '' }}</td>
                                    <td>{{ $student->dob ?? '' }}</td>
                                    <td>{{ $student->national_id ?? '' }}</td>
                                    <td>{{ $student->passport_number ?? '' }}</td>
                                    @php
                                    $extracurricularActivities = App\Models\ExtracurricularActivities::where('user_id', $student->id)->get();
                                    @endphp
                                    <td>
                                        @if($extracurricularActivities->isNotEmpty())

                                        <div style="display: grid;">
                                            @foreach ($extracurricularActivities as $extracurricularActivity)
                                            <p>{{ $extracurricularActivity->extracurricular_activities }}</p>
                                            @endforeach

                                            <!-- Add more buttons as needed -->
                                        </div>
                                        @endif
                                    </td>
                                    <td>{{ $student->device_limitation ?? '' }}</td>
                                    <td>
                                        @if($userIpInfos->isNotEmpty())
                                        @foreach ($userIpInfos as $key => $ipInfo)
                                        <div class="card mt-2" style="width: 100%; border-radius: 20%;">
                                            {{-- {{ dd($ipInfo) }} --}}
                                            @php
                                            $deviceInfo = json_decode($ipInfo->devide_info, true); // Decode as an associative array
                                            $userAgent = json_decode($ipInfo->user_agent, true); // Decode as an associative array
                                            $locationInfo = json_decode($ipInfo->location, true); // Decode as an associative array
                                            $browser = $deviceInfo['browser'] ?? 'Unknown Browser';
                                            $city = $locationInfo['city'] ?? 'Unknown Browser';
                                            $loc = $locationInfo['loc'] ?? 'Unknown Browser';
                                            $country = $locationInfo['country'] ?? 'Unknown Browser';
                                            @endphp
                                            <div class="card-body">
                                                <h5 class="card-title">IP : {{ $ipInfo->ip_address }}</h5>
                                                <h5 class="card-title">Platform : {{ $deviceInfo['platform'] ?? 'Unknown Browser' }}</h5>
                                                <h5 class="card-title">Browser : {{ $browser }}</h5>
                                                <h5 class="card-title">Device Model : {{ $userAgent['device_model'] ?? 'Unknown Browser' }}</h5>
                                                <h5 class="card-title">Location : {{ $city }}</h5>
                                                <h5 class="card-title">Post Code : {{ $locationInfo['postal'] ?? 'Unknown Browser' }}</h5>
                                                <h5 class="card-title">Country : {{ $country }}</h5>
                                                <h5 class="card-title">Internet Use : {{ $locationInfo['org'] ?? 'Unknown Browser' }}</h5>
                                                <h5 class="card-title">Last Login : {{ $ipInfo->last_login->diffForhumans() }} </h5>
                                                <a href="https://www.google.com/maps?q={{ $loc ?? 'N/A' }}" target="_blank"><img src="{{ asset('images/icon/map.png') }}" alt="" style="height: 50px; width: auto;"></a>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('script')
    <script>
        $(document).ready(function() {
            $('#datatable-buttons').DataTable({
                dom: 'Bfrtip'
                , buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        });



        $(document).on("click", "[id^=profileImage]", function(event) {
            event.preventDefault();
            const showPopupId = $(this).attr("id").replace("profileImage", "");
            const showPopup = $(this).attr("id").replace("popup", "");
            const $popup = $('#popup');
            const $popupImg = $('#popup-img');
            const $closeBtn = $('#close-btn');
            $popup.show();
            $popupImg.attr('src', $(this).attr('src'));

        })


        $(document).ready(function() {
            const $thumbnail = $('#profilePicture');
            const $popup = $('#popup');
            const $popupImg = $('#popup-img');
            const $closeBtn = $('#close-btn');
            // Open popup
            $thumbnail.on('click', function() {
                $popup.show();
                $popupImg.attr('src', $(this).attr('src'));
            });

            // Close popup
            $closeBtn.on('click', function() {
                $popup.hide();
            });

            // Close popup when clicking outside the image
            $(window).on('click', function(event) {
                if ($(event.target).is($popup)) {
                    $popup.hide();
                }
            });
        });

        document.getElementById('courseSelect').addEventListener('change', function() {
            let url = this.value;
            if (url) {
                window.location.href = url;
            }
        });

    </script>
    @endsection
