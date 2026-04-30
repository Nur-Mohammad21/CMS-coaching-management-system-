@extends('backend.admin.layouts.app')
@section('style')
    <style>
        .newsFeed {
            height: 100vh;
            overflow-y: scroll;
            overflow-x: hidden;
        }

        .newsFeed::-webkit-scrollbar {
            width: 10px;
        }


        .frame-content {
            display: block;
            border: none;
            position: fixed;
            inset: auto 0px 0px auto;
            width: 200px;
            height: 647px;
            max-height: 100%;
            opacity: 1;
            color-scheme: none;
            background: none transparent !important;
            margin: 0px;
            max-width: 100vw;
            transform: translateY(0px);
            transition: none 0s ease 0s !important;
            visibility: visible;
            z-index: 999999999 !important;
        }

        #chat-button {
            position: fixed;
            width: 112px;
            height: 140px;
            bottom: 12px;
            display: flex;
            -webkit-box-align: center;
            align-items: center;
            -webkit-box-pack: center;
            justify-content: center;
            pointer-events: none;
            z-index: 1;
            right: 0px;
        }

        #chat-button:not(.sidebar) .buttonWave {
            position: absolute;
            z-index: -1;
            width: 60px;
            height: 60px;
        }

        #chat-button:not(.sidebar).clicked .buttonWave::after {
            animation: 0.5s ease-out 0s 1 normal none running buttonWave;
        }

        #chat-button:not(.sidebar) .buttonWave::after {
            content: "";
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: rgb(20, 127, 255);
            opacity: 0.5;
        }

        #button-body {
            width: 60px;
            height: 60px;
            border-radius: 28px;
            display: inherit;
            -webkit-box-align: center;
            align-items: center;
            -webkit-box-pack: center;
            justify-content: center;
            pointer-events: initial;
            background-size: 130% 130%;
            transition: all 0.2s ease-in-out 0s;
            position: relative;
            color: rgb(0, 125, 252);
            border: 1px solid #1e88e5;
        }

        #button-body::before {
            content: "";
            transition: opacity 0.5s ease-in-out 0s;
            position: absolute;
            inset: -1px;
            opacity: 0;
            border-radius: 50%;
            background-color: rgb(198, 204, 220);
        }

        #chat-button button i.for-closed.active {
            transform: translateX(0px);
        }

        #chat-button button i.for-closed {
            transform: translateX(-10px);
        }

        #chat-button button i.active {
            opacity: 1;
        }

        #chat-button button i {
            height: 26px;
            width: 26px;
            position: absolute;
            opacity: 0;
            transition: all 0.2s ease-in-out 0s;
            display: flex;
            -webkit-box-align: center;
            align-items: center;
            -webkit-box-pack: center;
            /* justify-content: center; */
        }

        i {
            user-select: none;
        }

        #chat-button button i.type1 svg {
            fill: currentcolor;
        }

        svg {
            width: 24px;
            height: 24px;
        }

        #chat-button button i.type1::after {
            content: "";
            position: absolute;
            width: 68px;
            height: 68px;
            border-radius: 32px;
            background: rgb(255, 255, 255);
            transition: all 0.2s ease-in-out 0s;
            transform: scale(0);
            right: -18px;
        }

        #chat-button button i.for-closed.active {
            transform: translateX(0px);
        }

        #chat-button button i.for-closed {
            transform: translateX(-10px);
        }

        #chat-button button i.type2 {
            width: 32px;
            height: 32px;
        }

        #button button i.type1.for-opened {
            width: 31px;
            height: 28px;
        }

        #chat-button button i.for-opened {
            transform: translateX(10px);
        }

        button,
        button.material-icons {
            background: none;
            border: 0px;
            color: inherit;
            font-style: inherit;
            font-variant: inherit;
            font-weight: inherit;
            font-stretch: inherit;
            font-size: inherit;
            font-family: inherit;
            line-height: normal;
            overflow: visible;
            padding: 0px;
            user-select: none;
            outline: none;
            cursor: pointer;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
        }

        #chat-button button i.type2 svg {
            width: 32px;
            height: 32px;
            fill: rgb(0, 125, 252);
            transform: scale(0);
        }

        svg:not(:root) {
            overflow-clip-margin: content-box;
            overflow: hidden;
        }

        #button-body {
            box-shadow: rgba(0, 77, 255, 0.5) 0px 4px 24px;
        }


        #chat-button button i.for-closed.active {
            transform: translateX(0px);
        }

        .chat.chrome,
        .start-group.chrome {
            box-shadow: rgba(0, 18, 46, 0.16) 0px 8px 36px 0px;
        }

        .chat {
            max-height: calc(100% - 47px);
            display: flex;
            flex-direction: column;
        }

        .chat,
        .start-group {
            width: 372px;
            position: fixed;
            bottom: 26px;
            border-radius: 16px;
            pointer-events: auto;
            box-shadow: rgba(0, 18, 46, 0.16) 0px 8px 22px 0px;
            overflow: hidden;
            z-index: 999;
            right: 48px;
            left: auto;
            background-color: white;
        }

        .message-operator.bots-quick-replies {
            width: 85%;
            background-color: rgb(255, 255, 255);
            margin-top: 0px;
            float: right;
        }

        .message-operator.bots-quick-replies .button-wrapper {
            margin-top: 0px;
            display: flex;
            flex-wrap: wrap;
            -webkit-box-pack: end;
            justify-content: flex-end;
            width: 100%;
            border: none;
        }

        .message-operator {
            color: rgb(6, 19, 43);
            background: rgb(240, 242, 247);
            float: left;
        }

        .message {
            padding: 10px 16px;
            border-radius: 20px;
            margin: 2px 0px;
            font-size: 15px;
            line-height: 20px;
            overflow-wrap: break-word;
            display: inline-block;
            max-width: 85%;
            clear: both;
            position: relative;
            transition: margin 0.28s ease-in-out 0s;
        }

        .send-icon {
            width: 26px;
            height: 26px;
            -webkit-box-flex: 0;
            -ms-flex: 0 0 26px;
            flex: 0 0 26px;
            -webkit-backface-visibility: hidden;
            -webkit-transition: all 0.3s;
            transition: all 0.3s;
            cursor: pointer;
        }

        hr {
            margin: 0px;
            border-width: 0px 0px 1px;
            border-top-style: initial;
            border-right-style: initial;
            border-left-style: initial;
            border-top-color: initial;
            border-right-color: initial;
            border-left-color: initial;
            border-image: initial;
            border-bottom-style: solid;
            border-bottom-color: rgb(219, 223, 230);
        }

        #conversation-group {
            padding: 0px 28px;
            width: 100%;
            height: 357px;
            overflow: hidden auto;
            background: rgb(255, 255, 255);
            transition: all 0.3s ease 0s;
            max-height: 357px;
            min-height: 160px;
            flex: 0 1 auto;
        }

        .message-operator.bots-quick-replies button {
            font-size: 15px;
            padding: 8px 16px;
            border: 1px solid;
            border-radius: 20px;
            margin: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: inherit;
        }

        .offline-message span.online::before {
            content: "";
            display: block;
            width: 8px;
            height: 8px;
            position: absolute;
            top: calc(50% - 4px);
            background: rgb(88, 183, 67);
            border-radius: 50%;
            left: 0px;
        }

        .no-clip-path .offline-message {
            padding: 14px 28px 20px;
        }

        .offline-message span {
            z-index: 2;
            position: relative;
            display: inline-block;
            font-size: 16px;
        }

        .message-operator.message-with-buttons .button-wrapper,
        .message-operator .message-with-buttons .button-wrapper,
        .message-operator.bots-quick-replies .button-wrapper {
            background: rgb(255, 255, 255);
            width: 100%;
            margin-top: 10px;
            /* border-width: 0px 1px 1px;
                          border-right-style: solid;
                          border-bottom-style: solid;
                          border-left-style: solid;
                          border-right-color: rgb(235, 238, 240);
                          border-bottom-color: rgb(235, 238, 240);
                          border-left-color: rgb(235, 238, 240);*/
            border-image: initial;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            border-top-style: initial;
            border-top-color: initial;
            position: relative;
        }

        #chat-button button i.for-opened.active {
            transform: translateX(0px);
        }

        .message-operator.bots-quick-replies .sent {
            font-size: 15px;
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            margin: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: inherit;
        }

        .message-operator.message-with-buttons .sent,
        .message-operator .message-with-buttons .sent,
        .message-operator.bots-quick-replies .sent {
            margin: 0px auto;
            min-width: 100%;
            display: block;
            font-size: 16px;
            line-height: 19px;
            padding: 8px 16px;
            color: rgb(0, 125, 252);
            background: #f2f9ff;
            position: relative;
            z-index: 2;
            outline: none;
            border-radius: 20px;
            font-weight: normal;
        }

        .chat-header {
            padding: 24px 28px 0px;
            background: linear-gradient(-61deg, rgb(0, 224, 216), rgb(32, 29, 142));
            position: relative;
            z-index: 4;
            flex: 0 0 auto;
        }

        .avatars-wrapper {
            width: 52px;
            height: 52px;
            margin: 0px 18px 0px 0px;
            float: left;
        }

        .chat h2.oneline {
            margin-top: 0px;
            line-height: 52px;
            min-height: 52px;
        }

        .chat h2 {
            font-size: 22px;
            font-weight: 600;
            color: currentcolor;
            margin: 4px 0px 0px;
            padding: 0px;
            display: inline-block;
            position: relative;
            max-width: calc(100% - 145px);
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
            vertical-align: bottom;
        }

        .chat h2 .emoji {
            width: 31px;
            height: 31px;
        }

        button.material-icons.exit-chat,
        label.material-icons.exit-chat {
            margin-right: -3px;
        }

        button.material-icons.options,
        button.material-icons.exit-chat,
        label.material-icons.options,
        label.material-icons.exit-chat {
            z-index: unset;
        }

        button.material-icons,
        label.material-icons {
            position: relative;
            z-index: 1;
            margin: 15px 0px 8px 11px;
            float: right;
        }

        button.material-icons.options::before,
        button.material-icons.exit-chat::before,
        label.material-icons.options::before,
        label.material-icons.exit-chat::before {
            background: rgba(0, 36, 92, 0.16);
        }

        button.material-icons::before,
        label.material-icons::before {
            content: "";
            position: absolute;
            background: rgb(239, 242, 246);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            z-index: -1;
            transition: all 0.16s ease-in-out 0s;
            transform: scale(0);
            top: calc(50% - 20px);
            left: calc(50% - 20px);
        }

        button.material-icons svg#ic-minimize,
        button.material-icons svg.options-icon,
        label.material-icons svg#ic-minimize,
        label.material-icons svg.options-icon {
            fill: currentcolor;
        }

        element.style {
        }

        .tidio-1s5t5ku span {
            background: rgb(255, 255, 255);
            padding: 6px 8px;
            border-radius: 2px;
            box-shadow: rgba(0, 18, 46, 0.32) 0px 2px 8px 0px;
            font-size: 13px;
            position: absolute;
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
            transition: all 0.16s ease-in-out 0s;
            z-index: 1;
            right: calc(100% + 10px);
            top: 50%;
            transform: translate(5px, -50%);
            color: rgb(6, 19, 43);
        }

        .offline-message {
            margin: 18px -28px 0px;
            color: currentcolor;
            width: calc(100% + 56px);
            padding: 14px 28px 7px;
            position: relative;
            background-size: 100% calc(100% + 12px);
            z-index: 1;
        }

        .no-clip-path .offline-message {
            padding: 14px 28px 20px;
        }

        .offline-message span.online {
            padding-left: 20px;
        }

        .no-clip-path .offline-message::after {
            content: "";
            position: absolute;
            width: calc(100% + 10px);
            bottom: -8px;
            left: -5px;
            border-image-source: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzNzIgMTUiPgogIDxwYXRoIGQ9Ik0zNDkuOCAxLjRDMzM0LjUuNCAzMTguNSAwIDMwMiAwaC0yLjVjLTkuMSAwLTE4LjQuMS0yNy44LjQtMzQuNSAxLTY4LjMgMy0xMDIuMyA0LjctMTQgLjUtMjggMS4yLTQxLjUgMS42Qzg0IDcuNyA0MS42IDUuMyAwIDIuMnY4LjRjNDEuNiAzIDg0IDUuMyAxMjguMiA0LjEgMTMuNS0uNCAyNy41LTEuMSA0MS41LTEuNiAzMy45LTEuNyA2Ny44LTMuNiAxMDIuMy00LjcgOS40LS4zIDE4LjctLjQgMjcuOC0uNGgyLjVjMTYuNSAwIDMyLjQuNCA0Ny44IDEuNCA4LjQuMyAxNS42LjcgMjIgMS4yVjIuMmMtNi41LS41LTEzLjgtLjUtMjIuMy0uOHoiIGZpbGw9IiNmZmYiLz4KPC9zdmc+Cg==);
            border-image-slice: 0 0 100%;
            border-image-width: 0 0 15px;
            border-image-repeat: stretch;
            border-width: 0px 0px 15px;
            border-bottom-style: solid;
            border-color: initial;
            border-top-style: initial;
            border-left-style: initial;
            border-right-style: initial;
        }

        .input-group .footer-input-wrapper,
        .input-group .footer-icons-wrapper {
            transition: all 0.5s ease-in-out 0s;
            opacity: 1;
            transform: translateY(0px);
        }

        .send-icon:hover svg path {
            fill: #1775ec;
        }

        .message-operator {
            color: rgb(6, 19, 43);
            background: rgb(240, 242, 247);
            float: left;
        }

        .message span.message-content {
            white-space: pre-line;
        }

        #chatContainer {
            transition: all 0.3s ease-in-out;
            right: -300px;
        }

        .onlyBubble {
            display: none;
            transition: all 0.3s ease-in-out;
        }

        .open {
            display: block;
            transition: all 0.3s ease-in-out;
        }

        #chatContainer.open {
            right: 0;
        }

        .footer-input-wrapper {
            width: 100%;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
        }

        .clicked {
            display: none !important;
        }

        #button:not(.sidebar).clicked .buttonWave::after {
            animation: 0.5s ease-out 0s 1 normal none running buttonWave;
        }

        #button:not(.sidebar) .buttonWave::after {
            content: "";
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: rgb(20, 127, 255);
            opacity: 0.5;
        }

        .sentText {
            margin: 0px auto;
            min-width: 100%;
            display: block;
            font-size: 16px;
            line-height: 19px;
            padding: 8px 16px;
            color: rgb(0, 125, 252);
            background: #f2f9ff;
            position: relative;
            z-index: 2;
            outline: none;
            border-radius: 20px;
            font-weight: normal;
            margin: 10px;
        }

        .botText {
            color: rgb(6, 19, 43);
            background: rgb(240, 242, 247);
            padding: 10px 16px;
            border-radius: 20px;
            margin: 2px 0px;
            font-size: 15px;
            line-height: 20px;
            overflow-wrap: break-word;
            display: inline-block;
            max-width: 85%;
            clear: both;
            position: relative;
            transition: margin 0.28s ease-in-out 0s;
        }

        .svgsent svg path {
            fill: #1775ec;
        }


        .myScrolling::-webkit-scrollbar {
            width: 1em;
        }

        .myScrolling::-webkit-scrollbar-track {
            box-shadow: inset 0 0 6px rgba(255, 0, 0, 0.3);
        }

        .myScrolling::-webkit-scrollbar-thumb {
            background-color: darkgrey;
            outline: 1px solid slategrey;
        }
    </style>
