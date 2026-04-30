@extends('frontend.v2.pages.student.layout.student_layout')
@section('student_content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3 class="text-white bg-primary text-center">My Verified Devices (Devices and Browsers)</h3>

            <p style="text-align: justify !important; font-size: 16px;"> <span style="color: red;"> Super Alert : </span> <span style="color: black;">  আপনি যে Web Browser টি Verify করেছেন তার History, Cookies,  Session বা এই জাতীয় ব্রাউজিং তথ্য কোন অবস্থাতেই Delete করবেন না। Delete করার সাথে সাথেই আপনার Device Unverified হয়ে যাবে। আপনি আর নতুন ডিভাইস অ্যাড করতে পারবেন না। এই জাতীয় ভুল যদি হয়, তবে আমাদের অফিসে সাপোর্ট টিমের সাথে কথা বলে দরখাস্ত জমা দিয়ে নতুন ডিভাইস ভেরিফাই করাতে পারবেন । </span></p>
        </div>
    </div>
</div>
<div class="col-lg-9 col-md-9 col-12 col9">
    <div class="row mt-5">
            
        @foreach($profileDevices as $ipInfo)
        @php
        $deviceInfo = json_decode($ipInfo->devide_info, true); // Decode as an associative array
        $userAgent = json_decode($ipInfo->user_agent, true); // Decode as an associative array
        $locationInfo = json_decode($ipInfo->location, true); // Decode as an associative array
        $browser = $deviceInfo['browser'] ?? '';
        $city = $locationInfo['city'] ?? '';
        $loc = $locationInfo['loc'] ?? '';
        $country = $locationInfo['country'] ?? '';
       @endphp


        <div class="col-lg-4 col-md-4 col-12" style="border-radius: 20%;">
            <div class="card  mb-4 card-hover">
                <div class="card-body">
                    <ul class="mb-3  list-inline">IP Address : {{ $ipInfo->ip_address ?? '' }}</ul>
                    <ul class="mb-3  list-inline">Device Model  : {{  $userAgent['device_model'] ?? '' }}</ul>
                    <ul class="mb-3  list-inline">Operating System : {{ $deviceInfo['platform'] ?? '' }}</ul>
                    <ul class="mb-3  list-inline">Browser : {{ $deviceInfo['browser'] ?? '' }}</ul>
                    <ul class="mb-3  list-inline">Country : {{ $country ?? '' }}</ul>
                    <ul class="mb-3  list-inline">Last Login : {{ $ipInfo->last_login->diffForhumans() ?? '' }}</ul>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

