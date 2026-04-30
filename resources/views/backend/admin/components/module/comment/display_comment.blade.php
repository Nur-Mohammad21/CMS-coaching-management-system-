@foreach($comments as $comment)
    <div class="d-flex flex-start mb-4 position-relative {{ $comment->is_replay ? 'ms-4 replay-comment-border' :'' }}">
        <img class="rounded-circle shadow-1-strong me-3"
             src="{{ asset($comment->user->image) ?? defaultUserImage() }}" alt="avatar" width="30"
             height="30" />
        <div class="flex-grow-1 flex-shrink-1">
            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-1 fw-bold text-dark">
                        {{ $comment->user->name }} <span class="small">- {{ $comment->created_at->diffForhumans() }}</span>
                    </p>
                    <div>
                        <a href="javascript:void(0)" onclick="adminReplayComment({{ $comment->id }})"  data-id="{{ $comment->id }}">
{{--                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#bs-example-modal-lg">--}}
                            <i class="mdi mdi-reply"></i>
                            <span class="small"> reply</span>
                        </a>
                        {{--@if(auth()->id() == $comment->user_id)--}}
                            <a href="{{ route('admin.video-comment-delete',$comment->id) }}" class="ms-2">
                                <i class="mdi mdi-trash-can"></i>
                            </a>
                        {{--@endif--}}

                    </div>
                </div>
                <p class="mb-1 fw-bold text-dark">
                    {!! $comment->message !!}
                </p>
                @if($comment->image)
                    <a href="{{  asset($comment->image) ?? '' }}">
                        <div class="">
                            <img class="img-fluid" src="{{ asset($comment->image)  }}" alt="" style="width: 100%;height: 100%;">
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>
    @include('backend.admin.components.module.comment.display_comment', ['comments' => $comment->replayComments])
@endforeach