@endsection
@section('content')
    <section style="">
       <div class="container">
           <div class="myScrolling"> {{--style="height: 100vh;overflow-y: scroll;overflow-x: hidden;"--}}
               <div class="row">

                   <div class="col-12 col-md-6 offset-sm-0 offset-lg-3 mb-2">
                       <div class="card">
                           <div class="card-body">
                               <div class="d-flex justify-content-between align-items-center">
                                   <div class="d-flex gap-2">
                                       <div class="d-inline-block" style="width: 40px;height: 40px;overflow: hidden;margin-bottom: 3px;border-radius: 50px;">
                                           <img class="w-100 h-100" src="{{  defaultUserImage() }}" alt="">
                                       </div>
                                       <div class="">
                                           {{--                                   <h6 class="m-0 p-0">{{ $user->name ?? "" }}</h6>--}}
                                           {{--                                   <p class="m-0 p-0">{{ $user->email ??"" }}</p>--}}
                                       </div>
                                   </div>
                                   <div class="">
                                       <h4 class="">Create Post <i class="mdi mdi-plus"></i></h4>
                                   </div>
                               </div>
                               <form action="{{ route('admin.post.store') }}" method="post" enctype="multipart/form-data">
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
                           </div>
                       </div>
                   </div>

                   @foreach($posts as $key => $post)
                       <div class="col-12 col-md-6 offset-sm-0 offset-lg-3 mb-2">
                           <div class="card">
                               <div class="d-flex justify-content-between align-items-center px-2 py-1">
                                   <div class="d-flex align-items-center gap-3">
                                       <div class="" style="width: 30px;height: 30px;overflow: hidden;border-radius: 50px;">
                                           <img style="width: 100%;height: 100%;" src="{{ $post?->user?->image ? asset($post?->user?->image) : defaultUserImage() }}"   alt="">
                                       </div>
                                       <div class="">
                                           <p class="m-0 p-0 fw-bold">{{ $post->user?->name }}</p>
                                           <p class="m-0 p-0 fw-bold">{{ $post->created_at?->diffForHumans() }}</p>
                                       </div>
                                   </div>

                                   <div class="">
                                       @if($post->user?->id == auth()->id())
                                           <a href="{{ route('admin.post.edit',$post?->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                        @endif       
                                           <a class="btn btn-primary btn-sm" href="javascript:void(0)" onclick="event.preventDefault();document.getElementById('deleteForm').submit();">
                                               <form action="{{ route('admin.post.destroy',$post?->id) }}" id="deleteForm" method="post" class="sr-only">
                                                   @csrf
                                                   @method('DELETE')
                                               </form>
                                               <i class="mdi mdi-trash-can"></i> Delete
                                           </a>
                                      
                                   </div>
                               </div>
                               <div class="">
                                   <div class="px-2">
                                       @if($post->description)
                                           <p class="p-0">{{ $post->description }}</p>
                                       @endif
                                   </div>
                                   @if($post->image)
                                       <img class="img-fluid" src="{{ asset($post->image) }}" alt="">
                                   @endif
                               </div>
                               <div class="card mb-0">
                                   <div class="card-header" id="heading{{$key}}">
                                       <h5 class="m-0">
                                           <a class="custom-accordion-title collapsed d-block py-1"
                                              data-bs-toggle="collapse" href="#collapse{{$key}}"
                                              aria-expanded="false" aria-controls="collapse{{$key}}">
                                               {{ $post->comments->count() }} {{$post->comments->count() > 1 ? 'Comments' : 'Comment'}} <i
                                                   class="mdi mdi-chevron-down accordion-arrow"></i>
                                           </a>
                                       </h5>
                                   </div>
                                   <div id="collapse{{$key}}" class="collapse"
                                        aria-labelledby="heading{{$key}}"
                                        data-bs-parent="#custom-accordion-one">
                                       <div class="card-body">
                                           <div class="comment">
                                               @include("backend.admin.components.module.comment.display_comment", ['comments' => $post->comments])
                                               <form action="{{ route('admin.post-comment-store') }}" method="post" class="px-2 py-1" enctype="multipart/form-data">
                                                   @csrf
                                                   <div class="input-group flex-nowrap">
                                                       <label for="commentImage" class="input-group-text" id="basic-addon1">
                                                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                               <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                           </svg>
                                                       </label>
                                                       <textarea name="message" class="form-control" rows="1" placeholder="comment..."></textarea>
                                                       <button type="submit" class="input-group-text" id="basic-addon2">
                                                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                               <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                           </svg>
                                                       </button>
                                                   </div>
                                                   @include('backend.admin.components.form_element.input',['type'=>'hidden','name'=>'commentable_id','value'=>$post->id])
                                                   <input type="file" id="commentImage" name="image" class="d-none form-control mb-3">
                                               </form>
                                               @section('modal')
                                                   <div class="modal fade" id="adminReplayComment" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                                       <div class="modal-dialog modal-lg">
                                                           <div class="modal-content">
                                                               <div class="modal-header">
                                                                   <h4 class="modal-title" id="myLargeModalLabel">Comment Reply</h4>
                                                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                                                               </div>
                                                               <div class="modal-body">
                                                                   <form action="{{ route('admin.post-replay-store') }}" enctype="multipart/form-data" method="post" class="px-2 py-1" id="replayCommentForm">
                                                                       @csrf
                                                                       <input type="hidden" id="commentId" name="commentId" value="">
                                                                       <input type="hidden" name="blogId" value="{{ $post->id }}">
                                                                       <input type="file" id="replayImage" class="d-none" name="image">
                                                                       <div class="input-group flex-nowrap">
                                                                           <label for="replayImage" class="input-group-text" id="basic-addon1">
                                                                               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                                   <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                                               </svg>
                                                                           </label>
                                                                           <textarea name="message" class="form-control" rows="1" placeholder="reply..."></textarea>
                                                                           <button type="submit" class="input-group-text" id="basic-addon2">
                                                                               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                                   <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                                               </svg>
                                                                           </button>
                                                                       </div>
                                                                   </form>
                                                               </div>
                                                           </div><!-- /.modal-content -->
                                                       </div><!-- /.modal-dialog -->
                                                   </div><!-- /.modal -->
                                               @endsection
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   @endforeach
               </div>
               <div class="mt-2">
                   <div class="col-md-12">
                       {!! $posts->links() !!}
                   </div>
               </div>
           </div>
       </div>
    </section>

    <!---Chat Board Start-->
    <div class="chat-board chatbot chat new trending"></div>
    <div class="frame-content">
        <div class="widget-position-right sidebar-position-right onlyBubble" id="chatContainer">
            <div class="chat no-clip-path chrome moveFromRight-enter-done">
                <div class="chat-header project-online"
                     style="color: rgb(255, 255, 255); background: linear-gradient(135deg, rgb(42, 39, 218) 0%, rgb(0, 204, 255) 100%);">
                    <h2 class="oneline"><span>Create Post</span></h2>
                    <button class="material-icons exit-chat ripple tidio-1s5t5ku" id="minimize-button" type="button"
                            aria-label="Minimize" style="color: rgb(255, 255, 255);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.post.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="image" class="form-control mb-2">
                            <textarea name="description" class="form-control mb-2" placeholder="What's on your mind ?"
                                      rows="2"></textarea>
                            <button class="btn btn-sm float-end fw-bold text-white" type="submit"
                                    style="background: linear-gradient(135deg, rgb(42, 39, 218) 0%, rgb(0, 204, 255) 100%);">
                                Post &rightarrow;
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        <div id="chat-button" data-testid="widgetButton" class="chat-closed mobile-size__medium">
            <div class="buttonWave"></div>
            <button type="button"
                    id="button-body"
                    data-testid="widgetButtonBody"
                    class="chrome"
                    tabindex="0"
                    aria-label="Open chat widget"
                    style="background: linear-gradient(135deg, rgb(42, 39, 218), rgb(0, 204, 255)); box-shadow: rgba(0, 77, 255, 0.5) 0px 4px 24px;">
                <i class="material-icons type1 for-closed active" style="color: rgb(255, 255, 255);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </i>

            </button>
        </div>
    </div>

    <!---Chat Board End-->
    <!--Section: Newsfeed-->
@endsection
@section('script')
    <script>
        const chatButton = document.getElementById("chat-button");
        const chatContainer = document.getElementById("chatContainer");
        const minimizeButton = document.getElementById("minimize-button");
        const chatInput = document.getElementById("chat-input");
        const chatMessages = document.getElementById("conversation-group");
        const sendButton = document.getElementById("SentButton");

        if (chatButton) {
            chatButton.addEventListener("click", function () {
                if (chatContainer) {
                    chatContainer.classList.add("open");
                    chatButton.classList.add("clicked");
                }
            });
        }

        if (minimizeButton) {
            minimizeButton.addEventListener("click", function () {
                if (chatContainer) {
                    chatContainer.classList.remove("open");
                    chatButton.classList.remove("clicked");
                }
            });
        }

        function adminReplayComment(id){
            $("#adminReplayComment").modal('show')

            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }
    </script>
@endsection
