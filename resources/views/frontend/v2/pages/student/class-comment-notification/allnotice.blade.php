@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')
    <style>
        .table-like-header,
        .table-like-row {
            display: flex;
            border-bottom: 1px solid #dee2e6;
            padding: 1px;
            background-color: #f8f9fa;
        }

        .table-like-row {
            background-color: #fff;
        }

        .table-like-row>div {
            padding: 3px;
            border-right: 1px solid #dee2e6;
        }

        .table-like-row>div:last-child {
            border-right: 0;
        }

        .table-like-container {
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
            overflow: hidden;
        }
    </style>
@endsection
@section('student_content')
    <div class="table-custom">
        <div class="row">
            <div class="table-like-container">
                <h1 class="text-center mt-2">Notice Board</h1>
                @foreach ($notifications as $key => $notification)
                    @if ($notification->type == 'App\Notifications\StudentNotification')
                        <?php
                        
                        if (is_string($notification->data)) {
                            $notificationData = json_decode($notification->data, true);
                        } else {
                            $notificationData = $notification->data;
                        }
                        
                        // $videoId = $notificationData['videoId'];
                        // $userId = $notificationData['userComment'];
                        // $courseId = $notificationData['courseId'];
                        // $user = App\Models\User::where('id', $userId)->first();
                        // $video = App\Models\Video::where('id', $videoId)->first();
                        // $course = App\Models\Course::where('id', $courseId)->first();
                        ?>


                        <div class="table-like-row mt-2 text-dark"
                            style="{{ $notification->read_at == null ? 'background-color: #e4eaf0;' : '' }}">
                            <div>
                               
                                <div class="d-flex">
                                    @if($notification->type == 'App\Notifications\StudentNotification')
                                    <img src="{{ asset('frontend/images/Ensiner_Admin_logo.png') }}" alt="" class="avatar-md rounded-circle">
                                    @endif
                                <div class="ms-3 justify-content-center">
                                    <p style="margin-bottom: 0px !important;">
                                        <span class="fw-bold text-dark">Message From Ensiner</span>

                                    </p>
                                    <div class="long-text" style="text-align: justify !important;">

                                        <p class="text-dark" style="width: 100% !important; text-align: justify !important; padding-bottom: 0px !important; margin-bottom: 2px; !important; padding-right: 10px !important;"> {{ $notification->data['message'] }}</p>
                                    </div>
                                    <span class="fs-6 text-muted">
                                        <span>
                                            <span class="fe fe-watch text-success me-1"></span>{{ $notification->created_at->format("M d") }}</span>
                                        <span class="ms-1">{{ $notification->created_at->format("H:i A") }}</span>
                                    </span>
                                </div>


                        </div>
                                
                            </div>
                        </div>

                    @else
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection
