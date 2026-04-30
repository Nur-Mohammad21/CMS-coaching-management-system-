
@foreach ($comments as $comment)
<p class="d-none">{{ $i++ }} {{ $j++ }}</p>


@if ($comment->image)
    {{-- <div class="ms-4 mb-1 position-relative {{ $comment->commentable_id == null ? 'replay-comment-border' : '' }} "> --}}
    <div
        class="ms-4 mb-1 position-relative {{ $comment->commentable_id == null ? 'replay-comment-border' . $comment->id : '' }}">
    @else
        <div
            class="ms-4 mb-1 position-relative {{ $comment->commentable_id == null ? 'replay-comment-border-sm' . $comment->id : '' }} ">
@endif
<div class="row">
    <div class="col-2 mt-3" style="padding-top: 10px; padding-right: 10px;">
        <div class="d-inline-block" style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;">
            <img class="w-100 h-100" src="{{ asset($comment->user->image ?? '') }}" alt=""> &nbsp;
        </div>
    </div>

    <div class="col-8 mt-3">
        <div class="post-message p-2 justify-content-around rounded"
            style="background: rgb(238, 236, 236); display: inline-block; border-radius: 15px !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-1">
                    <p class="m-0 p-0 fw-bold">
                        {{ $comment->user->name ?? '' }}</p>
                </div>
            </div>

            <div
                style="text-align: justify; margin: auto; overflow-wrap: break-word; word-break: break-word; hyphens: auto;">
                <p style="text-align: justify; font-family: sans-serif; margin: 0;">
                    {{ $comment->message ?? '' }}</p>
            </div>
        </div>

        @php
            $message = $comment->message ?? '';
            $characterCount = (int) strlen($message);
           $showCharecterCount = (int) strlen($message);
         
        @endphp

       
        @if ($comment->image)
            @php

                if ($characterCount < 100) {
                    $characterCount = $characterCount + 350;
                } elseif ($characterCount > 100 && $characterCount < 300) {
                    $characterCount = $characterCount + 130;
                } elseif ($characterCount > 300 && $characterCount < 500) {
                    $characterCount = $characterCount - 150;
                } elseif ($characterCount > 500 && $characterCount < 600) {
                    $characterCount = $characterCount + 500;
                } elseif ($characterCount > 600 && $characterCount < 800) {
                    $characterCount = $characterCount + 200;
                } elseif ($characterCount > 800 && $characterCount < 1000) {
                    $characterCount = $characterCount - 600;
                }
            @endphp
        @else
            @php
                $message = $comment->message ?? '';
                $characterCount = (int) strlen($message);
                if ($characterCount < 100) {
                    $characterCount = $characterCount + 100;
                } elseif ($characterCount > 100 && $characterCount < 300) {
                    $characterCount = $characterCount + 100;
                } elseif ($characterCount > 300 && $characterCount < 500) {
                    $characterCount = $characterCount - 100;
                } elseif ($characterCount > 500 && $characterCount < 600) {
                    $characterCount = $characterCount - 100;
                } elseif ($characterCount > 600 && $characterCount < 800) {
                    $characterCount = $characterCount - 700;
                } elseif ($characterCount > 800 && $characterCount < 1000) {
                    $characterCount = $characterCount - 800;
                }
            @endphp
        @endif
        {{-- <div style="font-size: 8px;">{{ $characterCount + 1000 }}</div> --}}


       <style>
            .replay-comment-border{{ $comment->id }}:before {
                content: "";
                border-left: 2px solid #cbd5e1;
                padding-left: 10px;
                border-radius: 0 0 0 100px;
                position: absolute;
                height: {{ $characterCount }}px;
                top: -320px;
                left: -10px;
                border-bottom-left-radius: 20px;
            }

            .replay-comment-border-sm{{ $comment->id }}:before {
                content: "";
                border-left: 2px solid #cbd5e1;
                padding-left: 10px;
                border-radius: 0 0 0 100px;
                position: absolute;
                height: 100px;
                top: -57px;
                left: -10px;
                border-bottom-left-radius: 20px;
            }

        </style>

        @if ($comment->image)
            <div>
                <img style="height: 250px; width: auto; border-radius: 5% !important;" class="img img-fluid"
                    src="{{ asset($comment->image ?? '') }}" alt="">
            </div>
        @else
        @endif

        @php
            $now = \Carbon\Carbon::now();
            $created_at = \Carbon\Carbon::parse($comment->created_at);

            $diffInSeconds = $now->diffInSeconds($created_at);
            $diffInMinutes = $now->diffInMinutes($created_at);
            $diffInHours = $now->diffInHours($created_at);
            $diffInDays = $now->diffInDays($created_at);
            $diffInWeeks = $now->diffInWeeks($created_at);
            $diffInMonths = $now->diffInMonths($created_at);
            $diffInYears = $now->diffInYears($created_at);

            if ($diffInSeconds < 60) {
                $timeAgo = "{$diffInSeconds}s";
            } elseif ($diffInMinutes < 60) {
                $timeAgo = "{$diffInMinutes}m";
            } elseif ($diffInHours < 24) {
                $timeAgo = "{$diffInHours}h";
            } elseif ($diffInDays < 7) {
                $timeAgo = "{$diffInDays}d";
            } elseif ($diffInWeeks < 4) {
                $timeAgo = "{$diffInWeeks}w";
            } elseif ($diffInMonths < 12) {
                $timeAgo = "{$diffInMonths}mo";
            } else {
                $timeAgo = "{$diffInYears}y";
            }
        @endphp

        <div class="d-flex" style="text-align: center;">
            <p>{{ $timeAgo }}</p>
            &nbsp; &nbsp; &nbsp;<p><a href="#" class="text-muted"
                    onclick="showReplyForm('replyForm{{ $i + $j }}')">Reply</a></p>
                    &nbsp; &nbsp; &nbsp;   <p>{{ $showCharecterCount }}Ch</p> &nbsp; &nbsp; &nbsp;

                    <p>
                        <a href="">Edit</a>
                            {{-- <div class="text-right" style="cursor: pointer;">
                                <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
                                </h4>
                                <div class="dropdown ms-auto">
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" onclick="showReplyFormEdit('{{ $comment->id }}')">
                                                <span class="dropdown-item editConnemts" style="cursor: pointer;">
                                                    <i class="mdi mdi-book-edit"></i> Edit
                                                </span>
                                            </a>
                                        </li>
                                        <li>
                                            <span class="dropdown-item" style="cursor: pointer;">
                                                <a href="javascript:void(0)"
                                                    onclick="event.preventDefault();document.getElementById('deleteForm').submit();">
                    
                                                    <i class="mdi mdi-trash-can"></i> Delete
                                                </a>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                           
                        </div> --}}
                    </p> &nbsp; &nbsp; &nbsp;
                    <p>Delete</p>
        </div>
    </div>

    {{-- <div class="col-1 mt-3">
        <div class="text-right" style="cursor: pointer;">
            <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
            </h4>
            <div class="dropdown ms-auto">
                <ul class="dropdown-menu">
                    <li>
                        <a href="#" onclick="showReplyFormEdit('{{ $comment->id }}')">
                            <span class="dropdown-item editConnemts" style="cursor: pointer;">
                                <i class="mdi mdi-book-edit"></i> Edit
                            </span>
                        </a>
                    </li>
                    <li>
                        <span class="dropdown-item" style="cursor: pointer;">
                            <a href="javascript:void(0)"
                                onclick="event.preventDefault();document.getElementById('deleteForm').submit();">

                                <i class="mdi mdi-trash-can"></i> Delete
                            </a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div> --}}
</div>
<div id="replyForm{{ $i + $j }}" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
    style="scroll-margin-top: 100px;">
    <form id="complaint-on-reply" action="{{ route('student.complain-replay-store') }}" method="post"
        enctype="multipart/form-data">
        @csrf
        <div class="">
            <textarea name="message" class="form-control " id=""></textarea>
        </div>
        <div class="my-2">
            <label for="imageReply{{ $i }}">
                <div id="imageContainerComplainReply{{ $i }}" style="width: 100px; height: auto;">
                </div>
                <i class="mdi mdi-image mdi-24px"></i>
                <input type="file" id="imageReply{{ $i }}" name="image"
                    class="hidden sr-only imageInputComplainReply{{ $i }}" hidden>
            </label>
            <input type="hidden" id="commentId" name="commentId" value="{{ $comment->id ?? '' }}">
            <input type="hidden" name="commentable_id" value="{{ $complain->id ?? '' }}">
            <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
        </div>

        <div style="text-align: right !important;">
            <img id="loading-on-reply" src="{{ asset('img/VAyR.gif') }}" alt=""
                style="height: 40px; width: 40px; display: none;">
        </div>
    </form>
</div>
@include('frontend.v2.pages.student.complain.comment', ['comments' => $comment->replayComments])
</div>
@endforeach
