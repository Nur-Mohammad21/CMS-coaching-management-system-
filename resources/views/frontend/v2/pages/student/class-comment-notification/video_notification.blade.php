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
                <h1 class="text-center mt-2">All Notifications </h1>
                @foreach ($notifications as $key => $notification)
                    @if ($notification->type == 'App\Notifications\StudentVideoNitification')
                        <?php
                        
                        if (is_string($notification->data)) {
                            $notificationData = json_decode($notification->data, true);
                        } else {
                            $notificationData = $notification->data;
                        }
                        
                        $videoId = $notificationData['videoId'];
                        $userId = $notificationData['userComment'];
                        $courseId = $notificationData['courseId'];
                        $user = App\Models\User::where('id', $userId)->first();
                        $video = App\Models\Video::where('id', $videoId)->first();
                        $course = App\Models\Course::where('id', $courseId)->first();
                        ?>


                        <div class="table-like-row mt-2 text-dark"
                            style="{{ $notification->read_at == null ? 'background-color: #e4eaf0;' : '' }}">
                            <div>
                                <a class="text-body text-bg-dark"
                                    href="{{ route('student.show-video', ['id' => $videoId, 'notificationId' => $notification->id]) }}"
                                    style="color: black !important;">
                                    <div class="d-flex">
                                        <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                            alt="" class="avatar-md rounded-circle">
                                            <div class="ms-3 justify-content-center">
                                                @if ($user->type == 'super_admin')
                                                    <p style="margin-bottom: 0px !important;"> <span
                                                            class="fw-bold">
                                                            {{ $user->name }}</span> replied to the question you
                                                        asked
                                                        at class video: <span class="fw-bold">
                                                            “{{ $video->title }}”</span> <span> At Course </span>
                                                        <span class="fw-bold">{{ $course->title }}</span>
                                                    </p>
                                                @else
                                                    <p style="margin-bottom: 0px !important;"> <span
                                                            class="fw-bold">
                                                            {{ $user->name }}</span> Commented on your Reply at
                                                        class
                                                        video: <span class="fw-bold">
                                                            “{{ $video->title }}”</span> <span> At Course </span>
                                                        <span class="fw-bold">{{ $course->title }}</span>
                                                    </p>
                                                @endif
                                                <div class="long-text" style="text-align: justify !important;">
                                                    <?php
                                                    $plainTextMessage = strip_tags($notificationData['message']);
                                                    
                                                    $limitedMessage = Str::limit($plainTextMessage, 20);
                                                    ?>
                                                    {!! $plainTextMessage !!}
                                                </div>
                                                <div style="font-size: 10px;">
                                                    {{ $notification->created_at->format('M d') }} &nbsp;
                                                    {{ $notification->created_at->format('h:i A') }}</div>
                                            </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @elseif ($notification->type == 'App\Notifications\ComplainNotification')
                        @php

                            if (is_string($notification->data)) {
                                $notificationData = json_decode($notification->data, true);
                            } else {
                                $notificationData = $notification->data;
                            }

                            $comment = App\Models\Comment::where('id', $notificationData['commemtId'])->first();
                            $complain = App\Models\Complain::where('id', $notificationData['complainId'])->first();
                            $user = App\Models\User::where('id', $notificationData['userCommentId'])->first();
                      
                            @endphp
                    
                        <div class="table-like-row mt-2 text-dark"
                        style="{{ $notification->read_at == null ? 'background-color: #e4eaf0;' : '' }}">
                        <div>
                            <a class="text-body text-bg-dark"
                                href="{{ route('student.complain.index', ['notificationId' => $notification->id]) }}"
                                style="color: black !important;">
                                <div class="d-flex">
                                    <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                        alt="" class="avatar-md rounded-circle">
                                        <div class="ms-3 justify-content-center">
                                            @if ($user->type == 'super_admin')
                                                <p style="margin-bottom: 0px !important;"> <span
                                                        class="fw-bold">
                                                        {{ $user->name }}</span> replied on your complain
                                                    at topic : <span class="fw-bold">
                                                        “@if(isset($complain->type))
                                                        {{ $complain->type }}
                                                    @endif”</span> <span> At Comment
                                                </p>
                                            @else
                                                <p style="margin-bottom: 0px !important;"> <span
                                                        class="fw-bold">
                                                        {{ $user->name }}</span> You replied on your complain
                                                    
                                                    at topic : <span class="fw-bold">
                                                        “{{ $complain->type }}”</span> <span> At Comment
                                                </p>
                                            @endif
                                            <div class="long-text" style="text-align: justify !important;">
                                                <?php
                                                $plainTextMessage = strip_tags($notificationData['message']);
                                                
                                                $limitedMessage = Str::limit($plainTextMessage, 20);
                                                ?>
                                                {!! $plainTextMessage !!}
                                            </div>
                                            <div style="font-size: 10px;">
                                                {{ $notification->created_at->format('M d') }} &nbsp;
                                                {{ $notification->created_at->format('h:i A') }}</div>
                                        </div>
                                </div>
                            </a>
                        </div>
                    </div>



                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection
