@php
$user = App\Models\User::with(
'approvedCourses',
'approvedCourses.courseDetails:id,course_id,enrollment_validity',
)->findOrFail(Auth::id());


$userCourse = App\Models\Enrole::where('user_id', $user->id)
->where('course_id', courseId())
->where('status', 'approve')
->get();
@endphp
@foreach ($userCourse as $userCoursePermission)
@if ($userCoursePermission->is_suspend == 1)
<small class="text-danger text-center">You are Suspended from this course. Please contact with office.</small>
@endif
@endforeach
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ensiner | Community Post</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/Ensiner_Admin_logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/') }}frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link href="{{ asset('/') }}frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/fonts/font-awesome/all.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">


    <style>
        body {
            background-color: #f0f2f5;
        }

        .create-post {
            background-color: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .create-post img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .create-post textarea {
            width: 100%;
            border: none;
            background-color: #f0f2f5;
            border-radius: 10px;
            padding: 10px;
            resize: none;
        }

        .create-post textarea:focus {
            outline: none;
            background-color: #e9ecef;
        }

        .post-card {
            background-color: white;
            border-radius: 12px;
            padding: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }


        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .post-header img {
            border-radius: 50%;
            width: 45px;
            height: 45px;
            margin-right: 15px;
        }

        .post-content img {
            width: 100%;
            /* border-radius: 12px; */
            margin-top: 0px !important;
        }

        .post-actions {
            display: flex;
            justify-content: space-around;
            margin-top: 1px;
            border-top: 1px solid #eaeaea;
            padding-top: 5px;
            margin-bottom: 0px;
        }

        .post-actions a {
            text-decoration: none;
            color: #6c757d;
            font-size: 1.1rem;
        }

        .post-actions a:hover {
            color: #007bff;
        }

        .nav-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 14px;
            color: black;
        }

        .nav-icon img {
            width: 30px;
            height: 30px;
        }


        .dropdown-toggle::after {
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            content: "";
            border-top: 0px solid !important;
            border-right: 0px solid transparent !important;
            border-bottom: 0 !important;
            border-left: 0px solid transparent !important;
        }

        @media (min-width: 1024px) {
            .desktop-device {
                width: 35%;
                margin: auto;
            }
        }


        .create-post {
            background-color: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .create-post .textarea-container {
            display: flex;
            align-items: center;
            position: relative;
        }

        .create-post textarea {
            width: 100%;
            border: none;
            background-color: #f0f2f5;
            border-radius: 10px;
            padding: 10px;
            resize: none;
        }

        .create-post textarea:focus {
            outline: none;
            background-color: #e9ecef;
        }

        .create-post .image-icon {
            position: absolute;
            right: 10px;
            top: 10px;
            cursor: pointer;
            color: #888;
        }

        .image-preview-container {
            margin-top: 15px;
            display: flex;
            flex-wrap: wrap;
        }

        .image-preview {
            display: inline-block;
            margin-right: 5px;
            margin-bottom: 5px;
            position: relative;
        }

        .image-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .remove-image {
            position: absolute;
            top: 0;
            right: 0;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .more-images-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
        }

        textarea {
            overflow: hidden;
            resize: none;
            transition: height 0.2s ease;
            /* Smooth height adjustment */
        }


        /* Reaction Design Start  */

        .reaction-list {
            width: 100% !important;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .reaction-header {
            border-bottom: 1px solid #ddd;
            padding: 10px 15px;
        }

        .reaction-header span {
            margin-right: 5px;
            font-weight: bold;
        }

        .reaction-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .reaction-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .reaction-item .btn {
            margin-left: auto;
        }

        /* Reaction Design end  */

        .reaction-container {
            display: flex;
            gap: 37px;
        }

        .reaction-container span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

    </style>


    <link rel="stylesheet" href="{{ asset('frontend/css/commentreplystyle.css') }}">

    <style>
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .video-active {
            color: #fff;
        }

        .video-active .border-1 {
            border: 1px solid #fff !important;
            color: #fff;
        }

        .video-active .float-end {
            border: 1px solid #fff !important;
        }

        .video-details a {
            -webkit-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            -moz-box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            box-shadow: 0px 0px 8px -2px rgba(0, 0, 0, 1);
            border-radius: 5px;
            padding: 10px !important;
        }

        @media only screen and (max-width: 992px) {
            .student_video_content {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }

            .single_video .paid_video {
                padding-left: 0;
                padding-right: 0;
            }

            .video_title {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .responsive_student_sidebar {
                padding-left: 1.2rem !important;
                padding-right: 1.2rem !important;
            }

            .comment__actions {
                gap: 10px !important;
            }
        }

        .user {
            flex: 0 0 var(--size);
            width: var(--size);
            height: var(--size);
            background-color: lightgrey;
            border-radius: 50%;
        }

        .comment {
            --size: 2rem;
            position: relative;
            display: flex;
            gap: 0.5rem;
        }

        .comment p {
            font-family: "Flow Circular", sans-serif;
            color: #9a9a9a;
        }

        @container style(--depth: 1) or style(--depth: 2) {
            .comment {
                --size: 1.5rem;
            }
        }

        .comment__actions {
            display: flex;
            gap: 1rem;
            padding-block: 4px;
            -webkit-padding-start: 1rem;
            padding-inline-start: 1rem;
        }

        .comment__actions a {
            text-decoration: none;
            color: #222;
            font-size: 14px;
            font-weight: bold;
        }

        .comment__body {
            background-color: #f0f2f5;
            padding: 0.5rem;
            border-radius: 15px;
        }

        .comment__body>*+* {
            /* margin-top: 0.5rem; */
            margin-top: 0px !important;
        }

        @container style(--depth: 0) {
            li:has(ul)>.comment {
                position: relative;
            }

            li:has(ul)>.comment:before {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: calc(var(--size) + 8px);
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--depth: 1) {
            li:has(ul)>.comment {
                position: relative;
            }

            li:has(ul)>.comment:before {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: calc(var(--size) + 8px);
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--depth: 1) {
            li:not(:last-child) {
                position: relative;
            }

            li:not(:last-child):before {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: 0;
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }

            li {
                position: relative;
            }

            li:after {
                content: "";
                position: absolute;
                inset-inline-start: 15px;
                top: -2px;
                height: 20px;
                width: 28px;
                -webkit-border-start: 1px solid #bfbaba;
                border-inline-start: 1px solid #bfbaba;
                border-bottom: 1px solid #bfbaba;
                background: transparent;
                border-end-start-radius: 10px;
            }
        }

        @container style(--depth: 2) {
            li {
                position: relative;
            }

            li:after {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: -2px;
                height: 20px;
                width: 28px;
                -webkit-border-start: 1px solid #bfbaba;
                border-inline-start: 1px solid #bfbaba;
                border-bottom: 1px solid #bfbaba;
                background: transparent;
                border-end-start-radius: 10px;
            }

            li:not(:last-child):before {
                content: "";
                position: absolute;
                inset-inline-start: 12px;
                top: 0;
                bottom: 0;
                width: 1px;
                background: #bfbaba;
            }
        }

        @container style(--nested: true) {
            .comment {
                position: relative;
                padding-top: 0px !important;
            }

            li {
                -webkit-padding-start: 3rem;
                padding-inline-start: 3rem;
            }
        }

        .wrapper {
            max-width: 700px;
            margin: 1rem auto;
            padding: 1rem;
        }

        strong {
            font-weight: bold;
        }


        .alert {
            background-color: color-mix(in hsl, yellow 20%, white);
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        #loading-on-reply {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
        }

        #loading-on-reply-refresh {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
        }

        .comment__body {
            display: table !important;
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            height: auto;
        }

        .comment-margin {
            margin-left: 0px !important;
        }

        .wrapper {
            margin: 0 !important;
            padding: 0 !important;
        }

        .comment {
            margin: 0 !important;
            padding: 0 !important;
        }

        @container style(--nested: true) {
            li {
                -webkit-padding-start: 2rem !important;
                padding-inline-start: 2rem !important;
            }
        }

        @container style(--depth: 2) {
            li:after {
                width: 15px !important;
            }
        }

        @container style(--depth: 1) {
            li:after {
                width: 14px;
            }
        }


        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            /* Adjust size as per requirement */
            gap: 10px;
            /* Space between the images */
            width: 93% !important;
            margin: auto !important;
            /* Control overall width of the grid */
            /* max-width: 1200px; */
            /* Limit the maximum width */
        }

        .image-grid img {
            width: 100%;
            height: 100% !important;
            /* Fixed height */
            object-fit: cover;
            /* Make sure images fill the area */
            border-radius: 0px !important;
            /* Optional rounded corners */
            transition: transform 0.3s ease;
        }

        .image-grid img:hover {
            transform: scale(1.05);
            /* Add a hover effect */
        }

        .more-text {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            font-weight: bold;
            border-radius: 8px;
        }




        .image-row:first-child {
            grid-template-columns: repeat(2, 1fr);
            /* 2 columns for the first row */
        }

        .image-row:last-child {
            grid-template-columns: repeat(4, 1fr);
            /* 4 columns for the second row */
        }

        /* Common image styling */
        .image-grid img {
            width: 100%;
            height: 250px;
            /* Fixed height */
            object-fit: cover;
            border-radius: 8px;
            /* Optional rounded corners */
            transition: transform 0.3s ease;
        }

        .image-grid img:hover {
            transform: scale(1.05);
            /* Hover effect */

        }

        /* More images indicator styling */
        .more-images {
            position: relative;
            width: 100%;
            height: 250px;
            border-radius: 8px;
            overflow: hidden;
        }

        .more-images img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .more-text {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            font-weight: bold;
            border-radius: 8px;
        }

        @media (max-width: 767px) {
            .image-grid {
                width: 100% !important;
                /* Same 2 columns on mobile */
            }

            .imagePosition {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .image-grid img,
            .more-images {
                height: 100%;
                width: 100%;
                /* Smaller height on mobile for compact view */
            }

            .more-text {
                font-size: 1.5rem;
                /* Slightly smaller text for mobile */
            }

            .mobileSeaech {
                margin-top: 3px !important;
            }
        }



        .form-control {
            word-break: break-all;
            overflow-wrap: break-word;
            white-space: normal;
            max-width: 100%;
            overflow: hidden;
        }

        .nav-bar {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .nav-icon {
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .nav-icon:hover {
            transform: scale(1.1);
        }

        .nav-icon img {
            width: 25px;
            height: 25px;
            padding: 1px;
        }

        .nav-icon img a {
            font-size: 10px !important;
        }

        .nav-icon span {
            display: block;
            margin-top: 5px;
            font-size: 14px;
            color: #333;
        }

        .nav-link {
            text-decoration: none;
        }

        .search-bar {
            margin-top: 10px;
            text-align: center;
        }

        .search-bar input {
            width: 100%;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .menu {
            margin-top: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu ul {
            list-style-type: none;
            padding: 0;
        }

        .menu ul li {
            padding: 1px 0;
        }

        .menu ul li a {
            text-decoration: none;
            color: #333;
            font-size: 16px;
        }

        .menu ul li a:hover {
            color: #007bff;
        }

        .reaction-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .modal-body {
            max-height: calc(100vh - 200px);
            /* Adjust as needed for your design */
            overflow-y: auto;
        }


        .break-word {
            word-wrap: break-word;
            /* Legacy */
            overflow-wrap: break-word;
            /* Standard */
            word-break: break-word;
            /* Works well for justified text */
            white-space: normal;
            /* Ensures text wraps normally */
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

        .wrapper {
            max-width: 700px;
            margin: 1rem auto;
            padding: 1rem;
        }

        strong {
            font-weight: bold;
        }


        .alert {
            background-color: color-mix(in hsl, yellow 20%, white);
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        #loading-on-reply {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
        }

        #loading-on-reply-refresh {
            height: 40px;
            text-align: right;
            width: 40px;
            display: none;
        }

        .comment__body {
            display: table !important;
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            height: auto;
        }

        .comment-margin {
            margin-left: 0px !important;
        }

        .wrapper {
            margin: 0 !important;
            padding: 0 !important;
        }

        .comment {
            margin: 0 !important;
            padding: 0 !important;
        }

        @container style(--nested: true) {
            li {
                -webkit-padding-start: 2rem !important;
                padding-inline-start: 2rem !important;
            }
        }

        @container style(--depth: 2) {
            li:after {
                width: 15px !important;
            }
        }

        @container style(--depth: 1) {
            li:after {
                width: 14px;
            }
        }

        .card-body {
            width: 100% !important;
            padding: 0px !important;
        }

    </style>

    <style>
        .form-control {
            word-break: break-all;
            overflow-wrap: break-word;
            white-space: normal;
            max-width: 100%;
            overflow: hidden;
        }

        .container {
            max-width: 100%;
        }

        textarea,
        input[type="text"] {
            overflow: hidden;
            resize: none;
            transition: height 0.2s ease;
        }

        .editable-div {
            word-break: break-all;
            overflow-wrap: break-word;
            max-width: 100%;
            white-space: normal;
            resize: none;
        }

        ul,
        li {
            list-style: none !important;
            text-decoration: none !important;
        }

        .editable-div {
            height: auto !important;
        }

        .textareamessage {
            height: auto !important;
        }

        .post-actions a {
            font-size: 14px !important;
        }

        .textareaMessageData {
            max-height: 300px;
            overflow-y: auto;
            /* Enables vertical scrolling */
        }

        .icondesign {
            display: inline-flex;
            position: relative;
        }

        .icondesign span {
            display: inline-block;
            position: relative;
            margin-left: -7px; /* Adjust overlap */
            z-index: 1;
            border-radius: 50%; /* Makes icons circular */
            border: 2px solid white; /* Adds a clean border between overlaps */
        }
        .icondesign span:first-child {
            margin-left: 0; /* No overlap for the first icon */
        }



        
        .reaction-container {
            display: flex;
            align-items: center;
            position: relative;
        }

        .emoji-option {
            cursor: pointer;
            position: relative;
            transition: transform 0.2s ease-in-out;
        }

        .emoji-option:hover {
            transform: scale(1.1);
        }

        /* Reaction line */
        .selected-reaction-line {
            position: absolute;
            bottom: -5px; /* Adjust for proper alignment */
            height: 3px;
            background-color: rgb(19, 93, 95);
            width: 20px; /* Default width */
            transition: all 0.3s ease-in-out;
            display: none; /* Initially hidden */
        }

    </style>
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />


</head>

<body>
    <div class="desktop-device">

        <div class="mt-4" style="height: 70px !important;">
            <div class="d-flex justify-content-around align-items-center nav-bar">
                <!-- Home Icon -->
                <a href="{{ route('student.dashboard') }}" class="nav-link">
                    <div class="nav-icon text-center">
                        <img src="{{ asset('images/icon/home.png') }}" alt="Home Icon">
                        <span>Dashboard</span>
                    </div>
                </a>

                <!-- Search Icon -->
                <div class="nav-icon text-center" id="search-icon">
                    <img src="{{ asset('images/icon/search.png') }}" alt="Search Icon">
                    <span>Search</span>
                </div>

                <!-- My Posts Icon -->
                <a href="{{ route('student.post.index') }}" class="nav-link">
                    <div class="nav-icon text-center">
                        <img src="{{ asset('images/icon/edit-property.png') }}" alt="My Posts Icon">
                        <span>News Feed</span>
                    </div>
                </a>

                <!-- Menu Icon -->
                <div class="nav-icon text-center" id="menu-icon">
                    <img src="{{ asset('images/icon/menu.png') }}" alt="Menu Icon">
                    <span>Menu</span>
                </div>

                <!-- Profile Icon -->
                <a href="{{ route('student.about',$user->id) }}" class="nav-link">
                    <div class="nav-icon text-center">
                        <img class="img-fluid img-thumbnail rounded-circle" src="{{  ($user->image ? asset($user->image) : defaultUserImage()) }}" alt="Profile Icon">
                        <span>My Profile</span>
                    </div>
                </a>

            </div>
            <!-- Hidden Menu -->
            <div id="menu" class="menu d-none" style="position: absolute; z-index: 999 !important;">
                <ul>
                    <div class="col-12 responsive_student_sidebar">
                        <!-- Side navbar -->
                        <nav class="navbar navbar-expand-md navbar-light shadow-sm mb-4 mb-lg-0 sidenav">
                            <!-- Menu -->
                            <a class="d-xl-none d-lg-none d-md-none text-inherit fw-bold" href="#">Menu</a>
                            <!-- Button -->
                            <!-- Collapse navbar -->
                            <div class="navbar-collapse collapse show" id="sidenav">
                                <div class="navbar-nav flex-column">
                                    <span class="navbar-header">Student Menu</span>
                                    <!-- List -->
                                    <ul class="list-unstyled ms-n2 mb-4">
                                        <!-- Nav item -->
                                        <li class="nav-item {{ Route::is('student.dashboard') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.dashboard') }}">
                                                <i class="fe fe-home nav-icon"></i>
                                                My Account</a>
                                        </li>
                                        <li class="nav-item {{ Route::is('student.profile') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.profile') }}">
                                                <i class="fe fe-user nav-icon"></i>
                                                Profile</a>
                                        </li>

                                        @if($user->email_verified_at)

                                        <li class="nav-item d-flex">
                                            <a class="nav-link" id="sendEmailOtp" href="#">
                                                <i class="mdi mdi-email nav-icon text-success"></i>
                                                Email Verified
                                            </a>
                                            <a class="nav-link" style="color: green !important;"> <i class="mdi mdi-check-decagram"></i> </a>
                                        </li>

                                        @else
                                        <li class="nav-item d-flex">
                                            <a class="nav-link" id="sendEmailOtp" href="{{ route('student.send.email.otp') }}" data-bs-toggle="modal" data-bs-target="#verifyEmail">
                                                <i class="mdi mdi-email nav-icon"></i>
                                                Verify Email
                                            </a>
                                            <a class="nav-link" style="color: red !important;"> Unverified</a>
                                        </li>
                                        @endif

                                        <li class="nav-item {{ Route::is('student.courses') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.courses') }}">
                                                <i class="mdi mdi-book-account-outline nav-icon"></i>
                                                My Courses
                                            </a>
                                        </li>
                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_suspend == 0)
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$classVideos))
                                        <li class="nav-item {{ Route::is('student.chapter.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.chapter') }}">
                                                <i class="mdi mdi-play-box nav-icon"></i>
                                                View Class Videos</a>
                                        </li>
                                        @endif
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$liveVideos))
                                        <li class="nav-item {{ Route::is('student.live-video') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.live-video') }}">
                                                <i class="fe fe-video nav-icon"></i>
                                                View All Live Videos</a>
                                        </li>
                                        @endif
                                        @endif
                                        @endforeach
                                        <li class="nav-item {{ Route::is('student.buy-course') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('frontend.v2.all-course', 'all') }}">
                                                <i class="mdi mdi-cart-heart nav-icon"></i>Buy New Courses</a>
                                        </li>
                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_post_approval == 0)
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$communityPost))
                                        <li class="nav-item {{ Route::is('student.post.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.post.index') }}">
                                                <i class="mdi mdi-pencil-box-multiple nav-icon"></i>Community Post</a>
                                        </li>
                                        @endif
                                        @endif
                                        @endforeach
                                        <li class="nav-item {{ Route::is('student.complain.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.complain.index') }}">
                                                <i class="mdi mdi-comment-plus nav-icon"></i>Complain Box</a>
                                        </li>

                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_suspend == 0)
                                        <li class="nav-item {{ Route::is('student.class-comment-notification') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.class-comment-notification') }}">
                                                <i class="mdi mdi-chat-question nav-icon"></i>My Class Comments</a>
                                        </li>
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$examsFeatures))
                                        <li class="nav-item {{ Route::is('student.exam.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.exam.index') }}">
                                                <i class="mdi mdi-pencil-box-multiple nav-icon"></i>MCQ Exams</a>
                                        </li>
                                        @endif
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$examsFeatures))
                                        <li class="nav-item {{ Route::is('student.exam.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.exam.index') }}">
                                                <i class="mdi mdi-chart-bar nav-icon"></i>Discussion group</a>
                                        </li>
                                        @endif
                                        @endif
                                        @endforeach

                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_suspend == 0)
                                        <li class="nav-item">
                                            <a data-bs-toggle="collapse" href="#sidebarEcommerce" aria-expanded="false" aria-controls="sidebarEcommerce" class="nav-link">
                                                <i class="dripicons-cloud-download"></i>
                                                <i class="fe fe-download nav-icon"></i> Download
                                                <i class="mdi mdi-arrow-down float-end"></i>
                                            </a>
                                            <div class="collapse" id="sidebarEcommerce">
                                                <ul class="side-nav-second-level">
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$lectureNotes))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'lecture-notes') }}">Lecture
                                                            Notes </a>
                                                    </li>
                                                    @endif
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$cqQuestions))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'cq-questions') }}">CQ
                                                            Questions</a>
                                                    </li>
                                                    @endif
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$cqQuestionsSolve))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'cq-questions-solve') }}">CQ
                                                            Questions
                                                            Solves</a>
                                                    </li>
                                                    @endif
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$pdfQuestions))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'pdf-questions') }}">PDF
                                                            Questions</a>
                                                    </li>
                                                    @endif
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$pdfSolve))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'pdf-questions-solve') }}">PDF
                                                            Solves</a>
                                                    </li>
                                                    @endif
                                                    @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$omrForm))
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('student.pdf', 'omr-form-essentials') }}">Essentials</a>
                                                    </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </li>
                                        @endif
                                        @endforeach
                                        <hr />
                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_suspend == 0)
                                        <li class="nav-item {{ Route::is('student.progress.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.progress.index') }}">
                                                <i class="mdi mdi-progress-download nav-icon"></i>Progress Report</a>
                                        </li>
                                        @endif
                                        @endforeach

                                        @foreach ($userCourse as $userCoursePermission)
                                        @if ($userCoursePermission->is_suspend == 0)
                                        @if (getCFeturedStudent(Auth::user()->selected_course_id, \App\Helper\Propertis::$classVideos))
                                        <li class="nav-item {{ Route::is('student.invoice.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.invoice') }}">
                                                <i class="mdi mdi-currency-usd nav-icon"></i>Invoice</a>
                                        </li>
                                        @endif
                                        @endif
                                        @endforeach
                                        <li class="nav-item {{ Route::is('student.tutorial.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('student.tutorial') }}">
                                                <i class="mdi mdi-youtube nav-icon"></i>Tutorial</a>
                                        </li>
                                        <li class="nav-item {{ Route::is('student.tutorial.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                <i class="mdi mdi-message nav-icon"></i>We're Here For You</a>
                                        </li>
                                        <li class="nav-item {{ Route::is('student.tutorial.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalReview">
                                                <i class="mdi mdi-star nav-icon"></i>Leave a Review </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                    </div>
                </ul>
            </div>
        </div>

        <div id="popup" class="popup">
            <span class="close-btn" id="close-btn">&times;</span>
            <img class="popup-content" id="popup-img" src="">
        </div>

        <div class="my-4">
            <div id="search-bar" class="search-bar d-none">
                <nav class="navbar">
                    <form class="" style="width: 100%;">
                        <div class="row">
                            <div class="col-9">
                                <input class="form-control mr-sm-2" type="search" placeholder="Search with Ensiner" aria-label="Search">
                            </div>
                            <div class="col-1">
                                <button class="btn btn-sm btn-outline-success my-sm-1 mobileSeaech" type="submit">Search</button>
                            </div>
                        </div>
                    </form>
                </nav>
            </div>

            <form action="{{ route('student.post.store') }}" id="communityPost" method="POST" enctype="multipart/form-data" style="width: 100% !important;">
                @csrf
                <!-- Create Post Section -->
                <div class="create-post d-flex align-items-center">
                    <img src="{{  ($user->image ? asset($user->image) :  defaultUserImage()) }}" class="img-fluid" alt="User Avatar">
                    <textarea rows="1" class="mainTextarea" placeholder="What's on your mind?"></textarea>
                    <!-- Modal for post creation -->
                    <div class="modal fade" id="createPostModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Create Post</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control textareaMessageData" rows="3" name="message" placeholder="What's on your mind?" id="modalTextarea" style="word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; resize: vertical; width: 100%; box-sizing: border-box;"></textarea>
                                    <input type="hidden" id="hiddenInputReplyData" name="message">

                                    <div class="image-preview-container mt-3" id="modalImagePreviewContainer"></div>
                                    <label for="modalImageUpload" class="btn btn-outline-primary mt-3">
                                        <i class="fas fa-camera"></i> Add Photos
                                    </label>
                                    <input type="file" id="modalImageUpload" name="image[]" class="d-none" accept="image/*" multiple>

                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="{{ asset('img/VAyR.gif') }}" alt="">
                                    </div>
                                </div>
                                <div class="modal-">
                                    <div class="container">
                                        <div class="row mb-3">
                                            <div class="col-6"> <button type="button" class="btn btn-danger btn-block" data-dismiss="modal">Cancel</button> <br> </div>
                                            <div class="col-6"> <input type="submit" class="btn btn-primary btn-block"></input> <br> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div id="showPostAjax">
        </div>
    </div>
    </div>
    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
    <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            // Handle "Read More" click
            $('.read-more-btn').on('click', function() {
                const parent = $(this).closest('p');
                parent.find('.short-message').hide();
                parent.find('.full-message').show();
            });

            // Handle "Read Less" click
            $('.read-less-btn').on('click', function() {
                const parent = $(this).closest('p');
                parent.find('.full-message').hide();
                parent.find('.short-message').show();
            });
        });


        $('.dropdown-toggle').click(function() {
            var $dropdownMenu = $(this).next('.dropdown-menu');
            $dropdownMenu.toggle(); // Toggle visibility of the menu on click
        });


        const mainTextareas = document.getElementsByClassName('mainTextarea');


        const imageInput = document.getElementById('modalImageUpload');
        const imagePreviewContainer = document.getElementById('modalImagePreviewContainer');
        let selectedImages = [];

        for (let i = 0; i < mainTextareas.length; i++) {
            mainTextareas[i].addEventListener('focus', function() {
                $('#createPostModal').modal('show');
            });

            mainTextareas[i].addEventListener('input', function() {
                this.style.height = 'auto'; // Reset the height
                this.style.height = (this.scrollHeight) + 'px'; // Set new height based on content
            });
        }



        document.addEventListener('click', function(event) {
            // Check if the click is outside the modal content
            if (modal && !modalContent.contains(event.target) && modal.style.display === 'block') {
                closeModal();
            }
        });

        function closeModal() {
            modal.style.display = 'none'; // Hide the modal (or use your modal close logic)
            modalTextarea.style.height = ''; // Reset the height to its default
            modalTextarea.value = ''; // Optionally clear the content of the textarea
        }




        $(document).on("input", "[id^=editModalImageUpload]", function(e) {
            e.preventDefault();
            const removeEditImageId = $(this).attr("id").replace("editModalImageUpload", "");
            selectedImages = Array.from(this.files); // Store selected files
            renderImagePreviews();

        });


        // $(document).on("input", "[id^=modalTextarea]", function(e) {
        //     e.preventDefault();


        //     const modalTextareaId = $(this).attr("id").replace("modalTextarea", "");
        //      $(this).css("height", "auto"); 
        //      $(this).css("height", this.scrollHeight + "px"); 
        //      $("#relatedElement" + modalTextareaId).text("Updated based on textarea " + modalTextareaId);
        // });

        $(document).on("input", "[id^=modalTextarea]", function(e) {
            e.preventDefault();

            const modalTextareaId = $(this).attr("id").replace("modalTextarea", "");
            $(this).css("height", "auto"); // Reset height to auto for dynamic resizing
            const newHeight = Math.min(this.scrollHeight, 300); // Cap the height at 300px
            $(this).css("height", newHeight + "px"); // Apply the calculated height
            $("#relatedElement" + modalTextareaId).text("Updated based on textarea " + modalTextareaId);
        });



        // Image upload and preview functionality inside the modal
        imageInput.addEventListener('change', function() {
            selectedImages = Array.from(imageInput.files); // Store selected files
            renderImagePreviews();
        });

        function renderImagePreviews() {
            imagePreviewContainer.innerHTML = ''; // Clear existing previews
            const maxVisibleImages = 3;
            selectedImages.forEach((file, index) => {
                if (index < maxVisibleImages) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageWrapper = document.createElement('div');
                        imageWrapper.classList.add('image-preview');
                        imageWrapper.innerHTML = `
                        <img src="${e.target.result}" alt="Selected Image">
                        <button class="remove-image" data-index="${index}">&times;</button>`;
                        imagePreviewContainer.appendChild(imageWrapper);
                        // Add remove functionality
                        const removeButton = imageWrapper.querySelector('.remove-image');
                        removeButton.addEventListener('click', function() {
                            removeImage(index);
                        });
                        // If it's the last image and there are more than 3 images
                        if (index === maxVisibleImages - 1 && selectedImages.length > maxVisibleImages) {
                            const overlay = document.createElement('div');
                            overlay.classList.add('more-images-overlay');
                            overlay.innerText = `+${selectedImages.length - maxVisibleImages}`;
                            imageWrapper.appendChild(overlay);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        $(document).on("change", "[id^=editModalImageUpload]", function(e) {
            e.preventDefault();
            const removeEditImageId = $(this).attr("id").replace("editModalImageUpload", "");
            const imagePreview = ('#modalImagePreviewContainer' + removeEditImageId);

            selectedImages = Array.from(this.files); // Store selected files
            renderImagePreviewsEdit(removeEditImageId, imagePreview);

        });


        function renderImagePreviewsEdit(removeEditImageId, imagePreview) {
            $(imagePreview).html(''); // Clear existing previews

            console.log(imagePreview);

            selectedImages.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imageWrapper = document.createElement('div');
                    imageWrapper.classList.add('image-preview');
                    imageWrapper.innerHTML = `
                <span id="removeImageEdit${removeEditImageId}">
                    <img src="${e.target.result}" alt="Selected Image">
                    <a id="removeEditImage${removeEditImageId}" class="remove-image" data-index="${index}">&times;</a>
                </span>`;

                    $(imagePreview).append(imageWrapper);

                    // Add remove functionality
                    const removeButton = imageWrapper.querySelector('.remove-image');
                    removeButton.addEventListener('click', function() {
                        removeImage(index);
                    });
                };
                reader.readAsDataURL(file);
            });
        }


        $(document).on("click", "[id^=removeEditImage]", function(e) {
            e.preventDefault();
            const removeEditImageId = $(this).attr("id").replace("removeEditImage", "");
            $('#removeImageEdit' + removeEditImageId).remove();
        });


        // Remove image from preview and selected files
        function removeImage(index) {
            selectedImages.splice(index, 1);
            updateFileInput();
            renderImagePreviews();
        }

        // Update file input after removing an image
        function updateFileInput() {
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
        }

        //  Post Reply Start
        $(document).ready(function() {
            const $mainTextareasComments = $('.mainTextareaComment');
            const $modalTextareaComments = $('#modalTextareaComments');
            let selectedImagesComments = [];

            // Adjust textarea height dynamically
            $mainTextareasComments.on('input', function() {
                $(this).css('height', 'auto');
                $(this).css('height', this.scrollHeight + 'px');
            });

            $modalTextareaComments.on('input', function() {
                $(this).css('height', 'auto');
                $(this).css('height', this.scrollHeight + 'px');
            });

            // Image upload and preview functionality inside the modal
            $(document).on("change", "[id^=modalImageUploadComments]", function(e) {
                e.preventDefault();
                selectedImagesComments = Array.from(this.files);

                // Extract dynamic replyId
                const replyId = $(this).attr("id").replace("modalImageUploadComments", "");

                // Render previews with the dynamic replyId
                renderImagePreviewsComments(replyId);
            });

            function renderImagePreviewsComments(replyId) {
                if (!replyId) return; // Exit if no replyId provided

                const $imagePreviewContainerComments = $(`#modalImagePreviewContainerComments${replyId}`);
                $imagePreviewContainerComments.empty(); // Clear existing previews

                const maxVisibleImagesComments = 3;
                selectedImagesComments.forEach((file, index) => {
                    if (index < maxVisibleImagesComments) {
                        const readerComments = new FileReader();
                        readerComments.onload = function(e) {
                            const $imageWrapperComments = $(`
                        <div class="image-preview">
                            <img src="${e.target.result}" alt="Selected Image">
                            <button class="remove-image" data-index="${index}">&times;</button>
                        </div>
                    `);

                            $imagePreviewContainerComments.append($imageWrapperComments);
                            // Add remove functionality
                            $imageWrapperComments.find('.remove-image').on('click', function(event) {
                                event.preventDefault();
                                removeImageComments(index, replyId);
                            });
                            // If it's the last image and there are more than 3 images
                            if (index === maxVisibleImagesComments - 1 && selectedImagesComments.length > maxVisibleImagesComments) {
                                const $overlayComments = $(`
                            <div class="more-images-overlay">
                                +${selectedImagesComments.length - maxVisibleImagesComments}
                            </div>
                        `);
                                $imageWrapperComments.append($overlayComments);
                            }
                        };
                        readerComments.readAsDataURL(file);
                    }
                });
            }

            function removeImageComments(index, replyId) {
                selectedImagesComments.splice(index, 1);
                updateFileInputComments();

                // Re-render the previews for the same replyId
                renderImagePreviewsComments(replyId);
            }

            function updateFileInputComments() {
                const dataTransfer = new DataTransfer();
                selectedImagesComments.forEach(file => dataTransfer.items.add(file));

                // Update the input field dynamically if needed
                $(`[id^=modalImageUploadComments]`)[0].files = dataTransfer.files;
            }
        });



        $(document).on("focus", "[id^=mainTextareaComment]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("mainTextareaComment", "");
            $('#createPostModalComments' + replyId).modal('show');
            $("#videoComments" + replyId).toggleClass('d-none');
            // $("#createPostModalEdit" + postOptionsId).modal('show');
            // Find the corresponding textarea inside the modal and adjust its height
            const modalTextarea = $("#modalTextareaComments" + replyId);

            const textCount = $("#modalTextareaComments" + replyId).val();
            modalTextarea.css("height", "auto");
            modalTextarea.css("height", textCount.length / 1.5 + "px");
        });



        $(document).on("input", "[id^=modalTextareaComments]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("modalTextareaComments", "");
            $(this).css('height', 'auto');
            $(this).css('height', this.scrollHeight + 'px');

        });


        // Show Edit Delete Start

        $(document).on("click", "[id^=postOptions]", function(e) {
            e.preventDefault();
            const postOptionsId = $(this).attr("id").replace("postOptions", "");
            $(this).next('.dropdown-menu').toggle();
        });

        $(document).on("click", "[id^=postOptionsEdit]", function(e) {
            e.preventDefault();

            const postOptionsEditId = $(this).attr("id").replace("postOptions", "");
            $(this).next('.dropdown-menu').toggle();
        });

        // Show Edit Delete End 

        // Edit Post Multiple Image Start

        $(document).on("click", "[id^=reportPost]", function(e) {
            e.preventDefault();
            const reportOptionsId = $(this).attr("id").replace("reportPost", "");
            $("#createReportModalEdit" + reportOptionsId).modal('show');
        });
        // Edit Post Multiple Image End 




        // $(document).on("click", "[id^=editPost]", function(e) {
        //     e.preventDefault();
        //     const postOptionsId = $(this).attr("id").replace("editPost", "");
        //     $("#createPostModalEdit" + postOptionsId).modal('show');
        // });

        // $(document).on("click", "[id^=editPost]", function(e) {
        //     e.preventDefault();
        //     const postOptionsId = $(this).attr("id").replace("editPost", "");

        //     $("#createPostModalEdit" + postOptionsId).modal('show');

        //     // Find the corresponding textarea inside the modal and adjust its height
        //     const modalTextarea = $("#modalTextarea" + postOptionsId);

        //     const textCount = $("#modalTextarea" + postOptionsId).val();

        //     // Ensure the textarea's height is auto first, then adjust based on content
        //     modalTextarea.css("height", "auto");
        //     modalTextarea.css("height", textCount.length / 1.5 + "px");
        // });

        $(document).on("click", "[id^=editPost]", function(e) {
            e.preventDefault();

            const postOptionsId = $(this).attr("id").replace("editPost", "");
            // Show the corresponding modal
            $("#createPostModalEdit" + postOptionsId).modal('show');
            // Find the corresponding textarea inside the modal
            const modalTextarea = $("#modalTextarea" + postOptionsId);
            // Ensure the textarea's height is adjusted dynamically based on content
            modalTextarea.css("height", "auto"); // Reset height to auto
            const newHeight = Math.min(modalTextarea[0].scrollHeight, 300); // Cap at 300px
            modalTextarea.css("height", newHeight + "px"); // Set the adjusted height
        });



        // $(document).on("change", "[id^=modalTextarea]", function(e) {
        //     e.preventDefault();
        //     const modalTextareaId = $(this).attr("id").replace("modalTextarea", "");
        //     console.log("Textarea changed:", modalTextareaId);
        //     $(this).css("height", "auto"); 
        //     $(this).css("height", this.scrollHeight + "px"); 
        //     $("#relatedElement" + modalTextareaId).text("Updated based on textarea " + modalTextareaId);
        // });




        // Read More Button Start
        // Need to add about File Start
        $(document).on("click", "[id^=readMoreButton]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("readMoreButton", "");
            const textContent = $("#readMoreButton" + replyId).text();
            // Count the number of characters
            const characterCount = textContent.length;
            console.log(characterCount);

            if (characterCount < 103) {
                return;
            }
            $("#readMoreButton" + replyId).addClass('d-none');
            $("#readLessMainButton" + replyId).removeClass('d-none');
        });
        // Read More Button End 

        // Need to add about File End
        $(document).on("click", "[id^=readLessButton]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("readLessButton", "");
            $("#readMoreButton" + replyId).removeClass('d-none');
            $("#readLessMainButton" + replyId).addClass('d-none');
        });
        //  Post Reply End


        $(document).on("click", "[id^=postLike]", function(e) {
            e.preventDefault();
             
            const likeId = $(this).attr("id").replace("postLike", "");
            // $("#postLike" + likeId).addClass('d-none');
            // $("#posDislike" + likeId).removeClass('d-none');
            const userId = $(this).data("user-id");
            const commentId = $(this).data("comment-id");
            const mainReactId = $(this).data("main-react-id");
            const mainCommentId = $(this).data("main-comment-id");
            const url = "{{ route('student.post.data.like') }}";

            const checkShowLikeIcon = $("#checkShowLikeIcon" + likeId).text();
            const checkShowLoveIcon = $("#checkShowLoveIcon" + likeId).text();
            const checkShowHaraIcon = $("#checkShowHaraIcon" + likeId).text();
            const checkShowSadIcon = $("#checkShowSadIcon" + likeId).text();
            const checkShowAngryIcon = $("#checkShowAngryIcon" + likeId).text();
                 
               console.log('checkShowLikeIcon'+checkShowLikeIcon);
               console.log('checkShowLoveIcon'+checkShowLoveIcon);
               console.log('checkShowHaraIcon'+checkShowHaraIcon);
               console.log('checkShowSadIcon'+checkShowSadIcon);
               console.log('checkShowAngryIcon'+checkShowAngryIcon);
               
            
                
            let likeCount = $(this).text().trim().replace(/\D/g, '');
            let totallikeCount = parseInt(likeCount); 
            const totallikeCountImcrement = totallikeCount + 1;
       
            $(this).closest('.modal').modal('hide');
          
            if (mainReactId == 1) {
                
                $("#showLoveIconUser" + likeId).html('');
                $("#showHaraIconUser" + likeId).html('');
                $("#showSadIconUser" + likeId).html('');
                $("#reactShow" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="20" height="20">'
                );

                if(checkShowLikeIcon == 1){
                }else{
                    $("#showLikeIcon" + likeId).html('<img src="{{  asset('images/icon/like.svg') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                }
                
                if(checkShowLoveIcon == 1){
                }else if(checkShowLoveIcon == 2){
                    $("#showLoveIcon" + likeId).html('');
                }else{
                    $("#showLoveIcon" + likeId).html('');
                }

                if(checkShowHaraIcon == 1){
                }else if(checkShowHaraIcon == 2){
                    $("#showHaraIcon" + likeId).html('');
                } else{
                    $("#showHaraIcon" + likeId).html('');
                }

                if(checkShowSadIcon == 1){
                } else if(checkShowSadIcon == 2){
                    $("#showSadIcon" + likeId).html('');
                } else{
                    $("#showSadIcon" + likeId).html('');
                }

                $("#showLikeCount" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );


                $("#showReactionIcon" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #f4a460; padding: 7px;  border-radius: 25px;"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );

            } else if (mainReactId == 2) {

                $("#showLoveIcon" + likeId).html('<img src="{{  asset('images/icon/love.svg') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                $("#reactShow" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showLikeCount" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '" >' + totallikeCountImcrement + '</span>'
                );
                $("#showLoveIcon" + likeId).html(
                    '<img src="{{  asset('images/icon/love.svg') }}" title="Love" alt="Girl in a jacket" width="20" height="20">'
                );

                $("#showLoveIconUser" + likeId).html('');
                $("#showHaraIconUser" + likeId).html('');
                $("#showSadIconUser" + likeId).html('');
                if(checkShowLikeIcon == 1){
                } else if(checkShowLikeIcon == 2){
                    $("#showLikeIcon" + likeId).html('');
                } else{
                    $("#showLikeIcon" + likeId).html('');
                }
                
                console.log(checkShowLoveIcon);
                
                if(checkShowLoveIcon == 1){
                }else{
                    $("#showLoveIcon" + likeId).html('<img src="{{  asset('images/icon/love.svg') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                }
                if(checkShowHaraIcon == 1){
                } else if(checkShowHaraIcon == 2){
                    $("#showHaraIcon" + likeId).html('');
                } else{
                    $("#showHaraIcon" + likeId).html('');
                }

                if(checkShowSadIcon == 1){
                } else if(checkShowSadIcon == 2){
                    $("#showSadIcon" + likeId).html('');
                } else{
                    $("#showSadIcon" + likeId).html('');
                }

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #f4a460; padding: 7px;  border-radius: 25px;"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );

            } else if (mainReactId == 3) {
                $("#reactShow" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showLikeCount" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#showHaraIcon" + likeId).html(
                    '<img src="{{  asset('images/icon/haha.svg') }}" title="Love" alt="Girl in a jacket" width="20" height="20">'
                );

                $("#showLoveIconUser" + likeId).html('');
                $("#showLoveIconUser" + likeId).html('');
                $("#showSadIconUser" + likeId).html('');
                if(checkShowLikeIcon == 1){
                } else if(checkShowLikeIcon == 2){
                    $("#showLikeIcon" + likeId).html('');
                } else{
                    $("#showLikeIcon" + likeId).html('');
                }
                
                if(checkShowLoveIcon == 1){
                } else if(checkShowLoveIcon == 2){
                    $("#showLoveIcon" + likeId).html('');
                } else{
                    $("#showLoveIcon" + likeId).html('');
                }

                if(checkShowHaraIcon == 1){
                }  else{
                    $("#showHaraIcon" + likeId).html('<img src="{{  asset('images/icon/haha.svg') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                }

                if(checkShowSadIcon == 1){
                } else if(checkShowSadIcon == 2){
                    $("#showSadIcon" + likeId).html('');
                } else{
                    $("#showSadIcon" + likeId).html('');
                }

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"  style="background: #f4a460; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );


            }else if (mainReactId == 4) {
                
                $("#reactShow" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showLikeCount" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#showSadIcon" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-sad.png') }}" title="Love" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showLoveIconUser" + likeId).html('');
                $("#showLoveIconUser" + likeId).html('');
                $("#showHaraIconUser" + likeId).html('');
                
                if(checkShowLikeIcon == 1){
                } else if(checkShowLikeIcon == 2){
                    $("#showLikeIcon" + likeId).html('');
                } else{
                    $("#showLikeIcon" + likeId).html('');
                }
                
                if(checkShowLoveIcon == 1){
                } else if(checkShowLoveIcon == 2){
                    $("#showLoveIcon" + likeId).html('');
                } else{
                    $("#showLoveIcon" + likeId).html('');
                }

                if(checkShowHaraIcon == 1){
                } else if(checkShowHaraIcon == 2){
                    $("#showHaraIcon" + likeId).html('');
                } else{
                    $("#showHaraIcon" + likeId).html('');
                }

                if(checkShowSadIcon == 1){
                } else{
                    $("#showSadIcon" + likeId).html('<img src="{{  asset('images/icon/emoji-sad.png') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                }

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #f4a460; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );


            } else {
                $("#reactShow" + likeId).html(
                    '<img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showLikeCount" + likeId).html(
                    '<span id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#showAngryIcon" + likeId).html(
                    '<img src="{{  asset('images/icon/angry.png') }}" title="Love" alt="Girl in a jacket" width="20" height="20">'
                );
                $("#showSadIcon" + likeId).html('');
                $("#showAngryIcon" + likeId).html('<img src="{{  asset('images/icon/angry.png') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');


                $("#showLoveIconUser" + likeId).html('');
                $("#showLoveIconUser" + likeId).html('');
                $("#showHaraIconUser" + likeId).html('');
                
                if(checkShowLikeIcon == 1){
                } else if(checkShowLikeIcon == 2){
                    $("#showLikeIcon" + likeId).html('');
                } else{
                    $("#showLikeIcon" + likeId).html('');
                }
                
                if(checkShowLoveIcon == 1){
                } else if(checkShowLoveIcon == 2){
                    $("#showLoveIcon" + likeId).html('');
                } else{
                    $("#showLoveIcon" + likeId).html('');
                }

                if(checkShowHaraIcon == 1){
                } else if(checkShowHaraIcon == 2){
                    $("#showHaraIcon" + likeId).html('');
                } else{
                    $("#showHaraIcon" + likeId).html('');
                }

                if(checkShowSadIcon == 1){
                } else{
                    $("#showSadIcon" + likeId).html('');
                }

                if(checkShowAngryIcon == 1){
                } else{
                    $("#checkShowAngryIcon" + likeId).html('<img src="{{  asset('images/icon/angry.png') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                }
                $("#showAngryIcon" + likeId).html('<img src="{{  asset('images/icon/angry.png') }}" title="Like" alt="Girl in a jacket" width="20" height="20">');
                // $("#showReactionIcon" + likeId).html(
                //     '<span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" ><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="posDislike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #f4a460; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                // );

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></span><spa id="posDislike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #f4a460; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );
            }

            $.ajax({
                url: url
                , type: 'get'
                , data: {
                    'userId': userId
                    , 'commentId': commentId
                    , 'mainCommentId': mainCommentId
                    , 'mainReactId': mainReactId
                }
                , success: function(data) {

                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        $(document).on("click", "[id^=posDislike]", function(e) {
            e.preventDefault();
            const likeId = $(this).attr("id").replace("posDislike", "");
            const mainReactId = $(this).data("main-react-id");
            const mainCommentId = $(this).data("main-comment-id");
            // $("#posDislike" + likeId).addClass('d-none');
            // $("#postLike" + likeId).removeClass('d-none');
            const userId = $(this).data("user-id");

            const commentId = $(this).data("comment-id");

            let likeCount = $(this).text().trim().replace(/\D/g, '');

            const checkShowLikeIcon = $("#checkShowLikeIcon" + likeId).text();
            const checkShowLoveIcon = $("#checkShowLoveIcon" + likeId).text();
            const checkShowHaraIcon = $("#checkShowHaraIcon" + likeId).text();
            const checkShowSadIcon = $("#checkShowSadIcon" + likeId).text();
            const checkShowAngryIcon  = $("#checkShowAngryIcon " + likeId).text();

                console.log('DislikecheckShowLikeIcon'+checkShowLikeIcon);
                console.log('DislikecheckShowLoveIcon'+checkShowLoveIcon);
                console.log('DislikecheckShowHaraIcon'+checkShowHaraIcon);
                console.log('DislikecheckShowSadIcon'+checkShowSadIcon);
                console.log('DislikecheckShowAngryIcon'+checkShowAngryIcon);
            
            let totallikeCount = parseInt(likeCount, 10);
            const url = "{{ route('student.post.data.dislike') }}";
            const totallikeCountImcrement = totallikeCount - 1;
          
           alert('Like Count'+likeCount);
            // alert('dis'+mainReactId)
         
            $(this).closest('.modal').modal('hide');
            if (mainReactId == 1) {
                $("#showLikeCount" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#reactShow" + likeId).html('<i class="far fa-thumbs-up"></i>');
            
                if(checkShowLikeIcon == 1){
                } else if(checkShowLikeIcon == 2){
                    $("#showLikeIcon" + likeId).html('');
                    $("#showLikeIconUser" + likeId).html('');
                } else{
                    $("#showLikeIcon" + likeId).html('');
                }

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );

            } else if (mainReactId == 2) {

                $("#showLikeCount" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#reactShow" + likeId).html('<i class="far fa-thumbs-up"></i>');
             
                if(checkShowLoveIcon == 1){
                } else if(checkShowLoveIcon == 2){
                    $("#showLoveIconUser" + likeId).html('');
                    $("#showLoveIcon" + likeId).html('');
                } else{
                    $("#showLoveIcon" + likeId).html('');
                }
                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );

            } else if (mainReactId == 3) {

                $("#showLikeCount" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#reactShow" + likeId).html('<i class="far fa-thumbs-up"></i>');
               
                if(checkShowHaraIcon == 1){
                } else if(checkShowHaraIcon == 2){
                    $("#showHaraIconUser" + likeId).html('');
                    $("#showHaraIcon" + likeId).html('');

                } else{
                    $("#showHaraIcon" + likeId).html('');
                }

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );

            }else if (mainReactId == 4) {

                $("#showLikeCount" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#reactShow" + likeId).html('<i class="far fa-thumbs-up"></i>');
                    if(checkShowSadIcon == 1){
                    } else if(checkShowSadIcon == 2){
                        $("#showSadIcon" + likeId).html('');
                        $("#showSadIconUser" + likeId).html('');
                    } else{
                        $("#showSadIcon" + likeId).html('');
                    }

                    // $("#showReactionIcon" + likeId).html(
                    //     '<span id="postLike' + commentId + '" ' +
                    //     'data-user-id="' + userId + '" ' +
                    //     'data-comment-id="' + commentId + '" ' +
                    //     'data-main-comment-id="' + mainCommentId + '" ' +
                    //     'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    //     'data-user-id="' + userId + '" ' +
                    //     'data-comment-id="' + commentId + '" ' +
                    //     'data-main-comment-id="' + mainCommentId + '" ' +
                    //     'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" ><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    //     'data-user-id="' + userId + '" ' +
                    //     'data-comment-id="' + commentId + '" ' +
                    //     'data-main-comment-id="' + mainCommentId + '" ' +
                    //     'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    //     'data-user-id="' + userId + '" ' +
                    //     'data-comment-id="' + commentId + '" ' +
                    //     'data-main-comment-id="' + mainCommentId + '" ' +
                    //     'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    //     'data-user-id="' + userId + '" ' +
                    //     'data-comment-id="' + commentId + '" ' +
                    //     'data-main-comment-id="' + mainCommentId + '" ' +
                    //     'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                    // ); 
                    
                    $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );
                
                
                } else {

                 

                    
                    $("#showLikeCount" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + mainReactId + '">' + totallikeCountImcrement + '</span>'
                );
                $("#reactShow" + likeId).html('<i class="far fa-thumbs-up"></i>');
                $("#showAngeyIconUser" + likeId).html('');

        
                // $("#showReactionIcon" + likeId).html(
                //     '<span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35" ><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                //     'data-user-id="' + userId + '" ' +
                //     'data-comment-id="' + commentId + '" ' +
                //     'data-main-comment-id="' + mainCommentId + '" ' +
                //     'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                // );

                $("#showReactionIcon" + likeId).html(
                    '<span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 1 + '"><img src="{{  asset('images/icon/emoji-like.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 2 + '"> <img src="{{  asset('images/icon/emoji-love.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"><span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 3 + '"><img src="{{  asset('images/icon/emoji-haha.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span> <span id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 4 + '"><img src="{{  asset('images/icon/emoji-sad.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCountImcrement + '</span></span><spa id="postLike' + commentId + '" ' +
                    'data-user-id="' + userId + '" ' +
                    'data-comment-id="' + commentId + '" ' +
                    'data-main-comment-id="' + mainCommentId + '" ' +
                    'data-main-react-id="' + 5 + '"><img src="{{  asset('images/icon/emoji-angry.gif') }}" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' + totallikeCount + '</span></spa>'
                );
            }

            $.ajax({
                url: url
                , type: 'get'
                , data: {
                    'userId': userId
                    , 'commentId': commentId
                }
                , success: function(data) {

                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });



        $(document).on("click", "[id^=userFollow]", function(e) {
            e.preventDefault();
            const userCommentId = $(this).attr("id").replace("userFollow", "");

            $("#userFollow" + userCommentId).addClass('d-none');
            $("#userUnfollow" + userCommentId).removeClass('d-none');

            const userFollowId = $(this).data("user-id");
            console.log(userFollowId);
            const url = "{{ route('student.user.profile.follow') }}";
            $.ajax({
                url: url
                , type: 'get'
                , data: {
                    'userFollowId': userFollowId
                }
                , success: function(data) {

                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });




        $(document).on("click", "[id^=userUnfollow]", function(e) {
            e.preventDefault();
            const userCommentId = $(this).attr("id").replace("userUnfollow", "");

            $("#userFollow" + userCommentId).removeClass('d-none');
            $("#userUnfollow" + userCommentId).addClass('d-none');

            const userFollowId = $(this).data("user-id");
            const url = "{{ route('student.user.profile.unfollow') }}";
            $.ajax({
                url: url
                , type: 'get'
                , data: {
                    'userFollowId': userFollowId
                }
                , success: function(data) {

                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });






        $(document).on("click", "[id^=collapseFive]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("collapseFive", "");
            $("#videoComments" + replyId).toggleClass('d-none');
        });



        $(document).on("click", "[id^=replyCollapseFive]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("collapseFiveReply", "");
            $("#videoComments" + replyId).toggleClass('d-none');
        });


        $(document).ready(function() {
            // Toggle menu on menu icon click
            $('#menu-icon').click(function() {

                $('#menu').toggleClass('d-none');
                $('#search-bar').addClass('d-none');
            });

            // Toggle search bar on search icon click
            $('#search-icon').click(function() {
                $('#search-bar').toggleClass('d-none');
                $('#menu').addClass('d-none');
            });
        });


        // my script Start

        // $(document).ready(function() {
        //     const url = "{{ route('student.community.post.ready') }}";
        //     const videoId = 123;
        //     $.ajax({
        //         url: url
        //         , type: 'get'
        //         , data: {
        //             'videoId': videoId
        //         }
        //         , success: function(data) {

        //         }
        //         , error: function(err) {
        //             let error = err.responseJSON;
        //             $.each(error.errors, function(key, error) {
        //                 $('.submit_button').prop('type', 'submit');
        //                 $('.error_' + key + '').html(error[0]);
        //             });
        //         }
        //     });
        // });

        // my script End


        function shareData(comment_id, user_id) {
            event.preventDefault();

            const commentId = comment_id;
            const userId = user_id;
            Swal.fire({
                title: 'Are you sure?'
                , text: "Do you want to share this Post?"
                , icon: 'warning'
                , showCancelButton: true
                , confirmButtonColor: '#3085d6'
                , cancelButtonColor: '#d33'
                , confirmButtonText: 'Yes, Share it!'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '{{ route("student.post.share") }}'
                        , type: 'POST', // HTTP method
                        data: {
                            'commentId': commentId
                            , 'userId': userId,

                        }
                        , success: function(response) {
                            Swal.fire(
                                'Shared!'
                                , 'Your comment has been shared.'
                                , 'success'
                            );
                            // Optionally remove the comment element from the DOM
                            $('#comment-' + id).remove();

                            console.log(response);

                        }
                        , error: function(xhr) {
                            Swal.fire(
                                'Error!'
                                , 'There was an error deleting your comment.'
                                , 'error'
                            );
                        }
                    });


                }
            })
        }

        function deleteComment(id, commentId) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure?'
                , text: "You won't be able to recover this!"
                , icon: 'warning'
                , showCancelButton: true
                , confirmButtonColor: '#3085d6'
                , cancelButtonColor: '#d33'
                , confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Make an AJAX request
                    $.ajax({
                        url: '{{ route("student.mypost.delete", ":id") }}'.replace(':id', id)
                        , type: 'GET', // HTTP method
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                        }
                        , success: function(response) {
                            Swal.fire(
                                'Deleted!'
                                , 'Your comment has been deleted.'
                                , 'success'
                            );
                            // Optionally remove the comment element from the DOM
                            $('#showPostAjax').html(response);
                            $("#videoCommentsReply" + commentId).removeClass('d-none');

                        }
                        , error: function(xhr) {
                            Swal.fire(
                                'Error!'
                                , 'There was an error deleting your comment.'
                                , 'error'
                            );
                        }
                    });
                }
            });
        }

    </script>

    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

    <script>
        Fancybox.bind('[data-fancybox="gallery"]', {
            // Options for Fancybox
            infinite: true, // Allows infinite loop sliding
            buttons: [
                "slideShow"
                , "thumbs"
                , "zoom"
                , "close"
            ]
        });

    </script>



    <script>
        $(document).on('submit', '#add_comment_form', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $('.submit_button').prop('type', 'button');
            $.ajax({
                url: url
                , type: 'post'
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $('#data_comment').html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        $(document).on('submit', '#videocomment', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $('.submit_button').prop('type', 'button');
            $.ajax({
                url: url
                , type: 'post'
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $('#data_comment').html(data)
                    // $('#collapseFive').css('display', 'block');
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

    </script>

    <script>
        $(document).on('submit', '#videoCommentUpdate', function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            $.ajax({
                url: url
                , type: 'post'
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $('#videoComments').html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        function deleteVideo(event, deleteUrl) {
            event.preventDefault();
            Swal.fire({
                title: "Are you sure?"
                , text: "You won't be able to revert this!"
                , icon: "warning"
                , showCancelButton: true
                , confirmButtonColor: "#3085d6"
                , cancelButtonColor: "#d33"
                , confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                            method: 'GET'
                        })

                        .then(response => {
                            if (response.ok) {
                                return response.json();
                            }
                            throw new Error('Network response was not ok.');
                        })
                        .then(data => {
                            if (data) {
                                Swal.fire({
                                    title: "Deleted!"
                                    , text: "Your file has been deleted."
                                    , icon: "success"
                                }).then(() => {

                                    $('#videoComments').html(data)

                                    $('#collapseFive').collapse('show');
                                });
                            } else {
                                Swal.fire({
                                    title: "Error!"
                                    , text: "There was a problem deleting your file."
                                    , icon: "error"
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                title: "Error!"
                                , text: "There was a problem deleting your file."
                                , icon: "error"
                            });
                        });
                }
            });
        }

        $(document).on('change', '.imageInputComplainReply', function(e) {
            e.preventDefault(); // Prevent default action
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%';
                    img.style.height = 'auto';
                    $('#imageContainerComplainReply').empty().append(img);
                };
                reader.readAsDataURL(file);
            }
        });

        $(document).ready(function() {
            const url = "{{ route('student.post.data.load') }}";
            const videoId = 111;
            $.ajax({
                url: url
                , type: 'get'
                , success: function(data) {
                    $('#showPostAjax').html(data);
                    // $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        //    Refresh Ajax

        $(document).on('click', '.refreshComment', function(e) {
            e.preventDefault();
            $('#videoComments').empty();
            $('#videoComments').append('');
            const url = $(this).attr('href');
            const videoId = 1;
            $.ajax({
                url: url
                , type: 'get'
                , data: {
                    'videoId': videoId
                }
                , success: function(data) {
                    $('#videoComments').html('');
                    $('#videoComments').html(data);
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $('.submit_button').prop('type', 'submit');
                        $('.error_' + key + '').html(error[0]);
                    });
                }
            });
        });

        // Refresh Reply Data 
        $(document).on("click", "[id^=showCommentsForm]", function(e) {
            e.preventDefault();
            const commentId = $(this).attr("id").replace("showCommentsForm", "");
            $("#commentsFrom" + commentId).toggle();
        });

        $(document).on("click", "[id^=showCommentFormReply]", function(e) {
            e.preventDefault();
            const replyId = $(this).attr("id").replace("showCommentFormReply", "");
            $("#commentsFromReply" + replyId).toggle();
        });


        $(document).on("click", "[id^=showCommentFormReplyData]", function(e) {
            e.preventDefault();
            const replyDataId = $(this).attr("id").replace("showCommentFormReplyData", "");
            $("#commentsReplyData" + replyDataId).toggle();
        });


        // Refresh Reply Data  End
        $(document).on("click", "[id^=showCommentsEditForm]", function(e) {
            e.preventDefault();
            const commentEditId = $(this).attr("id").replace("showCommentsEditForm", "");
            $("#commentsEditFromComment" + commentEditId).toggle();
        });

        $(document).on("click", "[id^=showCommentFormEdit]", function(e) {
            e.preventDefault();
            const commentEditIdOne = $(this).attr("id").replace("showCommentFormEdit", "");
            $("#commentsEditFrom" + commentEditIdOne).toggle();
        });


        $(document).on("click", "[id^=showCommentFormEditData]", function(e) {
            e.preventDefault();
            const commentEditIdTwo = $(this).attr("id").replace("showCommentFormEditData", "");
            $("#videocommentEditTwo" + commentEditIdTwo).toggle();
        });
        // Refresh Reply Edit 

        // Refresh Reply Edit End 

        // Edit Save Ajax Start
        $(document).on("submit", "[id^=complaintOnEdit]", function(e) {
            e.preventDefault();
            const videoCommentData = $(this).attr("id").replace("complaintOnEdit", "");

            const loadingElement = document.getElementById("loading-on-comment-reply" + videoCommentData);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            $(".submit_button").prop("type", "button");

            const form = $(this)[0];
            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "image" to your actual file input name
            const file = fileInput ? fileInput.files[0] : null; // Ensure fileInput exists before accessing files
            $(".submit_button").prop("type", "button");

            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea
            const message = hiddenInput ? hiddenInput.value : '';

            const commentId = form.querySelector('input[name="commentId"]').value;
            const videoId = form.querySelector('input[name="videoId"]').value;

            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning


            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentId', commentId); // Append message if needed
                        formData.append('videoId', videoId); // Append message if needed
                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                $('#showPostAjax').html(data);
                                $('#collapseFive').collapse('show');
                                $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    }
                    , error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    }
                , });
            } else {
                $.ajax({
                    url: url
                    , type: "post"
                    , data: new FormData(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {
                        $('#showPostAjax').html(data);
                        $('#collapseFive').collapse('show');
                        $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $(".submit_button").prop("type", "submit");
                            $(".error_" + key + "").html(error[0]);
                        });
                    }
                });
            }
        });


        // Edit Save Ajax End


        $(document).on("submit", '#communityPost', function(e) {
            e.preventDefault();
            const loadingElement = document.getElementById("loading-on-reply");
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }

            const message = $(".textareaMessageData").val();
            const url = $(this).attr("action");
            const form = $(this)[0];
            $(".submit_button").prop("type", "button");
            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea

            const fileInput = form.querySelector('input[name="image[]"]');
            const files = fileInput ? fileInput.files : [];

            if (fileInput && fileInput.files.length > 0) {
                const files = Array.from(fileInput.files); // Convert FileList to an array
                const formData = new FormData();
                const promises = []; // Store promises for compression

                files.forEach((file, index) => {
                    const promise = new Promise((resolve, reject) => {
                        // Compress each file
                        new Compressor(file, {
                            quality: 0.5, // Adjust compression quality as needed
                            success(result) {
                                formData.append(`image[${index}]`, result, result.name); // Append compressed image
                                resolve();
                            }
                            , error(err) {
                                console.error(`Compression failed for file ${index}:`, err.message);
                                reject(err);
                            }
                        , });
                    });
                    promises.push(promise);
                });

                // Wait for all compressions to complete
                Promise.all(promises)
                    .then(() => {
                        // Add additional form data
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message

                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                $('#showPostAjax').html(data);
                                $('#communityPost')[0].reset(); // Reset form inputs
                                // Clear any image previews (if you have an image preview container)
                                $('#modalImagePreviewContainer').html(''); // Clear image preview container
                                // Hide the modal
                                $('#createPostModal').modal('hide');
                                // Optionally, hide the loading spinner
                                $('#loading-on-reply').hide();
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    })
                    .catch(err => {
                        console.error('Compression failed for one or more files:', err.message);
                        // Handle errors for failed compressions
                    });
            } else {
                $.ajax({
                    url: url
                    , type: 'post'
                    , data: (function() {
                        let formData = new FormData(this); // Create FormData from form
                        formData.append('message', message); // Append 'message' to FormData
                        return formData;
                    }).call(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {

                        $('#showPostAjax').html(data);
                        $('#communityPost')[0].reset(); // Reset form inputs
                        // Clear any image previews (if you have an image preview container)
                        $('#modalImagePreviewContainer').html(''); // Clear image preview container
                        // Hide the modal
                        $('#createPostModal').modal('hide');
                        // Optionally, hide the loading spinner
                        $('#loading-on-reply').hide();
                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key).html(error[0]);
                        });
                    }
                });

            }
        });




        $(document).on("submit", "[id^=communityPostReply]", function(e) {
            e.preventDefault();

            const communityPostReplyId = $(this).attr("id").replace("communityPostReply", "");

            const loadingElement = document.getElementById("loading-reply" + communityPostReplyId);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const commentable_id = $(this).find('input[name="commentable_id"]').val();
            const commentId = $(this).find('input[name="commentId"]').val();
            const message = $("#modalTextareaComments" + communityPostReplyId).val();
            const url = $(this).attr("action");
            const form = $(this)[0];
            $(".submit_button").prop("type", "button");
            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea

            const fileInput = form.querySelector('input[name="image[]"]');
            const files = fileInput ? fileInput.files : [];

            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning



            if (fileInput && fileInput.files.length > 0) {
                const files = Array.from(fileInput.files); // Convert FileList to an array
                const formData = new FormData();
                const promises = []; // Store promises for compression

                files.forEach((file, index) => {
                    const promise = new Promise((resolve, reject) => {
                        // Compress each file
                        new Compressor(file, {
                            quality: 0.5, // Adjust compression quality as needed
                            success(result) {
                                formData.append(`image[${index}]`, result, result.name); // Append compressed image
                                resolve();
                            }
                            , error(err) {
                                console.error(`Compression failed for file ${index}:`, err.message);
                                reject(err);
                            }
                        , });
                    });
                    promises.push(promise);
                });

                // Wait for all compressions to complete
                Promise.all(promises)
                    .then(() => {
                        // Add additional form data
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message
                        formData.append('commentable_id', commentable_id); // Append message
                        formData.append('commentId', commentId); // Append message

                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('.modal-backdrop').remove(); // Remove the backdrop
                                $('body').removeClass('modal-open').css({
                                    overflow: ''
                                    , 'padding-right': ''
                                });
                                $('#showPostAjax').html(data);
                                $('#myModal').modal('hide'); // Hide the modal
                                $("#videoCommentsReply" + dynamicValue).removeClass('d-none');

                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    })
                    .catch(err => {
                        console.error('Compression failed for one or more files:', err.message);
                        // Handle errors for failed compressions
                    });
            } else {
                $.ajax({
                    url: url
                    , type: 'post'
                    , data: (function() {
                        let formData = new FormData(this); // Create FormData from form
                        formData.append('message', message); // Append 'message' to FormData
                        return formData;
                    }).call(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {
                        $('.modal-backdrop').remove(); // Remove the backdrop
                        $('body').removeClass('modal-open').css({
                            overflow: ''
                            , 'padding-right': ''
                        });
                        $('#showPostAjax').html(data);
                        $('#myModal').modal('hide'); // Hide the modal
                        $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key).html(error[0]);
                        });
                    }
                });

            }
        });


        $(document).on("input", "[id^=textareaMessage]", function(e) {
            e.preventDefault();
            const textareaMessageId = $(this).attr("id").replace("textareaMessage", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessage" + textareaMessageId).html();
                $("#hiddenInput" + textareaMessageId).val(message);
            }
            let $editableDivEdit = $("#textareaMessage" + textareaMessageId);
            $editableDivEdit.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });

        $(document).on("submit", "[id^=editCommunityPost]", function(e) {
            e.preventDefault();
            const videoCommentData = $(this).attr("id").replace("editCommunityPost", "");
            const loadingElement = document.getElementById("loading-on-reply" + videoCommentData);

            if (loadingElement) {
                loadingElement.style.display = "inline";
            }



            const form = $(this)[0];
            const formData = new FormData(form);
            const message = $("#modalTextarea" + videoCommentData).val();

            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning

            const comment_id = $("#commentId" + videoCommentData).val();

            const fileInput = form.querySelector('input[name="image[]"]');

            const postimages = $(this).find('input[name="postimage"]').map(function() {
                return $(this).val(); // Get the value of each input
            }).get(); // Convert to a plain JavaScript array

            postimages.forEach((image, index) => {

                formData.append(`postimage[${index}]`, image);
            });

            const files = fileInput ? fileInput.files : [];
            const url = $(this).attr("action");

            if (fileInput && fileInput.files.length > 0) {
                const files = Array.from(fileInput.files); // Convert FileList to an array
                const promises = []; // Store promises for compression
                files.forEach((file, index) => {
                    const promise = new Promise((resolve, reject) => {
                        // Compress each file
                        new Compressor(file, {
                            quality: 0.5, // Adjust compression quality as needed
                            success(result) {
                                formData.append(`image[${index}]`, result, result.name); // Append compressed image
                                resolve();
                            }
                            , error(err) {
                                console.error(`Compression failed for file ${index}:`, err.message);
                                reject(err);
                            }
                        , });
                    });
                    promises.push(promise);
                });

                // Wait for all compressions to complete
                Promise.all(promises)
                    .then(() => {
                        // Add additional form data
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message
                        formData.append('comment_id', comment_id); // Append comment

                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('#showPostAjax').html(data);
                                $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                                $('#myModal').modal('hide'); // Hide the modal
                                $('.modal-backdrop').remove(); // Remove the backdrop
                                $('body').removeClass('modal-open').css({
                                    overflow: ''
                                    , 'padding-right': ''
                                });
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    })
                    .catch(err => {
                        console.error('Compression failed for one or more files:', err.message);
                        // Handle errors for failed compressions
                    });
            } else {

                $.ajax({
                    url: url
                    , type: 'post'
                    , data: (function() {
                        formData.append('message', message); // Append 'message' to FormData
                        return formData;
                    }).call(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {
                        $('#showPostAjax').html(data);
                        $("#videoCommentsReply" + dynamicValue).removeClass('d-none');

                        $('#myModal').modal('hide'); // Hide the modal
                        $('.modal-backdrop').remove(); // Remove the backdrop
                        $('body').removeClass('modal-open').css({
                            overflow: ''
                            , 'padding-right': ''
                        });

                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key).html(error[0]);
                        });
                    }
                });

            }


        });


        //   Save Comment 

        $(document).on("submit", "[id^=complaint-on-reply]", function(e) {
            e.preventDefault();
            const videoCommentData = $(this).attr("id").replace("complaint-on-reply", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentData);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            const form = $(this)[0];


            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning



            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "image" to your actual file input name
            const file = fileInput ? fileInput.files[0] : null; // Ensure fileInput exists before accessing files
            $(".submit_button").prop("type", "button");

            const hiddenInput = form.querySelector(
                'input[name="message"]'); // Target the hidden input instead of a textarea
            const message = hiddenInput ? hiddenInput.value : '';

            const commentId = form.querySelector('input[name="commentId"]').value;
            const commentable_id = form.querySelector('input[name="commentable_id"]').value;
            const is_replay = form.querySelector('input[name="is_replay"]').value;

            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentId', commentId); // Append message if needed
                        formData.append('commentable_id', commentable_id); // Append message if needed

                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {

                                $('#showPostAjax').html(data);
                                $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    }
                    , error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    }
                , });
            } else {
                $.ajax({
                    url: url
                    , type: "post"
                    , data: new FormData(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {
                        $('#showPostAjax').html(data);
                        $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $(".submit_button").prop("type", "submit");
                            $(".error_" + key + "").html(error[0]);
                        });
                    }
                });
            }


        });



        $(document).on("submit", "[id^=one-complaint-reply]", function(e) {
            e.preventDefault();
            const videoCommentReply = $(this).attr("id").replace("one-complaint-reply", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentReply);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning
            const url = $(this).attr("action");
            $(".submit_button").prop("type", "button");
            $.ajax({
                url: url
                , type: "post"
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                    $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $(".submit_button").prop("type", "submit");
                        $(".error_" + key + "").html(error[0]);
                    });
                }
            });
        });



        $(document).on("submit", "[id^=reply-on-complaint-two]", function(e) {
            e.preventDefault();
            const videoCommentReply = $(this).attr("id").replace("reply-on-complaint-two", "");
            const loadingElement = document.getElementById("loadingOnReply" + videoCommentReply);
            if (loadingElement) {
                loadingElement.style.display = "inline";
            }
            const url = $(this).attr("action");
            const dataTarget = $(this).data("target") || $(this).attr("data-target");
            const dynamicValue = dataTarget.replace(/^\D+/g, ''); // Remove all non-digits at the beginning

            $(".submit_button").prop("type", "button");
            $.ajax({
                url: url
                , type: "post"
                , data: new FormData(this)
                , contentType: false
                , cache: false
                , processData: false
                , success: function(data) {
                    $("#videoComments").html(data);
                    $('#collapseFive').collapse('show');
                    $("#videoCommentsReply" + dynamicValue).removeClass('d-none');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $(".submit_button").prop("type", "submit");
                        $(".error_" + key + "").html(error[0]);
                    });
                }
            });
        });
        //    Refresh Ajax End


        // Comment Message Script Start
        $(document).on("input", "[id^=textareaMessage]", function(e) {
            e.preventDefault();
            const textareaMessageId = $(this).attr("id").replace("textareaMessage", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessage" + textareaMessageId).html();
                $("#hiddenInput" + textareaMessageId).val(message);
            }
            let $editableDivEdit = $("#textareaMessage" + textareaMessageId);
            $editableDivEdit.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });


        $(document).on("input", "[id^=textareaMessageReply]", function(e) {
            e.preventDefault();
            const textareaMessageId = $(this).attr("id").replace("textareaMessageReply", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessageReply" + textareaMessageId).html();
                $("#hiddenInputReply" + textareaMessageId).val(message);
            }
            let $editableDivEditReply = $("#textareaMessageReply" + textareaMessageId);
            $editableDivEditReply.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });



        $(document).on("input", "[id^=textareaMessageData]", function(e) {
            e.preventDefault();
            const textareaMessageId = $(this).attr("id").replace("textareaMessageData", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessageData" + textareaMessageId).html();
                $("#hiddenInputReplyData" + textareaMessageId).val(message);
            }
            let $editableDivEditReply = $("#textareaMessageData" + textareaMessageId);
            $editableDivEditReply.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });



        $(document).on("input", "[id^=textareaMessageData]", function(e) {
            e.preventDefault();
            const textareaMessageId = $(this).attr("id").replace("textareaMessageData", "");

            function updateHiddenEditInput() {
                const message = $("#textareaMessageData" + textareaMessageId).html();
                $("#hiddenInputReplyData" + textareaMessageId).val(message);
            }
            let $editableDivEditReply = $("#textareaMessageData" + textareaMessageId);
            $editableDivEditReply.on("input", updateHiddenEditInput);
            updateHiddenEditInput();
        });



        $(document).on("input", "[id^=textareaEditCommentMessage]", function(e) {
            e.preventDefault();
            const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditCommentMessage", "");

            function HiddenEditInput() {
                const message = $("#textareaEditCommentMessage" + textareaEditCommentMessage).html();
                $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
            }
            let $editableDivEdit = $("#textareaEditMessage" + textareaEditCommentMessage);
            $editableDivEdit.on("input", textareaEditCommentMessage);
            HiddenEditInput();
        });


        $(document).on("input", "[id^=textareaEditMessageReply]", function(e) {
            e.preventDefault();
            const textareaEditCommentMessage = $(this).attr("id").replace("textareaEditMessageReply", "");

            function HiddenEditInput() {
                const message = $("#textareaEditMessageReply" + textareaEditCommentMessage).html();
                $("#hiddenInputEditMessage" + textareaEditCommentMessage).val(message);
            }
            HiddenEditInput();
        });

        $(document).on("input", "[id^=textareaEditMessageData]", function(e) {
            e.preventDefault();
            const textareaCommentMessage = $(this).attr("id").replace("textareaEditMessageData", "");

            function HiddenEditInput() {
                const message = $("#textareaEditMessageData" + textareaCommentMessage).html();
                $("#hiddenInputEditData" + textareaCommentMessage).val(message);
            }
            HiddenEditInput();
        });




        // Edit Comment Message End 

        // Comment Reply Image Show Start
        $(document).on("change", "[id^=replycommentImage]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageId = $(this).attr("id").replace("replycommentImage", "");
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
                    $('#imageContainerComplainReply' + textareaImageId).empty();
                    $('#imageContainerComplainReply' + textareaImageId).append(img);
                };
                reader.readAsDataURL(file);
            }
        });




        $(document).on("change", "[id^=imageReplyChield]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreply = $(this).attr("id").replace("imageReplyChield", "");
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
                    $('#imageContainerComplainReplyOne' + textareaImageIdreply).empty();
                    $('#imageContainerComplainReplyOne' + textareaImageIdreply).append(img);
                };
                reader.readAsDataURL(file);
            }
        });




        $(document).on("change", "[id^=imageReplyreplyData]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwoData = $(this).attr("id").replace("imageReplyreplyData", "");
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
                    $('#imageContainerComplainReplyData' + textareaImageIdreplyTwoData).empty();
                    $('#imageContainerComplainReplyData' + textareaImageIdreplyTwoData).append(img);
                };
                reader.readAsDataURL(file);
            }
        });



        $(document).on("change", "[id^=editImageReplyData]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const imageIdreplyTwoData = $(this).attr("id").replace("editImageReplyData", "");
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
                    $('#ContainerComplainReplyUpdate' + imageIdreplyTwoData).empty();
                    $('#ContainerComplainReplyUpdate' + imageIdreplyTwoData).append(img);
                };
                reader.readAsDataURL(file);
            }
        });

        // Comment Reply Image Show End

        // Comment Show Image Show Start



        $(document).on("change", "[id^=editImageReply]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdReply = $(this).attr("id").replace("editImageReply", "");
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
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdReply).empty();
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdReply).append(img);
                };
                reader.readAsDataURL(file);
            }
        });


        $(document).on("change", "[id^=imageReplyEditOne]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwo = $(this).attr("id").replace("imageReplyEditOne", "");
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
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdreplyTwo).empty();
                    $('#imageContainerComplainReplyUpdate' + textareaImageIdreplyTwo).append(img);
                };
                reader.readAsDataURL(file);
            }
        });

        $(document).on("click", "[id^=commentUserImage]", function(event) {
            event.preventDefault();
            const showPopupId = $(this).attr("id").replace("commentUserImage", "");
            const showPopup = $(this).attr("id").replace("popup", "");
            const $popup = $('#popup');
            const $popupImg = $('#popup-img');
            const $closeBtn = $('#close-btn');
            $popup.show();
            $popupImg.attr('src', $(this).attr('src'));

        })

        $(document).on("click", "[id^=commentImage]", function(event) {
            event.preventDefault();



            const showPopupCommentId = $(this).attr("id").replace("commentImage", "");
            const showPopupComment = $(this).attr("id").replace("popup", "");
            const $popupComment = $('#popup');
            const $popupCommentImg = $('#popup-img');
            const $closeBtnComment = $('#close-btn');
            $popupComment.show();
            $popupCommentImg.attr('src', $(this).attr('src'));
        })



        // Comment Show Image Show End

    </script>
    <script src="https://cdn.jsdelivr.net/npm/compressorjs@1.1.1/dist/compressor.min.js"></script>

    <script>
        $(document).on('submit', '#video-on-reply', function(e) {
            e.preventDefault();
            // Show a loading indicator
            document.getElementById('loading-on-reply').style.display = 'inline';
            const url = $(this).attr('action');
            const form = this;
            // Disable submit button
            $('.submit_button').prop('type', 'button');
            // Get the file input and selected file
            const fileInput = form.querySelector(
                'input[name="image"]'); // Change "video" to your actual file input name
            const file = fileInput.files[0];
            const message = form.querySelector('textarea[name="message"]').value;
            const commentable_id = form.querySelector('input[name="commentable_id"]').value;
            const videoid = form.querySelector('input[name="videoid"]').value;

            if (file) {
                // Compress the file
                new Compressor(file, {
                    quality: 0.5, // Adjust compression quality as needed
                    success(result) {
                        const formData = new FormData();
                        formData.append('image', result, result.name); // Append compressed image
                        formData.append('_token', '{{ csrf_token() }}'); // CSRF token
                        formData.append('message', message); // Append message if needed
                        formData.append('commentable_id', commentable_id); // Append message if needed
                        formData.append('videoid', videoid); // Append message if needed
                        // AJAX request with Fetch API
                        fetch(url, {
                                method: 'POST'
                                , body: formData
                            , })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Handle success response
                                $('#videoComments').html(
                                    data); // Assuming you're updating video comments
                                $('#collapseFive').collapse('show');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // Handle errors
                            })
                            .finally(() => {
                                // Re-enable submit button after the process is complete
                                $('.submit_button').prop('type', 'submit');
                            });
                    }
                    , error(err) {
                        console.error('Compression failed:', err.message);
                        // Handle compression error
                    }
                , });
            } else {

                $.ajax({
                    url: url
                    , type: 'post'
                    , data: new FormData(this)
                    , contentType: false
                    , cache: false
                    , processData: false
                    , success: function(data) {
                        $('#videoComments').html(data);
                        $('#collapseFive').collapse('show');
                    }
                    , error: function(err) {
                        let error = err.responseJSON;
                        $.each(error.errors, function(key, error) {
                            $('.submit_button').prop('type', 'submit');
                            $('.error_' + key + '').html(error[0]);
                        });
                    }
                });
            }
        });


        $(document).on('click', '#videoButtonImage', function(e) {
            e.preventDefault();

            const videoButtonImage = document.getElementById("videoButtonImage");
            videoButtonImage.style.display = "none";

            const videoIdButton = document.getElementById("videoIdButton");
            videoIdButton.style.display = "inline";
            // const url = '{{ route('student.show.video.count') }}';
            const url = "{{ url('student/show/video/count') }}"; // Clean URL without query parameters
            const videoId = 123; // Assigning videoId for the request data
            $.ajax({
                url: url, // The URL remains clean
                type: "get"
                , data: {
                    'videoId': videoId // Passing the videoId in the data, not in the URL
                }
                , success: function(data) {
                    $("#videoComments").html(''); // Clear existing comments
                    $("#videoComments").html(data); // Add new comments
                    $('#collapseFive').collapse('show');
                }
                , error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(key, error) {
                        $(".submit_button").prop("type", "submit");
                        $(".error_" + key + "").html(error[0]);
                    });
                }
            });
        });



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


        function autoResize(textarea) {
            textarea.style.height = 'auto'; // Reset height
            textarea.style.height = textarea.scrollHeight + 'px'; // Adjust to content height
        }


        $(document).on("click", "[id^=checkAllLike]", function(event) {
            event.preventDefault();
            const checkWhoLikeId = $(this).attr("id").replace("checkAllLike", "");
            $("#isLike" + checkWhoLikeId).addClass('d-none');
            $("#mainLike" + checkWhoLikeId).removeClass('d-none');
            $("#isAreLove" + checkWhoLikeId).addClass('d-none');
            $("#isHaha" + checkWhoLikeId).addClass('d-none');
            $("#isAngry" + checkWhoLikeId).addClass('d-none');
            $("#isSad" + checkWhoLikeId).addClass('d-none');

            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");

            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
        })



        $(document).on("click", "[id^=checkWhoLike]", function(event) {
            event.preventDefault();
            
            const checkWhoLikeId = $(this).attr("id").replace("checkWhoLike", "");

            $("#isLike" + checkWhoLikeId).removeClass('d-none');
            $("#mainLike" + checkWhoLikeId).addClass('d-none');
            $("#isAreLove" + checkWhoLikeId).addClass('d-none');
            $("#isHaha" + checkWhoLikeId).addClass('d-none');
            $("#isAngry" + checkWhoLikeId).addClass('d-none');
            $("#isSad" + checkWhoLikeId).addClass('d-none');

            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");

            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
        })

        $(document).on("click", "[id^=checkWhoLove]", function(event) {
            event.preventDefault();
            const checkWhoLikeId = $(this).attr("id").replace("checkWhoLove", "");
            $("#mainLike" + checkWhoLikeId).addClass('d-none');
            $("#isLike" + checkWhoLikeId).addClass('d-none');
            $("#isAreLove" + checkWhoLikeId).removeClass('d-none');
            $("#isHaha" + checkWhoLikeId).addClass('d-none');
            $("#isAngry" + checkWhoLikeId).addClass('d-none');
            $("#isSad" + checkWhoLikeId).addClass('d-none');
            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");

            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
        })


        $(document).on("click", "[id^=checkWhoHaha]", function(event) {
            event.preventDefault();
            const checkWhoLikeId = $(this).attr("id").replace("checkWhoHaha", "");
            $("#mainLike" + checkWhoLikeId).addClass('d-none');
            $("#isLike" + checkWhoLikeId).addClass('d-none');
            $("#isAreLove" + checkWhoLikeId).addClass('d-none');
            $("#isHaha" + checkWhoLikeId).removeClass('d-none');
            $("#isAngry" + checkWhoLikeId).addClass('d-none');
            $("#isSad" + checkWhoLikeId).addClass('d-none');

            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");

            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
        })

        $(document).on("click", "[id^=checkWhoAngry]", function(event) {
            event.preventDefault();
            const checkWhoLikeId = $(this).attr("id").replace("checkWhoAngry", "");
            $("#mainLike" + checkWhoLikeId).addClass('d-none');
            $("#isLike" + checkWhoLikeId).addClass('d-none');
            $("#isAreLove" + checkWhoLikeId).addClass('d-none');
            $("#isHaha" + checkWhoLikeId).addClass('d-none');
            $("#isAngry" + checkWhoLikeId).removeClass('d-none');
            $("#isSad" + checkWhoLikeId).addClass('d-none');

            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");

            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
        })


        $(document).on("click", "[id^=checkWhoSad]", function(event) {
            event.preventDefault();
            const checkWhoLikeId = $(this).attr("id").replace("checkWhoSad", "");
            $("#mainLike" + checkWhoLikeId).addClass('d-none');
            $("#isLike" + checkWhoLikeId).addClass('d-none');
            $("#isAreLove" + checkWhoLikeId).addClass('d-none');
            $("#isHaha" + checkWhoLikeId).addClass('d-none');
            $("#isAngry" + checkWhoLikeId).addClass('d-none');
            $("#isSad" + checkWhoLikeId).removeClass('d-none');


            const emoji = $(this);
            const emojiWidth = emoji.outerWidth();
            const emojiPosition = emoji.position().left;
            const reactionLine = $(".selected-reaction-line");
            // Move the green line under the selected emoji
            reactionLine.css({
                "left": emojiPosition + "px",
                "width": emojiWidth + "px",
                "display": "block"
            });
            
        })


    </script>

</body>

</html>
