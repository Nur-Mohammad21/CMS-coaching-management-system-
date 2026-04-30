@foreach($comments as $comment)
    <div class="mb-4 position-relative {{ $comment->is_replay ? 'ms-5 replay-comment-border' :'' }}">
        <div class="d-flex justify-content-between mb-2">
            <div class="d-flex">
                <img class="rounded-circle shadow-1-strong me-3"
                     src="{{auth()->user()->image ? asset(auth()->user()->image) :  defaultUserImage() }}" alt="avatar" width="30"
                     height="30" />
                <p class="m-0 p-0" style="color: #050505;">
                    {{ $comment->user->name }} <span class="small"> <br class="m-0 p-0"/> {{ $comment->created_at->diffForhumans() }}</span>
                </p>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <a href="javascript:void(0)" class="postReplayButton" data-id="{{ $comment->id }}">
                        {{--<i class="mdi mdi-reply"></i>--}}
                        <span class="">Reply</span>
                    </a>
                    @if(auth()->id() == $comment->user_id)
                        <a href="{{ route('student.video-comment-delete',$comment->id) }}" class="ms-2">
                            <i class="mdi mdi-trash-can mdi-18px"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex-grow-1 flex-shrink-1">
            <div>
                <p class="small mb-0" style="color: #050505 !important;">
                    {!! nl2br($comment->message) !!}
                </p>
                @if($comment->image)
                    <a href="{{  asset($comment->image) ?? '' }}">
                        <div class="">
                            <img class="img-fluid" src="{{ asset($comment->image)  }}" alt="" style="width: 100%;height: 100%;">
                        </div>
                    </a>
                @endif
            </div>
            <div id="postReplayComment{{$comment->id}}" class="postReplayComment" style="transition: 1s all ease-in-out">
                <form action="{{ route('student.post-replay-store') }}" enctype="multipart/form-data" method="post" class="px-2 py-1" id="replayCommentForm">
                    @csrf
                    <input type="hidden" id="commentId" name="commentId" value="{{ $comment->id }}">
                    <input type="hidden" name="blogId" value="{{ $post?->id ?? '' }}">
                    <input type="file" id="replayImage" class="d-none" name="image">
                    <div class="input-group flex-nowrap">
                        <label for="replayImage" class="input-group-text" style="border-radius: 100px 0px 0px 100px;" id="basic-addon1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </label>
                        <textarea name="message" class="form-control" rows="1" placeholder="Write a comment..."></textarea>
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
    @include('frontend.v2.pages.student.layout.display_comment', ['comments' => $comment->replayComments])
@endforeach
