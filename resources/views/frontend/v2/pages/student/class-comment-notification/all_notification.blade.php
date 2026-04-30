@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('style')
    <style>
        .list-group-flush.admin-replay>.list-group-item {
            border-bottom: 6px dotted #f2f2f2;
        }

        .table-like-header,
        .table-like-row {
            display: flex;
            border-bottom: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }

        .table-like-row {
            background-color: #fff;
        }

        .table-like-row>div {
            padding: 0px;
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
    @php
        $notifications = App\Models\Notification::where('notifiable_id', Auth::id())
            ->orderBy('created_at', 'DESC')
            ->where('type', ['App\Notifications\StudentVideoNitification'])
            ->orWhere(function ($query) {
                $query->whereJsonContains('data->userComment', Auth::id());
            })
            ->get();
    @endphp
    <div class="row">
        <div class="col-md-12">
            <!-- Card -->
            <div class="card">
                <!-- Card body -->
                    <div class="table-custom">
                        <!-- Table Row 1 -->
                        <div class="row">
                            <div class="">
                                <h1 class="text-center mt-2">My Class Comments</h1>
                                <!-- Rows -->
                                @foreach ($notifications as $key => $notification)
                                    @php
                                        $data = json_decode($notification->data, true);
                                        $video = App\Models\Video::where('id', $data['videoId'])->first();
                                        $user = App\Models\User::where('id', $data['userComment'])->first();
                                        $course = App\Models\Course::where('id', $data['courseId'])->first();
                                    @endphp
                                    <div class="table-like-row mt-2 text-dark"
                                        style="margin-bottom: 10px !important; text-align: justify; margin-left: 2px !important; background-color:  {{ $notification->read_at == null ? '#E7F3FF' : '#ffffff' }}">
                                        <div>
                                            <a class="text-body text-bg-dark"
                                                href="{{ route('student.show-video', ['id' => $video->id, 'notificationId' => $notification->id]) }}"
                                                style="color: black !important;">
                                                <div class="d-flex">
                                                    <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                        alt="" class="avatar-md rounded-circle">
                                                    <div class="ms-3 justify-content-center px-1">
                                                        @if ($user->id == Auth::id())
                                                            <p style="margin-bottom: 0px !important;"> You replied to the
                                                                question
                                                                at class video: <span class="fw-bold">
                                                                    “{{ $video->title }}”</span> <span> At Course </span>
                                                                <span class="fw-bold">{{ $course->title }}</span></p>
                                                        @else
                                                            @if ($user->type == 'super_admin')
                                                                <p style="margin-bottom: 0px !important;"> <span
                                                                        class="fw-bold">
                                                                        {{ $user->name }}</span> replied to the question
                                                                    you asked
                                                                    at class video: <span class="fw-bold">
                                                                        “{{ $video->title }}”</span> <span> At Course
                                                                    </span> <span
                                                                        class="fw-bold">{{ $course->title }}</span></p>
                                                            @else
                                                                <p style="margin-bottom: 0px !important;"> <span
                                                                        class="fw-bold">
                                                                        {{ $user->name }}</span> Commented on your Reply
                                                                    at class
                                                                    video: <span class="fw-bold">
                                                                        “{{ $video->title }}”</span> <span> At Course
                                                                    </span> <span
                                                                        class="fw-bold">{{ $course->title }}</span></p>
                                                            @endif
                                                        @endif
                                                        <span>
                                                            <?php
                                                            $plainTextMessage = strip_tags($data['message']);
                                                            
                                                            $limitedMessage = Str::limit($plainTextMessage, 20);
                                                            ?>
                                                            {!! $limitedMessage !!}
                                                        </span>
                                                        <div style="font-size: 10px;">
                                                            {{ $notification->created_at->format('M d') }} &nbsp;
                                                            {{ $notification->created_at->format('h:i A') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection
