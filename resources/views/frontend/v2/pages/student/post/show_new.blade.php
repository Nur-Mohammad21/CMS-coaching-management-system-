{{--@extends('frontend.v2.layout.app')
@section('style')
    <style>
        .scrollbar
        {
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 25px;
        }
        #style-3::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar
        {
            width: 6px;
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar-thumb
        {
            background-color: #000000;
        }

    </style>
@endsection--}}
    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name')  }} || @yield('title','Laravel')</title>
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/ensiner_logo.png') }}">
    <link rel="stylesheet" href="{{ asset('/') }}frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link href="{{ asset('/') }}frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="{{ asset('/') }}frontend/libs/tiny-slider/dist/tiny-slider.css" rel="stylesheet">


    <style>
        .scrollbar
        {
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 25px;
        }
        #style-3::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar
        {
            width: 6px;
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar-thumb
        {
            border-radius: 50px;
            background-color: #000000;
        }
        .replay-comment-border:before{
            content: "";
            border-left: 1.5px solid #cbd5e1;
            padding-left: 10px;
            border-radius: 0 0 0 50px;
            position: absolute;
            height: 152px;
            top: -29px;
            left: -10px;
        }
    </style>
</head>
<body style="overflow:hidden;">
@include('sweetalert::alert')
<div class="" style="background: radial-gradient(#ffff0063,#a2ff97,#dfffc0a1);">
    @php
        $user = auth()->user();
    @endphp
    <div class="row">
        <div class="col-md-5 mx-auto scrollbar" id="style-3" style="overflow-y: scroll;min-height: 100vh;">
            <div class="px-3" style="position: sticky;top: 0px;background: black;color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <a href="{{ route('student.dashboard') }}">
                            <i class="mdi mdi-home mdi-24px"></i>
                        </a>
                    </div>
                    <div class="">
                        <h5 class="text-white">Community Post</h5>
                    </div>

                    <div class="">
                        <a href="{{ route('student.post.index') }}">
                            <i class="mdi mdi-close-circle mdi-24px"></i>
                        </a>
                    </div>
                </div>
            </div>
            {{--<div class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;" id="createPost">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <div class="d-inline-block" style="width: 40px;height: 40px;overflow: hidden;margin-bottom: 3px;border-radius: 50px;">
                            <img class="w-100 h-100" src="{{ $user->image ? asset($user->image) : defaultUserImage() }}" alt="">
                        </div>
                        <div class="">
                            <h6 class="m-0 p-0">{{ $user->name ?? "" }}</h6>
                            <p class="m-0 p-0">{{ $user->email ??"" }}</p>
                        </div>
                    </div>
                    <div class="">
                        <h4 class="">Create Post <i class="mdi mdi-plus"></i></h4>
                    </div>
                </div>
                <form action="{{ route('student.post.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="">
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id=""></textarea>
                    </div>
                    <div class="my-2">
                        <label for="image">
                            <i class="mdi mdi-image mdi-24px"></i>
                            <input type="file" id="image" name="image" class="hidden sr-only" hidden>
                        </label>
                        <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                    </div>
                </form>
            </div>--}}
            <div class="p-2 bg-white mb-2">
                    {{--<div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2">
                            <div class="d-inline-block" style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;margin-bottom: 3px;">
                                <img class="w-100 h-100" src="{{ $post->user->image ? asset($post->user->image) : defaultUserImage() }}" alt="">
                            </div>
                            <div class="">
                                <h6 class="m-0 p-0">{{ $user->name ?? "" }}</h6>
                                <p class="m-0 p-0">{{ $user->email ??"" }}</p>
                            </div>
                        </div>
                        @if($user->id == $post->user_id)
                            <div class="" style="cursor: pointer;">
                                <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
                                </h4>
                                <div class="dropdown ms-auto">
                                    <ul class="dropdown-menu">
                                        <li>
                                                <span class="dropdown-item" style="cursor: pointer;">
                                                  <a href="">
                                                      <i class="mdi mdi-book-edit"></i> Edit
                                                  </a>
                                                </span>
                                        </li>
                                        <li>
                                            <span class="dropdown-item" style="cursor: pointer;">
                                                <a href="javascript:void(0)" onclick="event.preventDefault();document.getElementById('deleteForm').submit();">
                                                    <form action="{{ route('student.post.destroy',$post->id) }}" id="deleteForm" method="post" class="sr-only">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                    <i class="mdi mdi-trash-can"></i> Delete
                                                </a>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                    <hr />
                    <div class="">
                        @if($post->description)
                            <div class="">
                                <p style="color: #050505;"> {!! nl2br( $post->description ?? '' ) !!}</p>
                            </div>
                        @endif
                        @if($post->image)
                            <div class="">
                                <img class="img-fluid" src="{{ asset($post->image) }}" alt="">
                            </div>
                        @endif
                    </div>
                    <div class="mt-2">
                        <div class="d-flex justify-content-between">
                            <p class="m-0 p-0" style="color: #050505;">{{ $post->created_at->diffForHumans()}}</p>
                            <p class="m-0 p-0">
                                --}}{{-- data-bs-toggle="modal" data-bs-target="#exampleModal" --}}{{--
                                <a href="{{ route('student.post.show',$post->id) }}">Comments ({{ $post->comments->count() }})</a>
                            </p>
                            <p class="m-0 p-0" style="color: #050505;">
                                Seen 120
                            </p>



                            @include('frontend.v2.components.utils.comment_modal',['post'=>$post])
                        </div>
                    </div>--}}
                <div class="">
                    @if($post->comments->count() > 0)
                        <div class="">
                            @include("frontend.v2.pages.student.layout.display_comment", ['comments' => $post->comments])
                        </div>
                    @else
                        <h4 class="text-center">No Comment Found</h4>
                    @endif
                    <div class="">
                        <form action="{{ route('student.post-comment-store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group flex-nowrap">
                                <label for="commentImage" style="border-radius:100px 0px 0px 100px;" class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    <input type="file" id="commentImage" name="image" class="d-none sr-only">
                                </label>
                                <textarea name="message" class="form-control" rows="1" placeholder="comment..."></textarea>
                                <input type="hidden" name="commentable_id" value="{{ $post->id }}">
                                <button type="submit" class="input-group-text" style="border-radius:0px 100px 100px 0px;" id="basic-addon2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('/') }}frontend/libs/jquery/dist/jquery.min.js"></script>
<script src="{{ asset('/') }}frontend/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.js"></script>
<!-- Theme JS -->
<script src="{{ asset('/') }}frontend/js/theme.min.js"></script>
<script src="{{ asset('/') }}frontend/libs/tiny-slider/dist/min/tiny-slider.js"></script>
<script src="{{ asset('/') }}frontend/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
<script src="{{ asset('/') }}frontend/libs/tippy.js/dist/tippy-bundle.umd.min.js"></script>
<script src="{{ asset('/') }}frontend/js/vendors/tnsSlider.js"></script>
<script src="{{ asset('/') }}frontend/js/vendors/tooltip.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('/') }}frontend/js/vendors/editor.js"></script>

<script>

    $(document).ready(function(){
        $(`.postReplayComment`).hide();
        $('.postReplayButton').click(function () {
            var commentId = $(this).data("id");
            if ($(`#postReplayComment${commentId}`).is(':visible')) {
                $(`#postReplayComment${commentId}`).hide();
            } else {
                $(`#postReplayComment${commentId}`).show();
            }
        });
    });


    $("#showMore").click(function () {
        $('#fullDetailsShow').toggleClass('showMinDetails')
        if($("#fullDetailsShow").hasClass("showMinDetails")){
            $(this).html('Show More <i class="fe fe-chevron-down"></i>');
        }else{
            $(this).html('Show Less <i class="fe fe-chevron-up"></i>');
        }
    });
</script>
</body>
</html>
